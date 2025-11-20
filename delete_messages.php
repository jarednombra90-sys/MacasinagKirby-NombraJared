<?php
session_start();
include 'config.php';

if (isset($_GET['id'])) {
    $message_id = $_GET['id'];

    // Secure deletion query
    $stmt = $conn->prepare("DELETE FROM messages WHERE id = :message_id AND sender_id = :student_id");
    $stmt->bindParam(':message_id', $message_id);
    $stmt->bindParam(':student_id', $_SESSION['user_id']);

    if ($stmt->execute()) {
        echo "<script>
                alert('✅ Message Deleted Successfully!');
                window.location.href='student_messages.php';
              </script>";
    } else {
        echo "<script>
                alert('❌ Error deleting message! Please try again.');
                window.history.back();
              </script>";
    }
}
?>
