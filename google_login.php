
<?php
session_start();
require_once "rate_limit.php";
require "db.php";
require __DIR__ . "/vendor/autoload.php";

// Your Google OAuth Client ID
$GOOGLE_CLIENT_ID = "1077166039217-vi79v8c8fflbedn8cmc56gf58rsih7k7.apps.googleusercontent.com";

// Make sure the request contains Google's ID token
if ($_SERVER["REQUEST_METHOD"] !== "POST" || empty($_POST["credential"])) {
    $_SESSION["error"] = "Google sign-in failed. Please try again.";
    header("Location: index.php");
    exit();
}
// Identify the client using their IP address
$rateLimitIdentifier = $_SERVER["REMOTE_ADDR"] ?? "unknown";

// Check Google login rate limit
if (!checkRateLimit($conn, "google_login", $rateLimitIdentifier)) {
    $_SESSION["error"] = "Too many Google sign-in attempts. Please try again after 15 minutes.";
    header("Location: index.php");
    exit();
}
try {
    // Create Google client
    $client = new Google\Client([
        "client_id" => $GOOGLE_CLIENT_ID
    ]);

    // Verify Google's ID token
    $payload = $client->verifyIdToken($_POST["credential"]);

    if (!$payload) {
        throw new Exception("Invalid Google ID token.");
    }

    // Get verified Google account details
    $googleId = $payload["sub"];
    $email = $payload["email"] ?? "";
    $emailVerified = $payload["email_verified"] ?? false;
    $name = $payload["name"] ?? "";

    if (!$email || !$emailVerified) {
        throw new Exception("Google email is not verified.");
    }

    // Check whether this Google account already exists
    $stmt = $conn->prepare(
    "SELECT id, username, email, google_id, session_version
     FROM users
     WHERE google_id = ?"
);

    $stmt->execute([$googleId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {

        // Check whether this email already belongs to an account
        $stmt = $conn->prepare(
            "SELECT id, username, email, google_id, session_version
FROM users
WHERE email = ?"
        );

        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {

            // Link an existing account if it isn't linked elsewhere
            if ($user["google_id"] !== null) {
                throw new Exception(
                    "This email is already linked to another Google account."
                );
            }

            $stmt = $conn->prepare(
                "UPDATE users SET google_id = ? WHERE id = ?"
            );

            $stmt->execute([$googleId, $user["id"]]);

        } else {

            // Generate a unique username
            $baseUsername = preg_replace(
                '/[^a-zA-Z0-9_]/',
                '',
                explode("@", $email)[0]
            );

            if ($baseUsername === "") {
                $baseUsername = "google_user";
            }

            $username = $baseUsername;

            $stmt = $conn->prepare(
                "SELECT id FROM users WHERE username = ?"
            );

            $stmt->execute([$username]);

            if ($stmt->fetch()) {
                $username .= "_" . bin2hex(random_bytes(4));
            }

            // Generate a random password hash for Google-only accounts
            $randomPassword = bin2hex(random_bytes(32));
            $hashedPassword = password_hash(
                $randomPassword,
                PASSWORD_DEFAULT
            );

            // Create the new user
            $stmt = $conn->prepare(
                "INSERT INTO users
                 (username, email, password, google_id)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->execute([
                $username,
                $email,
                $hashedPassword,
                $googleId
            ]);

            $user = [
    "id" => $conn->lastInsertId(),
    "username" => $username,
    "session_version" => 0
];
        }
    }

    // Start authenticated session
    session_regenerate_id(true);

    $_SESSION["user_id"] = $user["id"];
    $_SESSION["username"] = $user["username"];
    $_SESSION["session_version"] = $user["session_version"];
clearAttempts($conn, "google_login", $rateLimitIdentifier);
    header("Location: dashboard.php");
    exit();

} catch (Throwable $e) {
recordAttempt($conn, "google_login", $rateLimitIdentifier);
    error_log("Google login error: " . $e->getMessage());

    $_SESSION["error"] = "Google sign-in failed. Please try again.";

    header("Location: index.php");
    exit();
}
