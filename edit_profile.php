<?php
session_start();
include 'config.php';

$student_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['profile_pic'])) {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["profile_pic"]["name"]);
    move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file);

    // Update profile picture in database
    $stmt = $conn->prepare("UPDATE users SET profile_pic = :profile_pic WHERE id = :id");
    $stmt->bindParam(':profile_pic', $target_file);
    $stmt->bindParam(':id', $student_id);
    $stmt->execute();

    $_SESSION['success_message'] = "Profile picture updated successfully!";
    header("Location: student_profile.php");
    exit();
}
?>
