<?php
session_start();
include 'config.php';

// Ensure only admin can access
if ($_SESSION['role'] != 'admin') {
    echo "<script>alert('Access Denied!'); window.location.href='index.php';</script>";
    exit();
}

// Approve user if clicked
if (isset($_GET['approve_id'])) {
    $approveId = $_GET['approve_id'];
    $sql = "UPDATE users SET status = 'approved' WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $approveId);
    $stmt->execute();
    header("Location: admin_approval.php");
    exit();
}

// Fetch pending users
$sql = "SELECT * FROM users WHERE status = 'pending'";
$stmt = $conn->query($sql);
$pendingUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Approve Accounts</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="admin_dashboard.php">Admin Panel</a>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="text-center">Pending User Approvals</h2>
        <?php if (count($pendingUsers) > 0) : ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>Role</th>
                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pendingUsers as $user) : ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                            <td><?php echo htmlspecialchars($user['role']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><a href="admin_approval.php?approve_id=<?php echo $user['id']; ?>" class="btn btn-success">Approve</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else : ?>
            <p class="text-center">No pending accounts to approve.</p>
        <?php endif; ?>
    </div>

    <footer class="text-center py-4 bg-primary text-white mt-5">
        <p>© 2025 Anti-Bullying System - Creating a safer school environment.</p>
    </footer>
</body>
</html>
