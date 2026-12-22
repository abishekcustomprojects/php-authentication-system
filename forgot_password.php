
<?php

session_start();
require_once "csrf.php";
require_once "rate_limit.php";
require "db.php";
require "mail_config.php";


$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verify CSRF token before processing
    verifyCsrfToken();

    $email = trim($_POST["email"] ?? "");

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    }  else {

    // Normalize email for rate limiting
    $rateLimitIdentifier = strtolower($email);

    // Keep the response generic
    $message = "If an account exists with that email, a reset link will be sent.";

    // Check rate limit
    if (!checkRateLimit($conn, "forgot_password", $rateLimitIdentifier)) {

        // Do not process another reset request
        // Keep the same response to prevent email enumeration

    } else {

        // Record every valid reset request
        recordAttempt($conn, "forgot_password", $rateLimitIdentifier);

        $stmt = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);


        // Same response regardless of whether account exists
        $message = "If an account exists with that email, a reset link will be sent.";

        if ($user) {

            // Generate secure random token
            $token = bin2hex(random_bytes(32));

            // Store only token hash
            $tokenHash = hash("sha256", $token);

            // Remove previous reset requests
            $stmt = $conn->prepare(
                "DELETE FROM password_resets WHERE email = ?"
            );

            $stmt->execute([$email]);

            // Store new token with 15-minute expiry
            $stmt = $conn->prepare(
                "INSERT INTO password_resets
                 (email, token_hash, expires_at)
                 VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 15 MINUTE))"
            );

            $stmt->execute([$email, $tokenHash]);

            // Build reset link
            $resetLink = "http://localhost/app/reset_password.php?token="
                       . urlencode($token);

            // Send email
            if (!sendResetEmail($email, $resetLink)) {
                error_log("Password reset email could not be sent.");
            }
        }
    }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password</title>
</head>
<body>

    <h1>Forgot Password?</h1>

    <p>Enter your registered email address.</p>

    <?php if ($message !== ""): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST" action="forgot_password.php">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(generateCsrfToken(), ENT_QUOTES, 'UTF-8') ?>"
        >

        <label for="email">Email address</label>

        <input
            type="email"
            id="email"
            name="email"
            required
        >

        <button type="submit">Send Reset Link</button>

    </form>

    <p><a href="index.php">Back to Login</a></p>

</body>
</html>
