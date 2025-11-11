<?php
// verify_email_for_form.php
include_once __DIR__ . '/db.php'; // Your database connection

$message = "";
$status = "error";
$verified_email = ""; // To pass back to index.php

if (isset($_GET['token']) && !empty($_GET['token'])) {
    $token = $_GET['token'];

    // Find the token and check if it's not expired and not already verified
    $stmt = $conn->prepare("SELECT id, email, is_verified, expires_at FROM email_verification_attempts WHERE verification_token = ? AND expires_at > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $attempt_id = $row['id'];
        $email_to_verify = $row['email'];

        if ($row['is_verified'] == 1) {
            $message = "This email has already been verified.";
            $status = "success"; // Still a success, just already done
            $verified_email = $email_to_verify;
        } else {
            // Mark as verified
            $update_stmt = $conn->prepare("UPDATE email_verification_attempts SET is_verified = 1 WHERE id = ?");
            $update_stmt->bind_param("i", $attempt_id);

            if ($update_stmt->execute()) {
                $message = "Your email has been successfully verified! You can now return to the application form.";
                $status = "success";
                $verified_email = $email_to_verify;
            } else {
                $message = "Error updating verification status: " . $update_stmt->error;
            }
            $update_stmt->close();
        }
    } else {
        $message = "Invalid or expired verification link.";
    }
    $stmt->close();
} else {
    $message = "No verification token provided.";
}

$conn->close();

// Redirect back to index.php with verification status
// This allows index.php to pre-fill and disable the email field
if ($status == "success" && !empty($verified_email)) {
    // Redirect back to index.php with email as GET parameter
    header("Location: /fanclub/index.php?email_verified=true&email=" . urlencode($verified_email));

    exit();
} else {
    // If there was an error, display a simple page
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Email Verification Status</title>
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
        <style>
            body {
                background-color: #1a202c;
                color: #cbd5e0;
                font-family: Arial, sans-serif;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                margin: 0;
            }
            .container {
                background-color: #2d3748;
                padding: 2.5rem;
                border-radius: 0.75rem;
                box-shadow: 0 10px 15px rgba(0, 0, 0, 0.2);
                text-align: center;
                max-width: 500px;
                width: 90%;
            }
            .success {
                color: #48bb78;
            }
            .error {
                color: #fc8181;
            }
            .home-link {
                display: inline-block;
                margin-top: 1.5rem;
                background-color: #4c51bf;
                color: white;
                padding: 0.75rem 1.5rem;
                border-radius: 0.5rem;
                text-decoration: none;
                transition: background-color 0.3s ease;
            }
            .home-link:hover {
                background-color: #5a63c7;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1 class="text-3xl font-bold mb-4 <?php echo $status; ?>">Email Verification</h1>
            <p class="text-lg"><?php echo $message; ?></p>
            <a href="index.php" class="home-link">Return to Application</a>
        </div>
    </body>
    </html>
    <?php
}
?>