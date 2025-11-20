<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    echo "<script>alert('Access Denied! Redirecting to homepage.'); window.location.href='index.html';</script>";
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Bullying - Anti-Bullying System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="#">Anti-Bullying System</a>
            <div class="d-flex">
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="card p-4 shadow">
            <h2 class="text-center text-primary">Report a Bullying Incident</h2>
            <form action="submit_report.php" method="POST">
    <div class="mb-3">
        <label class="form-label">Type of Bullying:</label>
        <select class="form-select" name="incident_type">
            <option value="Physical">Physical</option>
            <option value="Verbal">Verbal</option>
            <option value="Cyberbullying">Cyberbullying</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Incident Details:</label>
        <textarea class="form-control" name="description" required></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Location:</label>
        <input type="text" class="form-control" name="location" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">Submit Report</button>
</form>

        </div>
    </div>
</body>
</html>
