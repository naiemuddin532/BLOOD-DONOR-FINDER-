<?php
// includes/functions.php - small helpers used by many pages

/* ---------- database shortcuts (so pages stay short) ---------- */

// run a SELECT, get all rows.  db_all($conn, "SELECT ... WHERE id = ?", "i", [5])
function db_all($conn, $sql, $types = "", $params = []) {
    $stmt = $conn->prepare($sql);
    if ($types !== "") { $stmt->bind_param($types, ...$params); }
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows;
}
// run a SELECT, get the first row (or null)
function db_one($conn, $sql, $types = "", $params = []) {
    $rows = db_all($conn, $sql, $types, $params);
    return $rows ? $rows[0] : null;
}
// run INSERT / UPDATE / DELETE, get number of changed rows
function db_run($conn, $sql, $types = "", $params = []) {
    $stmt = $conn->prepare($sql);
    if ($types !== "") { $stmt->bind_param($types, ...$params); }
    $stmt->execute();
    $n = $stmt->affected_rows;
    $stmt->close();
    return $n;
}

/* ---------- text helpers ---------- */

function e($text) {   // safe output (stops XSS)
    return htmlspecialchars((string)$text, ENT_QUOTES, "UTF-8");
}

function initials($name) {
    $parts = explode(" ", trim($name));
    $a = strtoupper(substr($parts[0], 0, 1));
    $b = isset($parts[1]) ? strtoupper(substr($parts[1], 0, 1)) : "";
    return $a . $b;
}

function avatarHtml($user) {
    if (!empty($user["photo"])) {
        return '<img src="uploads/' . e($user["photo"]) . '" alt="">';
    }
    return e(initials($user["name"]));
}

function timeAgo($datetime) {
    $min = max(0, round((time() - strtotime($datetime)) / 60));
    if ($min < 60)   return $min . " min ago";
    if ($min < 1440) return round($min / 60) . " hr ago";
    return round($min / 1440) . " days ago";
}

// "Needed within 5 hours" text of a request row
function neededText($r) {
    if ($r["status"] !== "open" && $r["status"] !== "accepted") {
        return "Needed " . $r["units"] . " unit(s)";
    }
    $h = round((strtotime($r["needed_by"]) - time()) / 3600);
    if ($h < 24) return "Needed within " . max($h, 1) . " hours";
    return "Needed within " . round($h / 24) . " days";
}

// donor can donate again 3 months (90 days) after the last donation
function isEligible($lastDonated) {
    if (!$lastDonated) return true;
    return (time() - strtotime($lastDonated)) / 86400 >= 90;
}

function lastDonatedText($lastDonated) {
    if (!$lastDonated) return "Never donated";
    $days = floor((time() - strtotime($lastDonated)) / 86400);
    if ($days < 30) return $days . " days ago";
    return floor($days / 30) . " months ago";
}

// 6 hours = high, 24 hours = medium, 3 days = low
function urgencyFromHours($h) {
    if ($h <= 6)  return "high";
    if ($h <= 24) return "medium";
    return "low";
}

function urgencyChip($u) {
    return '<span class="chip chip-' . e($u) . '">' . e(ucfirst($u)) . '</span>';
}
function statusChip($s) {
    return '<span class="chip st-' . e($s) . '">' . e(ucfirst($s)) . '</span>';
}

// <option> list for a <select>
function options($list, $selected) {
    $html = "";
    foreach ($list as $item) {
        $sel = ($item === $selected) ? " selected" : "";
        $html .= '<option value="' . e($item) . '"' . $sel . '>' . e($item) . '</option>';
    }
    return $html;
}

/* ---------- one-time message after a redirect ---------- */

function setFlash($text, $type = "success") {
    $_SESSION["flash"] = ["text" => $text, "type" => $type];
}
function takeFlash() {
    if (!isset($_SESSION["flash"])) return null;
    $f = $_SESSION["flash"];
    unset($_SESSION["flash"]);
    return $f;
}
// prints a hidden tag, js/common.js shows it as a small popup (toast)
function flashToast() {
    $f = takeFlash();
    if ($f) {
        echo '<div id="flash" data-type="' . e($f["type"]) . '" style="display:none">' . e($f["text"]) . '</div>';
    }
}

/* ---------- notifications ---------- */

function addNotif($conn, $userId, $message) {
    db_run($conn, "INSERT INTO notifications (user_id, message) VALUES (?, ?)", "is", [$userId, $message]);
}
function notifyRole($conn, $role, $message) {
    $users = db_all($conn, "SELECT id FROM users WHERE role = ? AND status = 'active'", "s", [$role]);
    foreach ($users as $u) { addNotif($conn, $u["id"], $message); }
}

/* ---------- blood requests ---------- */

// open requests whose time has passed become "expired"
function expireRequests($conn) {
    $conn->query("UPDATE requests SET status = 'expired' WHERE status = 'open' AND needed_by < NOW()");
}

// donors who are active + available + eligible (90 days) + same group + same area
$ELIGIBLE_SQL = "role = 'donor' AND status = 'active' AND available = 1
                 AND (last_donated IS NULL OR last_donated <= DATE_SUB(CURDATE(), INTERVAL 90 DAY))";

function matchingDonors($conn, $group, $area) {
    global $ELIGIBLE_SQL;
    return db_all($conn, "SELECT id FROM users WHERE $ELIGIBLE_SQL AND blood_group = ? AND area = ?", "ss", [$group, $area]);
}
function bloodBanks($conn, $area) {
    return db_all($conn, "SELECT id FROM users WHERE role = 'staff' AND status = 'active' AND area = ?", "s", [$area]);
}

// $d = group, area, hospital, units, hours, target (donor id or null)
// returns "" when ok, otherwise the error text
function createRequest($conn, $user, $d) {
    global $MAX_PER_DAY;

    $row = db_one($conn, "SELECT COUNT(*) AS c FROM requests WHERE recipient_id = ? AND created_at > DATE_SUB(NOW(), INTERVAL 1 DAY)", "i", [$user["id"]]);
    if ($row["c"] >= $MAX_PER_DAY) {
        return "You can post only $MAX_PER_DAY requests in 24 hours";
    }

    $urgency = urgencyFromHours($d["hours"]);
    db_run($conn,
        "INSERT INTO requests (recipient_id, blood_group, area, hospital, units, hours, urgency, needed_by, target_donor_id)
         VALUES (?, ?, ?, ?, ?, ?, ?, DATE_ADD(NOW(), INTERVAL ? HOUR), ?)",
        "isssiisii",
        [$user["id"], $d["group"], $d["area"], $d["hospital"], $d["units"], $d["hours"], $urgency, $d["hours"], $d["target"]]);

    $msg = $d["group"] . " blood needed at " . $d["hospital"] . " (" . $d["area"] . ")";
    if ($d["target"]) {
        addNotif($conn, $d["target"], "Direct request: " . $msg);
    } else {
        foreach (matchingDonors($conn, $d["group"], $d["area"]) as $x) { addNotif($conn, $x["id"], "Urgent: " . $msg); }
        foreach (bloodBanks($conn, $d["area"]) as $x) { addNotif($conn, $x["id"], "New area request: " . $msg); }
    }
    return "";
}
?>
