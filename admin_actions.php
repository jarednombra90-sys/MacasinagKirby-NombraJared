<?php
session_start();
include 'config.php';

// Ensure only admin can access
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Handle Archive Report
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['archive_report_id'])) {
    $report_id = intval($_POST['archive_report_id']);
    $stmt = $conn->prepare("UPDATE reports SET status = 'archived' WHERE id = ?");
    $stmt->execute([$report_id]);
    header("Location: admin_dashboard.php?success=Report archived successfully");
    exit();
}

// Handle Delete Report
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_report_id'])) {
    $report_id = intval($_POST['delete_report_id']);
    $stmt = $conn->prepare("DELETE FROM reports WHERE id = ?");
    $stmt->execute([$report_id]);
    header("Location: admin_dashboard.php?success=Report deleted successfully");
    exit();
}

// Handle Update Report
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_report_id'])) {
    $report_id = intval($_POST['update_report_id']);
    $victim_name = trim($_POST['victim_name']);
    $bully_name = trim($_POST['bully_name']);
    $incident_type = trim($_POST['incident_type']);
    $incident_date = trim($_POST['incident_date']);
    $incident_location = trim($_POST['incident_location']);
    $severity_level = trim($_POST['severity_level']);
    $witness_name = trim($_POST['witness_name']);
    $description = trim($_POST['description']);
    $status = trim($_POST['status']);
    $action_taken = trim($_POST['action_taken'] ?? '');
    
    $stmt = $conn->prepare("UPDATE reports SET 
                            victim_name = ?, 
                            bully_name = ?, 
                            incident_type = ?, 
                            incident_date = ?, 
                            incident_location = ?, 
                            severity_level = ?, 
                            witness_name = ?, 
                            description = ?, 
                            status = ?,
                            action_taken = ?
                            WHERE id = ?");
    $stmt->execute([$victim_name, $bully_name, $incident_type, $incident_date, 
                    $incident_location, $severity_level, $witness_name, 
                    $description, $status, $action_taken, $report_id]);
    
    header("Location: admin_dashboard.php?success=Report updated successfully");
    exit();
}

header("Location: admin_dashboard.php");
exit();
?>

