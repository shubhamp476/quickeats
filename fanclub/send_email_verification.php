<?php
// send_email_verification.php
include_once __DIR__ . '/db.php'; // Your database connection

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Adjust this path based on your PHPMailer installation
// If using Composer:
require 'vendor/autoload.php';
// If manual installation (e.g., in a 'libs' folder):
// require 'libs/PHPMailer/src/Exception.php';
// require 'libs/PHPMailer/src/PHPMailer.php';
// require 'libs/PHPMailer/src/SMTP.php';

header('Content-Type: application/json'); // Respond with JSON

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);

    if (!$email) {
        $response['message'] = 'Invalid email address.';
        echo json_encode($response);
        exit;
    }

    // Check if email is already verified and still valid within the attempts table
    $stmt = $conn->prepare("SELECT is_verified FROM email_verification_attempts WHERE email = ? AND is_verified = 1 AND expires_at > NOW()");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $response['success'] = true;
        $response['message'] = 'Email is already verified.';
        echo json_encode($response);
        exit;
    }
    $stmt->close();

    // Generate a new token
    $verification_token = bin2hex(random_bytes(32)); // Generates a 64-character hex string

    // Delete old unverified tokens for this email to prevent spamming the table with old attempts
    $stmt = $conn->prepare("DELETE FROM email_verification_attempts WHERE email = ? AND is_verified = 0");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->close();

    // Insert the new token
    $stmt = $conn->prepare("INSERT INTO email_verification_attempts (email, verification_token, expires_at) VALUES (?, ?, (CURRENT_TIMESTAMP + INTERVAL 1 HOUR))");
    $stmt->bind_param("ss", $email, $verification_token);

    if ($stmt->execute()) {
        // Send verification email
        $mail = new PHPMailer(true);
        try {
            // Server settings (REPLACE WITH YOUR ACTUAL SMTP DETAILS)
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com'; // e.g., 'smtp.gmail.com'
            $mail->SMTPAuth   = true;
            $mail->Username   = 'shubhampan47610@gmail.com'; // Your SMTP username
            $mail->Password   = 'diow qeqp bovp uuih';   // Your SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Use ENCRYPTION_SMTPS for SSL/465
            $mail->Port       = 587; // TCP port to connect to (e.g., 587 for TLS, 465 for SSL)

            $mail->setFrom('no-reply@yourdomain.com', 'O\'Yes Wall of Fame Application');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Verify Your Email for O\'Yes Wall of Fame Application';
            $verification_link = "http://" . $_SERVER['HTTP_HOST'] . "/fanclub/verify_email_for_form.php?token=" . $verification_token;

            $mail->Body    = "
                <p>Hello,</p>
                <p>Thank you for starting your O'Yes Wall of Fame application.</p>
                <p>Please click the link below to verify your email address:</p>
                <p><a href='{$verification_link}'>Verify My Email Address</a></p>
                <p>This link will expire in 1 hour.</p>
                <p>If you did not initiate this, please ignore this email.</p>
                <p>Best regards,<br>The O'Yes Team</p>
            ";
            $mail->AltBody = "Hello,\n\nThank you for starting your O'Yes Wall of Fame application.\n\nPlease visit the following link to verify your email address: {$verification_link}\n\nThis link will expire in 1 hour.\n\nIf you did not initiate this, please ignore this email.\n\nBest regards,\nThe O'Yes Team";

            $mail->send();
            $response['success'] = true;
            $response['message'] = 'Verification email sent. Please check your inbox.';
        } catch (Exception $e) {
            $response['message'] = 'Failed to send verification email. Mailer Error: ' . $mail->ErrorInfo;
            // In a production environment, you would log $e->getMessage() for debugging.
        }
    } else {
        $response['message'] = 'Database error: ' . $stmt->error;
    }
    $stmt->close();
} else {
    $response['message'] = 'Invalid request method.';
}

$conn->close();
echo json_encode($response);
?>