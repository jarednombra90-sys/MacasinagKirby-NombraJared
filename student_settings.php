<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settings</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { transition: background 0.5s ease-in-out, color 0.5s ease-in-out; }
        .dark-mode { background-color: #222; color: white; }
        .dark-mode .settings-container { background: #333; }
        .settings-container { max-width: 600px; margin: auto; text-align: center; padding: 40px; background: white; border-radius: 10px; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); }
        .btn-toggle, .btn-save, .btn-privacy, .btn-notify, .btn-security { background: linear-gradient(135deg, #007bff, #00c6ff); color: white; border: none; padding: 12px; font-size: 18px; border-radius: 8px; cursor: pointer; transition: 0.3s; width: 100%; }
        .btn-toggle:hover { background: linear-gradient(135deg, #0056b3, #0086d1); }
        .btn-save:hover, .btn-privacy:hover, .btn-notify:hover, .btn-security:hover { background: linear-gradient(135deg, #0056b3, #0086d1); }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <h1 class="navbar-brand">⚙ Settings</h1>
            <button onclick="window.history.back()" class="btn btn-light">⬅ Back</button>
        </div>
    </nav>

    <div class="settings-container mt-4">
        <h2>🛠 Account Settings</h2>

        <h3>👤 Profile Customization</h3>
        <form action="update_profile.php" method="POST">
            <input type="text" name="fullname" placeholder="Change Full Name" class="form-control mb-2">
            <input type="file" name="avatar" class="form-control mb-2">
            <button type="submit" class="btn-save">💾 Save Changes</button>
        </form>

        <h3>🔒 Privacy Settings</h3>
        <form action="update_privacy.php" method="POST">
            <label><input type="checkbox" name="hide_messages"> Hide messages from others</label><br>
            <label><input type="checkbox" name="data_sharing"> Disable data sharing</label><br>
            <button type="submit" class="btn-privacy">🔐 Update Privacy</button>
        </form>

        <h3>📢 Notification Preferences</h3>
        <form action="update_notifications.php" method="POST">
            <label><input type="checkbox" name="email_alerts"> Enable email alerts</label><br>
            <label><input type="checkbox" name="sms_alerts"> Enable SMS alerts</label><br>
            <button type="submit" class="btn-notify">📩 Update Notifications</button>
        </form>

        <h3>🔑 Security Enhancements</h3>
        <form action="change_password.php" method="POST">
            <input type="password" name="old_password" placeholder="Current Password" class="form-control mb-2">
            <input type="password" name="new_password" placeholder="New Password" class="form-control mb-2">
            <button type="submit" class="btn-security">🔁 Change Password</button>
        </form>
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
