<?php
session_start();
include 'config.php';

$student_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT incident_type, status, incident_date FROM reports WHERE student_id = :student_id");
$stmt->bindParam(':student_id', $student_id);
$stmt->execute();
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Reports</title>
</head>
<body>
    <h1>Submitted Reports</h1>
    <table>
        <tr>
            <th>Incident Type</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
        <?php foreach ($reports as $report): ?>
        <tr>
            <td><?php echo htmlspecialchars($report['incident_type']); ?></td>
            <td><?php echo htmlspecialchars($report['status']); ?></td>
            <td><?php echo htmlspecialchars($report['incident_date']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
