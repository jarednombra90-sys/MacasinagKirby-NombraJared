<?php
session_start();
include 'config.php';

$role = $_GET['role'] ?? 'student'; // Default role

// Define title for the registration page
$title = ($role == 'student') ? "Student Registration" : (($role == 'teacher') ? "Teacher Registration (Pending Approval)" : "Admin Registration (Pending Approval)");

// Set approval status: Students auto-approved, teachers/admins need approval
$status = ($role == 'admin' || $role == 'teacher') ? 'pending' : 'approved';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Ensure fields are not empty
    if (empty($fullname) || empty($email) || empty($password)) {
        $_SESSION['error_message'] = "All fields are required.";
        header("Location: index.php?register={$role}&error=1");
        exit();
    }

    // Hash password before storing
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $checkUser = $conn->prepare("SELECT * FROM users WHERE email = :email");
    $checkUser->bindParam(':email', $email);
    $checkUser->execute();

    if ($checkUser->rowCount() > 0) {
        $_SESSION['error_message'] = "Email already exists! Try logging in.";
        header("Location: index.php?register={$role}&error=1");
        exit();
    }

    // Insert new user
    $sql = "INSERT INTO users (fullname, email, password, role, status) VALUES (:fullname, :email, :password, :role, :status)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':fullname', $fullname);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $hashedPassword);
    $stmt->bindParam(':role', $role);
    $stmt->bindParam(':status', $status);

   if ($stmt->execute()) {
    if ($status == 'pending') {
        $_SESSION['success_message'] = 'Your account is waiting for admin approval.';
        header("Location: index.php?register={$role}&success=1");
    } else {
        $_SESSION['success_message'] = 'Account created successfully! Please log in.';
        header("Location: index.php?register={$role}&success=1");
    }
    exit();
}


    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($title); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Anti-Bullying System</a>
        </div>
    </nav>

    <div class="container mt-3 text-center">
        <a href="index.php" class="btn btn-secondary">🏠 Home</a>
        <button onclick="history.back()" class="btn btn-outline-secondary">⬅ Back</button>
    </div>

    <div class="container mt-5">
        <div class="text-center">
            <h2><?php echo htmlspecialchars($title); ?></h2>
            <p>Fill up the form below to create an account.</p>
        </div>

        <div class="card mx-auto p-4 shadow-sm" style="max-width: 400px;">
            <?php if (!empty($_SESSION['error_message'])) : ?>
                <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
            <?php endif; ?>

            <form action="register.php?role=<?php echo htmlspecialchars($role); ?>" method="POST">
                <div class="mb-3">
                    <label>Full Name:</label>
                    <input type="text" name="fullname" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Email:</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Password:</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Create Account</button>
            </form>
        </div>
    </div>

    <footer class="text-center py-4 bg-primary text-white mt-5">
        <p>© 2025 Anti-Bullying System - Creating a safer school environment.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
