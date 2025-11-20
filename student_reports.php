<?php
session_start();
include 'config.php';

// Ensure student is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'student') {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

// Fetch all reports by student
$stmt = $conn->prepare("SELECT id, incident_type, status, incident_date FROM reports WHERE student_id = :student_id ORDER BY incident_date DESC");
$stmt->bindParam(':student_id', $student_id);
$stmt->execute();
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Reports</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .table-container {
            margin-top: 30px;
        }
        .badge-pending {
            background-color: #ffcc00;
            color: black;
        }
        .badge-resolved {
            background-color: #28a745;
            color: white;
        }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="student_dashboard.php">Anti-Bullying Reporting System</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="text-center">📄 My Submitted Reports</h2>

        <div class="table-container">
            <?php if (empty($reports)): ?>
                <div class="alert alert-warning text-center">You haven't submitted any reports yet.</div>
            <?php else: ?>
                <table class="table table-hover shadow-sm">
                    <thead class="table-primary">
                        <tr>
                            <th>Report ID</th>
                            <th>Incident Type</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reports as $report): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($report['id']); ?></td>
                                <td><?php echo htmlspecialchars($report['incident_type']); ?></td>
                                <td><?php echo htmlspecialchars($report['incident_date']); ?></td>
                                <td>
                                    <?php if ($report['status'] === 'pending'): ?>
                                        <span class="badge badge-pending">Pending</span>
                                    <?php else: ?>
                                        <span class="badge badge-resolved">Resolved</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="view_report.php?id=<?php echo $report['id']; ?>" class="btn btn-info btn-sm">🔍 View Details</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
