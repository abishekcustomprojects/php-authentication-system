
<?php

require_once "csrf.php";
require "db.php";

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register_form.php");
    exit();
}

// Verify CSRF token
verifyCsrfToken();

// Get registration details
$username = trim($_POST["username"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirm_password"] ?? "";

if ($username === "" || $email === "" ||
    $password === "" || $confirmPassword === "") {

    $_SESSION["error"] = "Please fill in all fields.";

}
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $_SESSION["error"] = "Please enter a valid email address.";

}
elseif (strlen($password) < 8) {

    $_SESSION["error"] = "Password must contain at least 8 characters.";

}
elseif ($password !== $confirmPassword) {

    $_SESSION["error"] = "Passwords do not match.";

}
else {

    try {

        $check = $conn->prepare(
            "SELECT id FROM users WHERE username = ? OR email = ?"
        );

        $check->execute([$username, $email]);

        if ($check->fetch()) {

            $_SESSION["error"] = "Username or email already exists.";

        } else {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $sql = "INSERT INTO users (username, email, password)
                    VALUES (?, ?, ?)";

            $stmt = $conn->prepare($sql);
            $stmt->execute([$username, $email, $hashedPassword]);

            $_SESSION["success"] = "Account created successfully!";

            header("Location: index.php");
            exit();
        }

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $_SESSION["error"] = "Something went wrong. Please try again.";
    }
}

header("Location: register_form.php");
exit();
