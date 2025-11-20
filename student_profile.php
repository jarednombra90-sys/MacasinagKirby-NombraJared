<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo "<h2 style='color: red; text-align: center;'>Session Error: User not logged in.</h2>";
    exit();
}

$student_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT fullname, email, profile_pic FROM users WHERE id = :id");
$stmt->bindParam(':id', $student_id);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Set default profile picture if none exists
$profile_pic = !empty($user['profile_pic']) ? htmlspecialchars($user['profile_pic']) : "default-avatar.png";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Profile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { transition: background 0.5s ease-in-out, color 0.5s ease-in-out; }
        .dark-mode { background-color: #222; color: white; }
        .dark-mode .profile-card { background: #333; }
        .profile-card {
            max-width: 500px;
            margin: auto;
            background: linear-gradient(135deg, #007bff, #00c6ff);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
        }
        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
        }
        .btn-custom, .btn-back {
            background: linear-gradient(135deg, #ff758c, #ff7eb3);
            color: white;
            border: none;
            padding: 12px;
            font-size: 18px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
            width: 100%;
        }
        .btn-custom:hover, .btn-back:hover {
            background: linear-gradient(135deg, #ff4f76, #ff2e60);
        }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <h1 class="navbar-brand">👤 Student Profile</h1>
            <button onclick="window.history.back()" class="btn btn-light">⬅ Back</button>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="profile-card">
            <img src="<?php echo $profile_pic; ?>" alt="Profile Picture" class="profile-img">
            <h2><?php echo htmlspecialchars($user['fullname']); ?></h2>
            <p><?php echo htmlspecialchars($user['email']); ?></p>

            <br>
            <a href="edit_profile.php" class="btn-custom">✏️ Edit Profile</a>
            <button onclick="toggleDarkMode()" class="btn-back mt-3">🌙 Toggle Dark Mode</button>
        </div>
    </div>

    <script>
        function toggleDarkMode() {
            document.body.classList.toggle("dark-mode");
            localStorage.setItem("darkMode", document.body.classList.contains("dark-mode"));
        }

        document.addEventListener("DOMContentLoaded", function () {
            if (localStorage.getItem("darkMode") === "true") {
                document.body.classList.add("dark-mode");
            }
        });
    </script>

</body>
</html>

