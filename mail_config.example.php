<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . "/vendor/autoload.php";

function sendResetEmail($recipientEmail, $resetLink) {

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;

        $mail->Username = "YOUR_GMAIL_ADDRESS";
        $mail->Password = "YOUR_GMAIL_APP_PASSWORD";

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom("YOUR_GMAIL_ADDRESS", "Login System");
        $mail->addAddress($recipientEmail);

        $mail->isHTML(true);
        $mail->Subject = "Password Reset Request";

        $mail->Body = "Password reset link: $resetLink";
        $mail->AltBody = "Reset your password using: $resetLink";

        $mail->send();

        return true;

    } catch (Exception $e) {
        error_log("Mailer error: " . $mail->ErrorInfo);
        return false;
    }
}