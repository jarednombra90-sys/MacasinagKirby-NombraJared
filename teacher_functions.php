<?php
include 'config.php';

// 1️⃣ Function to Fetch Pending Reports
function getPendingReports($conn) {
    $stmt = $conn->prepare("SELECT id, incident_type, description, location, created_at FROM reports WHERE status='pending' ORDER BY created_at DESC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// 2️⃣ Function to Submit Feedback
function submitFeedback($conn, $report_id, $teacher_id, $feedback) {
    $stmt = $conn->prepare("INSERT INTO feedback (report_id, teacher_id, feedback_text, created_at) VALUES (:report_id, :teacher_id, :feedback, NOW())");
    $stmt->bindParam(':report_id', $report_id);
    $stmt->bindParam(':teacher_id', $teacher_id);
    $stmt->bindParam(':feedback', $feedback);
    return $stmt->execute();
}

// 3️⃣ Function to Mark Reports as Resolved
function markReportResolved($conn, $report_id) {
    $stmt = $conn->prepare("UPDATE reports SET status='resolved' WHERE id=:report_id");
    $stmt->bindParam(':report_id', $report_id);
    return $stmt->execute();
}

// 4️⃣ Function to Communicate with Students
function sendMessageToStudent($conn, $teacher_id, $student_id, $message) {
    $stmt = $conn->prepare("INSERT INTO messages (sender_id, recipient_id, message, timestamp) VALUES (:teacher_id, :student_id, :message, NOW())");
    $stmt->bindParam(':teacher_id', $teacher_id);
    $stmt->bindParam(':student_id', $student_id);
    $stmt->bindParam(':message', $message);
    return $stmt->execute();
}

// 5️⃣ Function to Monitor Trends
function getReportStats($conn) {
    $stmt = $conn->prepare("SELECT incident_type, COUNT(*) as count FROM reports GROUP BY incident_type ORDER BY count DESC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// 6️⃣ Function to Get Incident Statistics for Analytics
function getIncidentStatistics($conn) {
    $stats = [0, 0, 0, 0]; // Default values

    try {
        $sql = "SELECT incident_type, COUNT(*) as count FROM reports GROUP BY incident_type";
        $stmt = $conn->query($sql);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($results as $row) {
            switch ($row['incident_type']) {
                case 'Verbal Abuse': $stats[0] = $row['count']; break;
                case 'Cyberbullying': $stats[1] = $row['count']; break;
                case 'Physical Assault': $stats[2] = $row['count']; break;
                case 'Social Exclusion': $stats[3] = $row['count']; break;
            }
        }
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
    }

    return $stats;
}

// 7️⃣ Function to Submit a Bullying Report
function submitReport($conn, $incident_type, $incident_date, $description, $location, $proof, $user_id) {
    try {
        $stmt = $conn->prepare("INSERT INTO reports (user_id, incident_type, incident_date, description, location, proof, status, created_at) 
                                VALUES (:user_id, :incident_type, :incident_date, :description, :location, :proof, 'pending', NOW())");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':incident_type', $incident_type);
        $stmt->bindParam(':incident_date', $incident_date);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':location', $location);
        $stmt->bindParam(':proof', $proof);
        
        return $stmt->execute() ? "✅ Report Submitted Successfully!" : "❌ Error Submitting Report.";
    } catch (PDOException $e) {
        return "⚠ Database Error: " . $e->getMessage();
    }
}
?>
