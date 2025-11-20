<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'teacher' && $_SESSION['role'] != 'admin')) {
    echo "<script>alert('Access Denied!'); window.location.href='index.html';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $sql = "INSERT INTO announcements (title, content) VALUES (:title, :content)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':content', $content);

    if ($stmt->execute()) {
        echo "<script>alert('Announcement posted!'); window.location.href='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error posting announcement. Try again.'); window.history.back();</script>";
    }
}
?>
