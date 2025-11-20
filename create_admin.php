<?php
session_start();
include 'config.php';

// Admin account details
$fullname = "System Administrator";
$email = "admin@antibullying.com";
$password = "admin123"; // Default password - change this after first login
$role = "admin";
$status = "approved"; // Admin accounts are auto-approved

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

try {
    // Check if admin email already exists
    $checkUser = $conn->prepare("SELECT * FROM users WHERE email = :email");
    $checkUser->bindParam(':email', $email);
    $checkUser->execute();

    if ($checkUser->rowCount() > 0) {
        echo "<h2>Admin Account Already Exists</h2>";
        echo "<p>An admin account with email <strong>$email</strong> already exists.</p>";
        $existingUser = $checkUser->fetch(PDO::FETCH_ASSOC);
        echo "<p><strong>Existing Admin Details:</strong></p>";
        echo "<ul>";
        echo "<li>ID: " . htmlspecialchars($existingUser['id']) . "</li>";
        echo "<li>Full Name: " . htmlspecialchars($existingUser['fullname']) . "</li>";
        echo "<li>Email: " . htmlspecialchars($existingUser['email']) . "</li>";
        echo "<li>Role: " . htmlspecialchars($existingUser['role']) . "</li>";
        echo "<li>Status: " . htmlspecialchars($existingUser['status']) . "</li>";
        echo "</ul>";
    } else {
        // Insert new admin user
        $sql = "INSERT INTO users (fullname, email, password, role, status) VALUES (:fullname, :email, :password, :role, :status)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':fullname', $fullname);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':status', $status);

        if ($stmt->execute()) {
            echo "<h2>Admin Account Created Successfully!</h2>";
            echo "<p><strong>Admin Account Details:</strong></p>";
            echo "<ul>";
            echo "<li><strong>Full Name:</strong> " . htmlspecialchars($fullname) . "</li>";
            echo "<li><strong>Email:</strong> " . htmlspecialchars($email) . "</li>";
            echo "<li><strong>Password:</strong> " . htmlspecialchars($password) . " <em>(Please change this after first login)</em></li>";
            echo "<li><strong>Role:</strong> " . htmlspecialchars($role) . "</li>";
            echo "<li><strong>Status:</strong> " . htmlspecialchars($status) . "</li>";
            echo "</ul>";
            echo "<p><a href='index.php' class='btn btn-primary'>Go to Homepage</a></p>";
        } else {
            echo "<h2>Error Creating Admin Account</h2>";
            echo "<p>Failed to create admin account. Please try again.</p>";
        }
    }
} catch (PDOException $e) {
    echo "<h2>Database Error</h2>";
    echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Admin Account</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            padding: 20px;
            background-color: #f8f9fa;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <?php
        // The PHP output is already above
        ?>
    </div>
</body>
</html>

