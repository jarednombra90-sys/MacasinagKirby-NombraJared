<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('You must log in first!'); window.location.href='index.html';</script>";
    exit();
}

// User is logged in, display dashboard
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Anti-Bullying System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card p-4 shadow">
            <h2 class="text-center text-primary">Welcome, <?php echo $_SESSION['fullname']; ?>!</h2>
            <p class="text-center">You are now logged in.</p>
            <a href="logout.php" class="btn btn-danger w-100">Logout</a>
        </div>
    </div>
</body>
</html>
