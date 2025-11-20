<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'config.php';

try {
    $sqlTotalReports = "SELECT COUNT(*) AS totalReports FROM reports";
    $sqlPendingCases = "SELECT COUNT(*) AS pendingCases FROM reports WHERE status = 'pending'";
    
    $stmtTotal = $conn->query($sqlTotalReports);
    $stmtPending = $conn->query($sqlPendingCases);
    
    // Safely fetch results and default to 0 if query fails
    $resultTotal = $stmtTotal->fetch(PDO::FETCH_ASSOC);
    $totalReports = $resultTotal ? $resultTotal['totalReports'] : 0;
    
    $resultPending = $stmtPending->fetch(PDO::FETCH_ASSOC);
    $pendingCases = $resultPending ? $resultPending['pendingCases'] : 0;
} catch (Exception $e) {
    $totalReports = "N/A";
    $pendingCases = "N/A";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anti-Bullying Reporting System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
                <img src="./image/logo.jpg" alt="Logo" width="40" height="40" class="me-2 rounded-circle" style="object-fit:cover;">
                Anti-Bullying System
            </a>
        </div>
    </nav>

    <header class="hero-section text-center py-5">
        <div class="container">
            <h1>Welcome to the Anti-Bullying System</h1>
            <p>Empowering students, guiding teachers, and managing a safer environment.</p>
            <div class="user-options mt-4 d-flex justify-content-center flex-wrap gap-3">
                <button type="button" class="btn btn-primary mx-2" data-bs-toggle="modal" data-bs-target="#studentLoginModal">Student Login</button>
                <button type="button" class="btn btn-success mx-2" data-bs-toggle="modal" data-bs-target="#teacherLoginModal">Teacher Login</button>
                <button type="button" class="btn btn-danger mx-2" data-bs-toggle="modal" data-bs-target="#adminLoginModal">Admin Login</button>
            </div>
        </div>
    </header>

    <section class="statistics text-center py-5 shadow-sm">
        <div class="container">
            <h2 class="mb-4 fw-bold">Bullying Report Statistics</h2>
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-value"><?php echo htmlspecialchars($totalReports); ?></div>
                        <div class="stat-label">Total Reports</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-value"><?php echo htmlspecialchars($pendingCases); ?></div>
                        <div class="stat-label">Pending Cases</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="faq-section py-5">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Frequently Asked Questions</h2>
            <div class="accordion" id="faqAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                            How do I report bullying?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Click on "Student Login" and submit a report from your dashboard.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                            Who reviews my report?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Teachers and administrators carefully review all reports.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="text-center py-4 text-white">
        <p>© 2025 Anti-Bullying System - Creating a safer school environment.</p>
    </footer>

    <!-- Student Login Modal -->
    <div class="modal fade" id="studentLoginModal" tabindex="-1" aria-labelledby="studentLoginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="studentLoginModalLabel">Student Login</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php if (!empty($_SESSION['error_message']) && isset($_GET['role']) && $_GET['role'] == 'student' && isset($_GET['error'])) : ?>
                        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
                    <?php endif; ?>
                    <form action="login.php?role=student" method="POST">
                        <div class="mb-3">
                            <label for="studentEmail" class="form-label">Email:</label>
                            <input type="email" name="email" id="studentEmail" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="studentPassword" class="form-label">Password:</label>
                            <input type="password" name="password" id="studentPassword" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                    <div class="text-center mt-3">
                        <p class="mb-0">Don't have an account? <button type="button" class="btn btn-link p-0" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#studentRegisterModal">Create Student Account</button></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Teacher Login Modal -->
    <div class="modal fade" id="teacherLoginModal" tabindex="-1" aria-labelledby="teacherLoginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="teacherLoginModalLabel">Teacher Login</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php if (!empty($_SESSION['error_message']) && isset($_GET['role']) && $_GET['role'] == 'teacher' && isset($_GET['error'])) : ?>
                        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
                    <?php endif; ?>
                    <form action="login.php?role=teacher" method="POST">
                        <div class="mb-3">
                            <label for="teacherEmail" class="form-label">Email:</label>
                            <input type="email" name="email" id="teacherEmail" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="teacherPassword" class="form-label">Password:</label>
                            <input type="password" name="password" id="teacherPassword" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Login</button>
                    </form>
                    <div class="text-center mt-3">
                        <p class="mb-0">Don't have an account? <button type="button" class="btn btn-link p-0" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#teacherRegisterModal">Create Teacher Account (Pending Approval)</button></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Login Modal -->
    <div class="modal fade" id="adminLoginModal" tabindex="-1" aria-labelledby="adminLoginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="adminLoginModalLabel">Admin Login</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php if (!empty($_SESSION['error_message']) && isset($_GET['role']) && $_GET['role'] == 'admin' && isset($_GET['error'])) : ?>
                        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
                    <?php endif; ?>
                    <form action="login.php?role=admin" method="POST">
                        <div class="mb-3">
                            <label for="adminEmail" class="form-label">Email:</label>
                            <input type="email" name="email" id="adminEmail" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="adminPassword" class="form-label">Password:</label>
                            <input type="password" name="password" id="adminPassword" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-danger w-100">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Student Registration Modal -->
    <div class="modal fade" id="studentRegisterModal" tabindex="-1" aria-labelledby="studentRegisterModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="studentRegisterModalLabel">Student Registration</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php if (!empty($_SESSION['error_message']) && isset($_GET['register']) && $_GET['register'] == 'student' && isset($_GET['error'])) : ?>
                        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
                    <?php endif; ?>
                    <?php if (!empty($_SESSION['success_message']) && isset($_GET['register']) && $_GET['register'] == 'student' && isset($_GET['success'])) : ?>
                        <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
                    <?php endif; ?>
                    <form action="register.php?role=student" method="POST">
                        <div class="mb-3">
                            <label for="studentRegFullname" class="form-label">Full Name:</label>
                            <input type="text" name="fullname" id="studentRegFullname" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="studentRegEmail" class="form-label">Email:</label>
                            <input type="email" name="email" id="studentRegEmail" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="studentRegPassword" class="form-label">Password:</label>
                            <input type="password" name="password" id="studentRegPassword" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Create Account</button>
                    </form>
                    <div class="text-center mt-3">
                        <p class="mb-0">Already have an account? <button type="button" class="btn btn-link p-0" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#studentLoginModal">Login here</button></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Teacher Registration Modal -->
    <div class="modal fade" id="teacherRegisterModal" tabindex="-1" aria-labelledby="teacherRegisterModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="teacherRegisterModalLabel">Teacher Registration (Pending Approval)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php if (!empty($_SESSION['error_message']) && isset($_GET['register']) && $_GET['register'] == 'teacher' && isset($_GET['error'])) : ?>
                        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
                    <?php endif; ?>
                    <?php if (!empty($_SESSION['success_message']) && isset($_GET['register']) && $_GET['register'] == 'teacher' && isset($_GET['success'])) : ?>
                        <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
                    <?php endif; ?>
                    <form action="register.php?role=teacher" method="POST">
                        <div class="mb-3">
                            <label for="teacherRegFullname" class="form-label">Full Name:</label>
                            <input type="text" name="fullname" id="teacherRegFullname" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="teacherRegEmail" class="form-label">Email:</label>
                            <input type="email" name="email" id="teacherRegEmail" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="teacherRegPassword" class="form-label">Password:</label>
                            <input type="password" name="password" id="teacherRegPassword" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Create Account</button>
                    </form>
                    <div class="text-center mt-3">
                        <p class="mb-0">Already have an account? <button type="button" class="btn btn-link p-0" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#teacherLoginModal">Login here</button></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-open modal if there's an error message and role parameter
        <?php if (!empty($_SESSION['error_message']) && isset($_GET['role']) && isset($_GET['error'])) : ?>
            document.addEventListener('DOMContentLoaded', function() {
                var role = '<?php echo $_GET['role']; ?>';
                var modalId = role + 'LoginModal';
                var modal = new bootstrap.Modal(document.getElementById(modalId));
                modal.show();
            });
        <?php endif; ?>
        
        // Auto-open registration modal if there's an error or success message
        <?php if ((!empty($_SESSION['error_message']) || !empty($_SESSION['success_message'])) && isset($_GET['register'])) : ?>
            document.addEventListener('DOMContentLoaded', function() {
                var role = '<?php echo $_GET['register']; ?>';
                var modalId = role + 'RegisterModal';
                var modal = new bootstrap.Modal(document.getElementById(modalId));
                modal.show();
            });
        <?php endif; ?>
    </script>
</body>
</html>
