<?php
session_start();
include 'config.php';

// Get role from URL
$role = $_GET['role'] ?? ''; 
$title = "Login"; 
$form_action = "login.php?role={$role}"; 

// Assign proper title based on role
switch ($role) {
    case 'student':
        $title = "Student Login";
        break;
    case 'teacher':
        $title = "Teacher Login";
        break;
    case 'admin':
        $title = "Admin Login";
        break;
    default:
        header("Location: index.php"); 
        exit();
}

// Handle Login Logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT id, fullname, role, password FROM users WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];

        // Redirect based on role
        switch ($user['role']) {
            case 'student':
                header("Location: student_dashboard.php");
                break;
            case 'teacher':
                header("Location: teacher_dashboard.php");
                break;
            case 'admin':
                header("Location: admin_dashboard.php");
                break;
            default:
                echo "Access Denied! Redirecting to homepage.";
                header("refresh:3;url=index.php");
        }
        exit();
    } else {
        $_SESSION['error_message'] = "Invalid email or password.";
        header("Location: index.php?role={$role}&error=1");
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
            <p>Enter your credentials to access your account.</p>
        </div>

        <div class="card mx-auto p-4 shadow-sm" style="max-width: 400px;">
            <?php if (!empty($_SESSION['error_message'])) : ?>
                <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
            <?php endif; ?>
            <form action="<?php echo htmlspecialchars($form_action); ?>" method="POST">
                <div class="mb-3">
                    <label>Email:</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Password:</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
        </div>

        <div class="text-center mt-3">
            <?php if ($role == 'student') : ?>
                <p>Don't have an account? <a href="register.php?role=student">Create Student Account</a></p>
            <?php elseif ($role == 'teacher') : ?>
                <p>Don't have an account? <a href="register.php?role=teacher">Create Teacher Account (Pending Approval)</a></p>
            <?php elseif ($role == 'admin') : ?>
                <p>Don't have an account? <a href="register.php?role=admin">Create Admin Account (Pending Approval)</a></p>
            <?php endif; ?>
        </div>
    </div>

    <footer class="text-center py-4 bg-primary text-white mt-5">
        <p>© 2025 Anti-Bullying System - Creating a safer school environment.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
