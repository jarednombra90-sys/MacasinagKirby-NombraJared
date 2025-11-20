<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $teacher_id = $_POST['teacher_id'];
    $message = trim($_POST['message']);
    $student_id = $_SESSION['user_id'];

    // Validate Inputs
    if (empty($teacher_id) || empty($message)) {
        echo "<script>alert('❌ All fields must be filled!'); window.history.back();</script>";
        exit();
    }

    // Insert Message into Database
    $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, status, sent_at) 
                            VALUES (:student_id, :teacher_id, :message, 'unread', NOW())");
    $stmt->bindParam(':student_id', $student_id);
    $stmt->bindParam(':teacher_id', $teacher_id);
    $stmt->bindParam(':message', $message);

    if ($stmt->execute()) {
        echo "<script>
                alert('✅ Message Sent Successfully!');
                window.location.href='student_messages.php';
              </script>";
    } else {
        echo "<script>
                alert('❌ Error sending message! Please try again.');
                window.history.back();
              </script>";
    }
}
?>
