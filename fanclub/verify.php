<?php
include_once __DIR__ . '/db.php'; // Your database connection

$message = "";
$status = "error";

if (isset($_GET['token']) && !empty($_GET['token'])) {
    $token = $_GET['token'];

    // Prepare and execute the statement to find the post with the given token
    // And ensure it hasn't been verified yet (is_verified = 0)
    $stmt = $conn->prepare("SELECT id FROM fan_club_posts WHERE verification_token = ? AND is_verified = 0");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Token found and not yet verified, update is_verified to 1
        $row = $result->fetch_assoc();
        $post_id = $row['id'];

        $update_stmt = $conn->prepare("UPDATE fan_club_posts SET is_verified = 1, verification_token = NULL WHERE id = ?");
        $update_stmt->bind_param("i", $post_id);

        if ($update_stmt->execute()) {
            $message = "Your email has been successfully verified! Your submission will now be reviewed by an administrator.";
            $status = "success";
        } else {
            $message = "Error updating verification status: " . $update_stmt->error;
        }
        $update_stmt->close();
    } else {
        $message = "Invalid or expired verification link, or email already verified.";
    }
    $stmt->close();
} else {
    $message = "No verification token provided.";
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #1a202c; /* Dark background */
            color: #cbd5e0; /* Light text */
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #2d3748; /* Darker background for container */
            padding: 2.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 500px;
            width: 90%;
        }
        .success {
            color: #48bb78; /* Green for success */
        }
        .error {
            color: #fc8181; /* Red for error */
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
        <a href="index.php" class="home-link">Go to Wall of Fame</a>
    </div>
</body>
</html>