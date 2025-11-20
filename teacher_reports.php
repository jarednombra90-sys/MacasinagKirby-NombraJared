<?php
session_start();
include 'config.php';

// Ensure user is logged in as a teacher
if ($_SESSION['role'] !== 'teacher') {
    echo "<script>alert('❌ Access Denied!'); window.location.href='login.php';</script>";
    exit();
}

// Fetch student reports
$stmt = $conn->query("SELECT r.id, r.victim_name, r.bully_name, r.incident_type, r.incident_location, r.severity_level, r.description, r.submitted_at, r.action_taken, s.fullname AS student_name 
                      FROM reports r 
                      JOIN users s ON r.student_id = s.id 
                      ORDER BY r.submitted_at DESC");
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Reports</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <h1 class="text-center">📑 Student Bullying Reports</h1>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Victim Name</th>
                    <th>Bully Name</th>
                    <th>Incident Type</th>
                    <th>Location</th>
                    <th>Severity</th>
                    <th>Description</th>
                    <th>Submitted At</th>
                    <th>Action Taken</th>
                    <th>Take Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $report): ?>
                    <tr>
                        <td><?= htmlspecialchars($report['student_name']); ?></td>
                        <td><?= htmlspecialchars($report['victim_name']); ?></td>
                        <td><?= htmlspecialchars($report['bully_name']); ?></td>
                        <td><?= htmlspecialchars($report['incident_type']); ?></td>
                        <td><?= htmlspecialchars($report['incident_location']); ?></td>
                        <td><?= htmlspecialchars($report['severity_level']); ?></td>
                        <td><?= htmlspecialchars($report['description']); ?></td>
                        <td><?= htmlspecialchars($report['submitted_at']); ?></td>
                        <td><?= htmlspecialchars($report['action_taken'] ?: '⏳ No action yet'); ?></td>
                        <td>
                            <form action="process_action.php" method="POST">
                                <input type="hidden" name="report_id" value="<?= $report['id']; ?>">
                                <textarea class="form-control" name="action_taken" required placeholder="Enter action"></textarea>
                                <button type="submit" class="btn btn-success btn-sm mt-1">✅ Submit Action</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
