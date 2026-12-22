
<?php

require_once "csrf.php";
require "db.php";

$message = "";
$token = $_GET["token"] ?? "";
$validToken = false;

// Verify token when opening reset link
if ($token !== "") {

    $tokenHash = hash("sha256", $token);

    $stmt = $conn->prepare(
        "SELECT id, email FROM password_resets
         WHERE token_hash = ? AND expires_at > NOW()"
    );

    $stmt->execute([$tokenHash]);
    $resetRequest = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($resetRequest) {
        $validToken = true;
    }
}

// Process new password
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verify CSRF before processing password
    verifyCsrfToken();

    $token = $_POST["token"] ?? "";
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    $tokenHash = hash("sha256", $token);

    $stmt = $conn->prepare(
        "SELECT id, email FROM password_resets
         WHERE token_hash = ? AND expires_at > NOW()"
    );

    $stmt->execute([$tokenHash]);
    $resetRequest = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$resetRequest) {

        $message = "This reset link is invalid or expired.";

    }
    elseif (strlen($password) < 8) {

        $message = "Password must contain at least 8 characters.";
        $validToken = true;

    }
    elseif ($password !== $confirmPassword) {

        $message = "Passwords do not match.";
        $validToken = true;

    }
    else {

        // Hash new password
        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        // Update user password
        $stmt = $conn->prepare(
            "UPDATE users
SET password = ?,
    session_version = session_version + 1
WHERE email = ?"
        );

        $stmt->execute([
            $hashedPassword,
            $resetRequest["email"]
        ]);

        // Delete used reset token
        $stmt = $conn->prepare(
            "DELETE FROM password_resets WHERE email = ?"
        );

        $stmt->execute([$resetRequest["email"]]);

        $_SESSION["success"] =
            "Password changed successfully. Please log in.";

        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password</title>
</head>
<body>

    <h1>Reset Password</h1>

    <?php if ($message !== ""): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if ($validToken): ?>

        <form method="POST" action="reset_password.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars(
                    generateCsrfToken(),
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
            >

            <input
                type="hidden"
                name="token"
                value="<?= htmlspecialchars(
                    $token,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
            >

            <label for="password">New password</label>

            <input
                type="password"
                id="password"
                name="password"
                minlength="8"
                required
            >

            <label for="confirm_password">Confirm password</label>

            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                required
            >

            <button type="submit">Update Password</button>

        </form>

    <?php else: ?>

        <p>Invalid or expired reset link.</p>

        <a href="forgot_password.php">Request another link</a>

    <?php endif; ?>

</body>
</html>
