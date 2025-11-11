<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Use correct path for db.php (one directory up from admin)
include_once __DIR__ . '/../db.php'; 


if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: admin_login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $post_id = (int)$_POST['id'];

    if ($post_id <= 0) {
        header('Location: admin.php?status=error&message=' . urlencode('Invalid post ID.'));
        exit;
    }

    
    $stmt_select = $conn->prepare("SELECT file_path FROM fan_club_posts WHERE id = ?");
    if ($stmt_select) {
        $stmt_select->bind_param("i", $post_id);
        $stmt_select->execute();
        $result = $stmt_select->get_result();
        $file_data = $result->fetch_assoc();
        $stmt_select->close();

        if ($file_data && !empty($file_data['file_path'])) {
            $file_path = $file_data['file_path'];

            // Fix: Ensure correct path for file deletion from admin directory
            if (strpos($file_path, '/') !== 0 && strpos($file_path, 'http') !== 0) {
                $file_path = __DIR__ . '/../' . ltrim($file_path, '/');
            }

            if (file_exists($file_path)) {
                if (!unlink($file_path)) {
                    header('Location: admin.php?status=error&message=' . urlencode('Could not delete file from server. Permissions issue?'));
                    exit;
                }
            } else {
                
            }
        }
    } else {
        header('Location: admin.php?status=error&message=' . urlencode('Database error selecting file path: ' . $conn->error));
        exit;
    }


    // 3. डेटाबेस से एंट्री डिलीट करें
    $stmt_delete = $conn->prepare("DELETE FROM fan_club_posts WHERE id = ?");
    if ($stmt_delete) {
        $stmt_delete->bind_param("i", $post_id);
        if ($stmt_delete->execute()) {
            if ($stmt_delete->affected_rows > 0) {
                header('Location: admin.php?status=deleted');
            } else {
                header('Location: admin.php?status=error&message=' . urlencode('Post not found or already deleted.'));
            }
        } else {
            header('Location: admin.php?status=error&message=' . urlencode('Database error deleting post: ' . $stmt_delete->error));
        }
        $stmt_delete->close();
    } else {
        header('Location: admin.php?status=error&message=' . urlencode('Database error preparing delete statement: ' . $conn->error));
    }
} else {
    header('Location: admin.php?status=error&message=' . urlencode('Invalid request for delete.'));
}
exit;
?>