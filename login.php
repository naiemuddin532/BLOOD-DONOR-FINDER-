<?php
// login.php - email + password login
require_once "includes/auth.php";

// already logged in -> go to own page
if (isset($_SESSION["user_id"])) {
    $me = db_one($conn, "SELECT role FROM users WHERE id = ?", "i", [$_SESSION["user_id"]]);
    if ($me) { header("Location: " . homeOf($me["role"])); exit; }
}

$message = "";
$type = "error";
$email = "";

if (isset($_GET["reason"]) && $_GET["reason"] === "login") {
    $message = "Please login first";
}
$flash = takeFlash();           // example: "Account created" after registration
if ($flash) { $message = $flash["text"]; $type = $flash["type"]; }

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = strtolower(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";
    $type = "error";

    // 1. empty check
    if ($email === "" || $password === "") {
        $message = "Please enter your email and password";
    } else {
        // 2. find the user + check password hash
        $user = db_one($conn, "SELECT id, password, role, status FROM users WHERE email = ?", "s", [$email]);
        if (!$user || !password_verify($password, $user["password"])) {
            $message = "Wrong email or password";
        } elseif ($user["status"] === "pending") {     // 3. account status
            $message = "Your account is waiting for admin approval";
        } elseif ($user["status"] === "blocked") {
            $message = "This account is blocked";
        } else {
            // 4. save login in the session, open the page of that role
            session_regenerate_id(true);
            $_SESSION["user_id"] = $user["id"];
            header("Location: " . homeOf($user["role"]));
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Blood Donor Finder</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-body">
  <div class="auth-wrap">

    <!-- left red side -->
    <div class="auth-hero">
      <div class="logo"><span>&#129656;</span> Blood Donor Finder</div>
      <h2>Every drop counts. Find a donor in minutes.</h2>
      <p>One trusted place for donors, patients and hospitals to connect when blood is needed most.</p>
      <div class="hero-point"><i>&#128269;</i><div><b>Search by blood group and area</b><small>Find matching, available donors in seconds.</small></div></div>
      <div class="hero-point"><i>&#128276;</i><div><b>Instant area-wide alerts</b><small>Donors and blood banks nearby are notified at once.</small></div></div>
      <div class="hero-point"><i>&#128274;</i><div><b>Privacy first</b><small>Phone numbers stay hidden until a request is accepted.</small></div></div>
    </div>

    <!-- right form side -->
    <div class="auth-panel">
      <div class="auth-card">
        <h1>Welcome back</h1>
        <p class="subtitle">Sign in to your account to continue.</p>

        <div class="auth-tabs">
          <a href="login.php" class="active">Login</a>
          <a href="register.php">Register</a>
        </div>

        <div id="msg" class="msg<?php echo $message !== "" ? " " . e($type) : ""; ?>"><?php echo e($message); ?></div>

        <form id="loginForm" method="POST" action="login.php" novalidate>
          <div class="form-group">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" placeholder="you@example.com" value="<?php echo e($email); ?>">
          </div>
          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Your password">
          </div>
          <p class="forgot"><a href="reset.php">Forgot password?</a></p>
          <button type="submit" class="btn full">Sign in</button>
        </form>

        <p class="switch-text">New here? <a href="register.php">Create an account</a> as a donor or recipient</p>
      </div>
    </div>

  </div>

  <script src="js/common.js"></script>
  <script src="js/login.js"></script>
</body>
</html>
