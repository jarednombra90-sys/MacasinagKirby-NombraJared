<?php
session_start();
include 'config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $report_id = $_POST['report_id'] ?? null;

    // Validate Input
    if (!$report_id) {
        echo "<script>alert('❌ Error: Report ID missing!'); window.history.back();</script>";
        exit();
    }

    // ✅ Update Report Status to "🟢 Solved Case"
    $stmt = $conn->prepare("UPDATE reports SET status = '🟢 Solved Case' WHERE id = :report_id");
    $stmt->bindParam(':report_id', $report_id);

    if ($stmt->execute()) {
        echo "<script>
                alert('✅ Report marked as Solved Case successfully!');
                window.location.href='teacher_dashboard.php';
              </script>";
    } else {
        echo "<script>
                alert('❌ Error updating report! Please try again.');
                window.history.back();
              </script>";
    }
}
?>


