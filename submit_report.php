<?php
session_start();
include 'config.php';

try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $victim_name = trim($_POST['victim_name'] ?? '');
        $bully_name = trim($_POST['bully_name'] ?? '');
        $incident_type = trim($_POST['incident_type'] ?? '');
        $incident_date = trim($_POST['incident_date'] ?? '');
        $incident_location = trim($_POST['incident_location'] ?? '');
        $severity_level = trim($_POST['severity_level'] ?? '');
        $witness_name = trim($_POST['witness_name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $student_id = $_SESSION['user_id'];

        // ✅ Validation: Make sure all fields are filled
        if (empty($victim_name) || empty($bully_name) || empty($incident_type) || empty($incident_date) || empty($incident_location) || empty($severity_level) || empty($description)) {
            throw new Exception('❌ All fields must be filled!');
        }

        // ✅ Handle Multiple File Uploads (Optional)
        $proof_paths = [];
        if (!empty($_FILES['proof']['name'][0])) {
            if (!file_exists("uploads")) {
                mkdir("uploads", 0777, true);
            }
            foreach ($_FILES["proof"]["name"] as $key => $filename) {
                $proof_path = "uploads/" . basename($filename);
                if (move_uploaded_file($_FILES["proof"]["tmp_name"][$key], $proof_path)) {
                    $proof_paths[] = $proof_path;
                }
            }
        }
        $proof_paths_json = json_encode($proof_paths);

        // ✅ **THIS IS WHERE YOU INSERT YOUR QUERY**
        $stmt = $conn->prepare("INSERT INTO reports (victim_name, bully_name, incident_type, incident_date, incident_location, severity_level, witness_name, description, proof, student_id, submitted_at) 
                                VALUES (:victim_name, :bully_name, :incident_type, :incident_date, :incident_location, :severity_level, :witness_name, :description, :proof_paths_json, :student_id, NOW())");
        
        // Bind parameters
        $stmt->bindParam(':victim_name', $victim_name);
        $stmt->bindParam(':bully_name', $bully_name);
        $stmt->bindParam(':incident_type', $incident_type);
        $stmt->bindParam(':incident_date', $incident_date);
        $stmt->bindParam(':incident_location', $incident_location);
        $stmt->bindParam(':severity_level', $severity_level);
        $stmt->bindParam(':witness_name', $witness_name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':proof_paths_json', $proof_paths_json);
        $stmt->bindParam(':student_id', $student_id);

        // ✅ Execute the query & show success message
        if ($stmt->execute()) {
            echo "<script>
                    alert('✅ Report Submitted Successfully!');
                    window.location.href='student_dashboard.php';
                  </script>";
        } else {
            throw new Exception('❌ Error submitting report! Please try again.');
        }
    }
} catch (Exception $e) {
    echo "<script>
            alert('{$e->getMessage()}');
            window.history.back();
          </script>";
}
?>
