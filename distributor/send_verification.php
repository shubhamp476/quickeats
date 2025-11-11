<?php
require_once 'config.php'; // Includes DB connection, SMTP config, and session_start()

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// If you used Composer
require 'vendor/autoload.php';


// IMPORTANT: Set content type to JSON for AJAX response
header('Content-Type: application/json');

// Initialize response array
$response = ['success' => false, 'message' => 'An unknown error occurred. / एक अज्ञात त्रुटि हुई।'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $mysqli->real_escape_string(trim($_POST['email'] ?? ''));

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = "Please enter a valid email address. / कृपया एक मान्य ईमेल पता दर्ज करें।";
        echo json_encode($response);
        exit();
    }

    // Generate a unique verification token
    $token = bin2hex(random_bytes(32)); // 64 character hex string
    $expiry_time = date("Y-m-d H:i:s", strtotime('+1 hour')); // Token valid for 1 hour

    // Check if email already exists and its verification status
    $stmt = $mysqli->prepare("SELECT id, email_verified_at FROM distributor_applications WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if ($user && $user['email_verified_at'] !== NULL) {
        // Email already verified
        // Set the session variable so JS can update the form state
        $_SESSION['verified_email'] = $email;
        $response = ['success' => true, 'message' => "This email is already verified. You can now fill the application. / यह ईमेल पहले से सत्यापित है। अब आप आवेदन भर सकते हैं।", 'already_verified' => true];
        echo json_encode($response);
        exit();
    }

    if ($user) {
        // Email exists but not verified, update token
        $sql = "UPDATE distributor_applications SET verification_token = ?, token_expiry_at = ?, updated_at = NOW() WHERE email = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("sss", $token, $expiry_time, $email);
    } else {
        // New email, insert new record
        $sql = "INSERT INTO distributor_applications (email, verification_token, token_expiry_at) VALUES (?, ?, ?)";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("sss", $email, $token, $expiry_time);
    }

    if ($stmt->execute()) {
        // Send verification email
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            // CHANGE THIS LINE: Disable debug output for production
            $mail->SMTPDebug = SMTP::DEBUG_OFF; // Set to 0 or SMTP::DEBUG_OFF for no debug output [1, 2, 3, 5]
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_USERNAME;
            $mail->Password = SMTP_PASSWORD;
            $mail->SMTPSecure = SMTP_ENCRYPTION;
            $mail->Port = SMTP_PORT;
            $mail->CharSet = 'UTF-8';

            $mail->setFrom(SMTP_USERNAME, 'Distributor Application');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Verify Your Email for Distributor Application / वितरक आवेदन के लिए अपना ईमेल सत्यापित करें';
            $verification_link = BASE_URL . '/index.php?token=' . $token;
            $mail->Body    = "प्रिय आवेदक,<br><br>आपका वितरक आवेदन शुरू करने के लिए धन्यवाद। अपना ईमेल पता सत्यापित करने के लिए कृपया नीचे दिए गए लिंक पर क्लिक करें:<br><br><a href='{$verification_link}'>ईमेल पता सत्यापित करें</a><br><br>यदि आपने इसका अनुरोध नहीं किया है, तो कृपया इस ईमेल को अनदेखा करें।<br><br>साभार,<br>वितरक आवेदन टीम<hr>Dear Applicant,<br><br>Thank you for starting your distributor application. Please click the link below to verify your email address:<br><br><a href='{$verification_link}'>Verify Email Address</a><br><br>If you did not request this, please ignore this email.<br><br>Regards,<br>Distributor Application Team";
            $mail->AltBody = "प्रिय आवेदक,\n\nआपका वितरक आवेदन शुरू करने के लिए धन्यवाद। अपना ईमेल पता सत्यापित करने के लिए कृपया इस लिंक पर जाएं: {$verification_link}\n\nयदि आपने इसका अनुरोध नहीं किया है, तो कृपया इस ईमेल को अनदेखा करें।\n\nसाभार,\nवितरक आवेदन टीम\n\n---\n\nDear Applicant,\n\nThank you for starting your distributor application. Please visit the following link to verify your email address: {$verification_link}\n\nIf you did not request this, please ignore this email.\n\nRegards,\nDistributor Application Team";

            $mail->send();
            $response = [
                'success' => true,
                'message' => "A verification link has been sent to your email. Please check your inbox (and spam folder). / आपके ईमेल पर एक सत्यापन लिंक भेजा गया है। कृपया अपना इनबॉक्स (और स्पैम फ़ोल्डर) जांचें।",
                'already_verified' => false
            ];
            echo json_encode($response);
            exit();
        } catch (Exception $e) {
            $response['message'] = "Failed to send verification email. Mailer Error: {$mail->ErrorInfo} / सत्यापन ईमेल भेजने में विफल रहा। मेलर त्रुटि: {$mail->ErrorInfo}";
            error_log("PHPMailer Error: " . $mail->ErrorInfo);
        }
    } else {
        $response['message'] = "Error executing database statement: " . $mysqli->error . " / डेटाबेस स्टेटमेंट निष्पादित करने में त्रुटि: " . $mysqli->error;
    }

    $stmt->close();
    echo json_encode($response);
    exit();
} else {
    $response['message'] = "Invalid request method. / अमान्य अनुरोध विधि।";
    echo json_encode($response);
    exit();
}
$mysqli->close();
?>