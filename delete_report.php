<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['report_id'])) {
    $report_id = intval($_POST['report_id']);
    $student_id = $_SESSION['user_id'];

    // Ensure the student owns the report
    $stmt = $conn->prepare("DELETE FROM reports WHERE id = ? AND submitted_by = ?");
    $stmt->execute([$report_id, $student_id]);

    header("Location: student_dashboard.php");
    exit;
}
?>
