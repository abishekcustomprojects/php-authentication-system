
<?php

require_once "csrf.php";
require_once "rate_limit.php";
verifyCsrfToken();

require "db.php";

// Get login details
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    $_SESSION["error"] = "Please enter your username and password.";
    header("Location: index.php");
    exit();
}

// Check login rate limit
$rateLimitIdentifier = strtolower($username);

if (!checkRateLimit($conn, "login", $rateLimitIdentifier)) {
    $_SESSION["error"] = "Too many login attempts. Please try again after 15 minutes.";
    header("Location: index.php");
    exit();
}
// Get client's IP address
$ipAddress = $_SERVER["REMOTE_ADDR"] ?? "unknown";

// Check IP-based rate limit
if (!checkRateLimit($conn, "login_ip", $ipAddress)) {
    $_SESSION["error"] = "Too many login attempts. Please try again after 15 minutes.";
    header("Location: index.php");
    exit();
}

// Search using username OR email
$sql = "SELECT * FROM users
        WHERE username = ? OR email = ?";

$stmt = $conn->prepare($sql);
$stmt->execute([$username, $username]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Verify password
if ($user && password_verify($password, $user['password'])) {
clearAttempts($conn, "login", $rateLimitIdentifier);
clearAttempts($conn, "login_ip", $ipAddress);
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['session_version'] = $user['session_version'];

    header("Location: dashboard.php");
    exit();

}
else {

    // Record failed attempt against username/email
    recordAttempt($conn, "login", $rateLimitIdentifier);

    // Record failed attempt against IP address
    recordAttempt($conn, "login_ip", $ipAddress);

    $_SESSION["error"] = "Invalid username/email or password.";
    header("Location: index.php");
    exit();

}
