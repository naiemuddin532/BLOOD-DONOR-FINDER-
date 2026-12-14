<?php
// includes/auth.php - starts the session and protects pages.
// Use at the top of a protected page:
//     require_once "includes/auth.php";
//     $user = requireLogin($conn, "recipient");     // "" = every role can open it
session_start();
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/functions.php";

// the first page of every role (if the file does not exist yet, profile.php is used)
$HOME = [
    "recipient" => "recipient-dashboard.php",
    "donor"     => "donor-dashboard.php",
    "staff"     => "hospital-dashboard.php",
    "admin"     => "admin-dashboard.php",
];

function homeOf($role) {
    global $HOME;
    $file = $HOME[$role] ?? "profile.php";
    return file_exists(__DIR__ . "/../" . $file) ? $file : "profile.php";
}

function requireLogin($conn, $role = "") {
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php?reason=login");
        exit;
    }
    $user = db_one($conn, "SELECT * FROM users WHERE id = ?", "i", [$_SESSION["user_id"]]);
    if (!$user || $user["status"] !== "active") {   // deleted or blocked after login
        session_destroy();
        header("Location: login.php?reason=login");
        exit;
    }
    if ($role !== "" && $user["role"] !== $role) {  // wrong role -> send to own page
        header("Location: " . homeOf($user["role"]));
        exit;
    }
    expireRequests($conn);
    return $user;
}
?>
