<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $report_id = $_POST['report_id'];
    $action_taken = trim($_POST['action_taken'] ?? '');

    // Validate Input
    if (empty($action_taken)) {
        echo "<script>alert('❌ Action must be provided!'); window.history.back();</script>";
        exit();
    }

    // Update Report Action
    $stmt = $conn->prepare("UPDATE reports SET action_taken = :action_taken WHERE id = :report_id");
    $stmt->bindParam(':action_taken', $action_taken);
    $stmt->bindParam(':report_id', $report_id);

    if ($stmt->execute()) {
        echo "<script>
                alert('✅ Action recorded successfully!');
                window.location.href='teacher_reports.php';
              </script>";
    } else {
        echo "<script>
                alert('❌ Error recording action! Please try again.');
                window.history.back();
              </script>";
    }
}
?>
