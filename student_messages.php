<?php
session_start(); // Ensure session is started at the very top

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?role=student");
    exit();
}

// Now it's safe to use $_SESSION['user_id']
$user_id = $_SESSION['user_id'];

include 'config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$student_id = $_SESSION['user_id'];

// Fetch sent messages
$stmt = $conn->prepare("SELECT m.id, m.message, m.sent_at, m.status, t.fullname AS teacher_name 
                        FROM messages m 
                        JOIN users t ON m.receiver_id = t.id 
                        WHERE m.sender_id = :student_id 
                        ORDER BY m.sent_at DESC");
$stmt->bindParam(':student_id', $student_id);
$stmt->execute();
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Messages</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script>
        function showNotification() {
            alert("✅ Message Sent Successfully!");
        }
    </script>
</head>
<body class="bg-light">
    <div class="container mt-4">
        <h1 class="text-center">💬 Student Message Center</h1>

        <!-- Back Button -->
        <div class="text-start mb-3">
            <a href="student_dashboard.php" class="btn btn-secondary">⬅️ Back to Dashboard</a>
        </div>

        <!-- Message Form -->
        <form action="send_message.php" method="POST" onsubmit="showNotification()">
            <div class="mb-3">
                <label class="form-label">📌 Select Teacher:</label>
                <select class="form-select" name="teacher_id" required>
                    <?php
                    $stmt = $conn->query("SELECT id, fullname FROM users WHERE role = 'teacher' AND status IN ('pending', 'approved')");
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<option value='" . $row['id'] . "'>" . htmlspecialchars($row['fullname']) . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">📝 Message:</label>
                <textarea class="form-control" name="message" rows="5" required placeholder="Type your message here..."></textarea>
            </div>

            <button type="submit" class="btn btn-success w-100">🚀 Send Message</button>
        </form>

        <!-- Display Sent Messages -->
        <h2 class="mt-5">📩 My Sent Messages</h2>
        <ul class="list-group">
            <?php foreach ($messages as $msg): ?>
                <li class="list-group-item">
                    <strong>To: <?= htmlspecialchars($msg['teacher_name']); ?></strong><br>
                    <?= htmlspecialchars($msg['message']); ?><br>
                    <small>Sent: <?= $msg['sent_at']; ?></small><br>
                    <strong>Status: <?= $msg['status'] === 'unread' ? '❗ Unread' : '✅ Read'; ?></strong>

                    <!-- Get Teacher's Reply -->
                    <?php
                    $stmt_reply = $conn->prepare("SELECT reply FROM teacher_replies WHERE message_id = :message_id");
                    $stmt_reply->bindParam(':message_id', $msg['id']);
                    $stmt_reply->execute();
                    $reply = $stmt_reply->fetch(PDO::FETCH_ASSOC);
                    ?>

                    <br><strong>Teacher's Reply:</strong> <?= !empty($reply['reply']) ? htmlspecialchars($reply['reply']) : "❌ No reply yet."; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>
