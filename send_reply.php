<?php
session_start();
include 'config.php';

// Ensure teacher is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teacher') {
    header("Location: index.php");
    exit();
}

$teacher_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message_id = $_POST['message_id'] ?? null;
    $student_id = $_POST['student_id'] ?? null;
    $reply_message = trim($_POST['reply_message'] ?? '');

    // Validate Inputs
    if (empty($message_id) || empty($reply_message) || empty($student_id)) {
        $_SESSION['error_message'] = "All fields must be filled!";
        header("Location: teacher_dashboard.php?section=messages");
        exit();
    }

    // Insert Reply into Database
    $stmt = $conn->prepare("INSERT INTO teacher_replies (message_id, sender_id, receiver_id, reply, replied_at) 
                           VALUES (:message_id, :teacher_id, :student_id, :reply_message, NOW())");

    $stmt->bindParam(':message_id', $message_id);
    $stmt->bindParam(':teacher_id', $teacher_id);
    $stmt->bindParam(':student_id', $student_id);
    $stmt->bindParam(':reply_message', $reply_message);

    if ($stmt->execute()) {
        // Update message status to read
        $stmt_update = $conn->prepare("UPDATE messages SET status = 'read' WHERE id = :message_id");
        $stmt_update->bindParam(':message_id', $message_id);
        $stmt_update->execute();
        
        $_SESSION['success_message'] = "Reply sent successfully!";
        header("Location: teacher_dashboard.php?success=Reply sent successfully!");
        exit();
    } else {
        $_SESSION['error_message'] = "Error sending reply! Please try again.";
        header("Location: teacher_dashboard.php?section=messages");
        exit();
    }
} else {
    header("Location: teacher_dashboard.php");
    exit();
}
?>
