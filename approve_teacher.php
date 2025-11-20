<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $teacher_id = $_POST['teacher_id'];

    // Validate Input
    if (empty($teacher_id)) {
        echo "<script>alert('❌ Invalid request!'); window.history.back();</script>";
        exit();
    }

    // Approve Teacher
    $stmt = $conn->prepare("UPDATE users SET status = 'approved' WHERE id = :teacher_id");
    $stmt->bindParam(':teacher_id', $teacher_id);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Teacher Approved Successfully!'); window.location.href='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('❌ Error approving teacher!'); window.history.back();</script>";
    }
}
?>
