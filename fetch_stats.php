<?php
include 'config.php';

$sqlTotalReports = "SELECT COUNT(*) AS totalReports FROM reports";
$sqlPendingCases = "SELECT COUNT(*) AS pendingCases FROM reports WHERE status = 'pending'";

$totalReports = $conn->query($sqlTotalReports)->fetch(PDO::FETCH_ASSOC)['totalReports'];
$pendingCases = $conn->query($sqlPendingCases)->fetch(PDO::FETCH_ASSOC)['pendingCases'];

echo "<div class='row'>";
echo "<div class='col-md-6'><h3>Total Reports</h3><p>" . htmlspecialchars($totalReports) . "</p></div>";
echo "<div class='col-md-6'><h3>Pending Cases</h3><p>" . htmlspecialchars($pendingCases) . "</p></div>";
echo "</div>";
?>
