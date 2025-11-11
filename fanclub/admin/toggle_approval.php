<?php
session_start();
include_once __DIR__ . '/../db.php';

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: admin_login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post_id'])) {
    $post_id = intval($_POST['post_id']);
    $is_approved = isset($_POST['is_approved']) ? 1 : 0;

    $stmt = $conn->prepare("UPDATE fan_club_posts SET is_approved = ? WHERE id = ?");
    $stmt->bind_param("ii", $is_approved, $post_id);

    if ($stmt->execute()) {
        header("Location: admin.php?status=updated");
    } else {
        header("Location: admin.php?status=error&message=" . urlencode($stmt->error));
    }

    $stmt->close();
    $conn->close();
    exit;
}
?>
