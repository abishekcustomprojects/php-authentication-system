
<?php

session_start();

require_once "db.php";

// Check whether user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Get current session version from database
$stmt = $conn->prepare(
    "SELECT session_version FROM users WHERE id = ?"
);

$stmt->execute([$_SESSION['user_id']]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Check whether account exists and session version matches
if (
    !$user ||
    !isset($_SESSION['session_version']) ||
    (int)$user['session_version'] !== (int)$_SESSION['session_version']
) {

    // Destroy invalid session
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();

    header("Location: index.php");
    exit();
}
