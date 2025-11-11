<?php
// upload.php
include_once __DIR__ . '/db.php'; // Your database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $contact = $_POST['contact'] ?? ''; // <-- Add this line here
    $email = $_POST['email'];
    $category = $_POST['category'];
    $caption = $_POST['caption'];

    // --- NEW: Server-side check for in-form email verification ---
    $is_email_verified_form = $_POST['is_email_verified_form'] ?? '0';
    $verified_email_address_from_form = $_POST['verified_email_address'] ?? '';

    // Basic check from hidden fields
    if ($is_email_verified_form !== '1' || $email !== $verified_email_address_from_form) {
        echo "
            <script>
                alert('Error: Email not verified or email address mismatch. Please verify your email.');
                window.location.href = 'index.php';
            </script>
        ";
        exit;
    }

    // Deeper server-side check against the database
    $stmt = $conn->prepare("SELECT id FROM email_verification_attempts WHERE email = ? AND is_verified = 1 AND expires_at > NOW()");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 0) {
        echo "
            <script>
                alert('Error: Email verification could not be confirmed in our records. Please try verifying again.');
                window.location.href = 'index.php';
            </script>
        ";
        exit;
    }
    $stmt->close();
    // --- END NEW CHECK ---


    // The 'verification_token' and 'is_verified' columns in `fan_club_posts`
    // can now reflect that the email was verified *pre-submission*.
    // So, `is_verified` for the post can be set to 1 directly.
    // The `verification_token` in `fan_club_posts` might become redundant if
    // you only rely on the in-form verification. I'll set it to NULL for simplicity.
    $post_verification_token = NULL; // No post-submission email verification needed if in-form is used.

    $target_dir = "uploads/";
    $file_path = "";

    // Handle file upload
    if (isset($_FILES["media"]) && $_FILES["media"]["error"] == 0) {
        $target_file = $target_dir . basename($_FILES["media"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Generate a unique file name to prevent overwrites
        $unique_file_name = uniqid() . '.' . $imageFileType;
        $file_path = $target_dir . $unique_file_name;

        // Check if file already exists (unlikely with uniqid)
        if (file_exists($file_path)) {
            echo "Sorry, file already exists.";
            exit;
        }

        // Allow certain file formats
        $allowed_extensions = array("jpg", "jpeg", "png", "gif", "mp4", "webm", "ogg");
        if (!in_array($imageFileType, $allowed_extensions)) {
            echo "Sorry, only JPG, JPEG, PNG, GIF, MP4, WEBM, OGG files are allowed.";
            exit;
        }

        // Move the uploaded file
        if (move_uploaded_file($_FILES["media"]["tmp_name"], $file_path)) {
            // File uploaded successfully, now insert into database
            // Set is_verified to 1 because email was verified via the form
            // is_approved is still 0, pending admin review
            $stmt = $conn->prepare("INSERT INTO fan_club_posts (name, contact, email, category, caption, file_path, verification_token, is_verified, is_approved, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, 1, 0, NOW())");
            $stmt->bind_param("sssssss", $name, $contact, $email, $category, $caption, $file_path, $post_verification_token); 

            if ($stmt->execute()) {
                // Optionally: Clear the specific email verification attempt from the table
                // This prevents the same verification link from being used for multiple submissions
                // and cleans up the table.
                $clear_stmt = $conn->prepare("DELETE FROM email_verification_attempts WHERE email = ? AND is_verified = 1");
                $clear_stmt->bind_param("s", $email);
                $clear_stmt->execute();
                $clear_stmt->close();

                echo "
                    <script>
                        alert('Your entry has been submitted! It will be reviewed by an administrator.');
                        window.location.href = 'index.php';
                    </script>
                ";
            } else {
                echo "
                    <script>
                        alert('Error: " . $stmt->error . "');
                        window.location.href = 'index.php';
                    </script>
                ";
            }
            $stmt->close();
        } else {
            echo "
                <script>
                    alert('Sorry, there was an error uploading your file.');
                    window.location.href = 'index.php';
                </script>
            ";
        }
    } else {
        echo "
            <script>
                alert('No file uploaded or an upload error occurred.');
                window.location.href = 'index.php';
            </script>
        ";
    }

    $conn->close();
} else {
    // Redirect if accessed directly without POST
    header("Location: index.php");
    exit();
}
?>