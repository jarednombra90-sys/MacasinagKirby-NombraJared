<?php
session_start();
include 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'student') {
    header("Location: index.php");
    exit();
}

$student_id = $_SESSION['user_id'];

// Get student info
$stmt_user = $conn->prepare("SELECT fullname, email, profile_pic FROM users WHERE id = :id");
$stmt_user->bindParam(':id', $student_id);
$stmt_user->execute();
$user = $stmt_user->fetch(PDO::FETCH_ASSOC);

// Get statistics
$stmt_total = $conn->prepare("SELECT COUNT(*) as total FROM reports WHERE student_id = :student_id");
$stmt_total->bindParam(':student_id', $student_id);
$stmt_total->execute();
$total_reports = $stmt_total->fetch(PDO::FETCH_ASSOC)['total'];

$stmt_pending = $conn->prepare("SELECT COUNT(*) as total FROM reports WHERE student_id = :student_id AND status = 'pending'");
$stmt_pending->bindParam(':student_id', $student_id);
$stmt_pending->execute();
$pending_reports = $stmt_pending->fetch(PDO::FETCH_ASSOC)['total'];

$stmt_resolved = $conn->prepare("SELECT COUNT(*) as total FROM reports WHERE student_id = :student_id AND status = 'resolved'");
$stmt_resolved->bindParam(':student_id', $student_id);
$stmt_resolved->execute();
$resolved_reports = $stmt_resolved->fetch(PDO::FETCH_ASSOC)['total'];

$stmt_in_progress = $conn->prepare("SELECT COUNT(*) as total FROM reports WHERE student_id = :student_id AND status = 'in_progress'");
$stmt_in_progress->bindParam(':student_id', $student_id);
$stmt_in_progress->execute();
$in_progress_reports = $stmt_in_progress->fetch(PDO::FETCH_ASSOC)['total'];

// Get recent reports (last 5)
$stmt_recent = $conn->prepare("SELECT id, victim_name, incident_type, status, submitted_at, severity_level 
                               FROM reports 
                               WHERE student_id = :student_id 
                               ORDER BY submitted_at DESC 
                               LIMIT 5");
$stmt_recent->bindParam(':student_id', $student_id);
$stmt_recent->execute();
$recent_reports = $stmt_recent->fetchAll(PDO::FETCH_ASSOC);

// Get recent messages (last 3)
$stmt_messages = $conn->prepare("SELECT m.id, m.message, m.sent_at, m.status, t.fullname AS teacher_name 
                                 FROM messages m 
                                 JOIN users t ON m.receiver_id = t.id 
                                 WHERE m.sender_id = :student_id 
                                 ORDER BY m.sent_at DESC 
                                 LIMIT 3");
$stmt_messages->bindParam(':student_id', $student_id);
$stmt_messages->execute();
$recent_messages = $stmt_messages->fetchAll(PDO::FETCH_ASSOC);

// Get unread message count
$stmt_unread = $conn->prepare("SELECT COUNT(*) as count FROM messages WHERE sender_id = :student_id AND status = 'unread'");
$stmt_unread->bindParam(':student_id', $student_id);
$stmt_unread->execute();
$unread_count = $stmt_unread->fetch(PDO::FETCH_ASSOC)['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Anti-Bullying System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #007bff;
            --secondary-color: #6c757d;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .sidebar {
            width: 280px;
            height: 100vh;
            background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
            padding: 20px;
            position: fixed;
            left: 0;
            top: 0;
            color: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            overflow-y: auto;
        }

        .sidebar-header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 2px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }

        .sidebar-header img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 3px solid white;
            object-fit: cover;
            margin-bottom: 10px;
        }

        .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 15px;
            display: flex;
            align-items: center;
            margin: 5px 0;
            border-radius: 8px;
            transition: all 0.3s;
            text-decoration: none;
        }

        .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            transform: translateX(5px);
        }

        .nav-link i {
            margin-right: 10px;
            width: 20px;
        }

        .badge-notification {
            margin-left: auto;
            background: #e74c3c;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
        }

        .main-content {
            margin-left: 280px;
            padding: 30px;
        }

        .welcome-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            border-left: 5px solid;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .stat-card.total { border-left-color: var(--primary-color); }
        .stat-card.pending { border-left-color: var(--warning-color); }
        .stat-card.resolved { border-left-color: var(--success-color); }
        .stat-card.progress { border-left-color: var(--info-color); }

        .stat-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: bold;
            margin: 10px 0;
        }

        .stat-label {
            color: #6c757d;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .section-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .section-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #2c3e50;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 10px;
            color: var(--primary-color);
        }

        .report-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 4px solid;
            transition: all 0.3s;
        }

        .report-item:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }

        .report-item.pending { border-left-color: var(--warning-color); }
        .report-item.resolved { border-left-color: var(--success-color); }
        .report-item.in_progress { border-left-color: var(--info-color); }

        .badge-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-report {
            background: linear-gradient(135deg, #ff6b6b, #ee5a6f);
            border: none;
            padding: 15px 30px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(255,107,107,0.4);
            transition: all 0.3s;
        }

        .btn-report:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255,107,107,0.5);
        }

        .message-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            border-left: 4px solid var(--info-color);
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="<?php echo !empty($user['profile_pic']) ? htmlspecialchars($user['profile_pic']) : 'https://via.placeholder.com/80'; ?>" alt="Profile">
            <h5 class="mt-2 mb-0"><?php echo htmlspecialchars($user['fullname']); ?></h5>
            <small class="text-muted"><?php echo htmlspecialchars($user['email']); ?></small>
        </div>
        
        <a href="student_dashboard.php" class="nav-link">
            <i class="fas fa-home"></i> Dashboard
        </a>
        <a href="student_reports.php" class="nav-link">
            <i class="fas fa-file-alt"></i> My Reports
        </a>
        <a href="student_messages.php" class="nav-link">
            <i class="fas fa-envelope"></i> Messages
            <?php if ($unread_count > 0): ?>
                <span class="badge-notification"><?php echo $unread_count; ?></span>
            <?php endif; ?>
        </a>
        <a href="student_profile.php" class="nav-link">
            <i class="fas fa-user"></i> Profile
        </a>
        <a href="student_settings.php" class="nav-link">
            <i class="fas fa-cog"></i> Settings
        </a>
        <a href="logout.php" class="nav-link text-danger" onclick="return confirm('Are you sure you want to logout?');">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Welcome Card -->
        <div class="welcome-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-2">Welcome back, <?php echo htmlspecialchars($user['fullname']); ?>! 👋</h2>
                    <p class="text-muted mb-0">Here's an overview of your reports and activities</p>
                </div>
                <button class="btn btn-report text-white" data-bs-toggle="modal" data-bs-target="#reportModal">
                    <i class="fas fa-shield-alt"></i> Submit New Report
                </button>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row">
            <div class="col-md-3">
                <div class="stat-card total">
                    <div class="stat-icon text-primary">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-value text-primary"><?php echo $total_reports; ?></div>
                    <div class="stat-label">Total Reports</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card pending">
                    <div class="stat-icon text-warning">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-value text-warning"><?php echo $pending_reports; ?></div>
                    <div class="stat-label">Pending</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card progress">
                    <div class="stat-icon text-info">
                        <i class="fas fa-spinner"></i>
                    </div>
                    <div class="stat-value text-info"><?php echo $in_progress_reports; ?></div>
                    <div class="stat-label">In Progress</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card resolved">
                    <div class="stat-icon text-success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-value text-success"><?php echo $resolved_reports; ?></div>
                    <div class="stat-label">Resolved</div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Recent Reports -->
            <div class="col-md-8">
                <div class="section-card">
                    <div class="section-title">
                        <i class="fas fa-list"></i> Recent Reports
                    </div>
                    <?php if (empty($recent_reports)): ?>
                        <div class="empty-state">
                            <i class="fas fa-file-alt"></i>
                            <p>No reports submitted yet. Click "Submit New Report" to get started!</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($recent_reports as $report): ?>
                            <div class="report-item <?php echo $report['status']; ?>">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">
                                            <strong>Report #<?php echo $report['id']; ?></strong> - 
                                            <?php echo htmlspecialchars($report['incident_type']); ?>
                                        </h6>
                                        <p class="mb-1 text-muted">
                                            <small>
                                                <i class="fas fa-user"></i> Victim: <?php echo htmlspecialchars($report['victim_name']); ?> | 
                                                <i class="fas fa-calendar"></i> <?php echo date('M d, Y', strtotime($report['submitted_at'])); ?>
                                            </small>
                                        </p>
                                        <?php if (!empty($report['severity_level'])): ?>
                                            <small class="text-muted">
                                                <i class="fas fa-exclamation-triangle"></i> Severity: <?php echo htmlspecialchars($report['severity_level']); ?>
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <span class="badge badge-status 
                                            <?php 
                                            if ($report['status'] == 'pending') echo 'bg-warning text-dark';
                                            elseif ($report['status'] == 'resolved') echo 'bg-success';
                                            else echo 'bg-info';
                                            ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $report['status'])); ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <a href="student_report.php?id=<?php echo $report['id']; ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> View Details
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <div class="text-center mt-3">
                            <a href="student_reports.php" class="btn btn-outline-primary">View All Reports <i class="fas fa-arrow-right"></i></a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Messages -->
            <div class="col-md-4">
                <div class="section-card">
                    <div class="section-title">
                        <i class="fas fa-envelope"></i> Recent Messages
                    </div>
                    <?php if (empty($recent_messages)): ?>
                        <div class="empty-state">
                            <i class="fas fa-envelope-open"></i>
                            <p>No messages yet</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($recent_messages as $msg): ?>
                            <div class="message-item">
                                <h6 class="mb-1">
                                    <i class="fas fa-user-tie"></i> <?php echo htmlspecialchars($msg['teacher_name']); ?>
                                </h6>
                                <p class="mb-1 small"><?php echo htmlspecialchars(substr($msg['message'], 0, 50)); ?>...</p>
                                <small class="text-muted">
                                    <i class="fas fa-clock"></i> <?php echo date('M d, Y', strtotime($msg['sent_at'])); ?>
                                </small>
                                <br>
                                <span class="badge badge-status <?php echo $msg['status'] == 'unread' ? 'bg-danger' : 'bg-success'; ?>">
                                    <?php echo $msg['status'] == 'unread' ? 'Unread' : 'Read'; ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                        <div class="text-center mt-3">
                            <a href="student_messages.php" class="btn btn-outline-info btn-sm">View All Messages <i class="fas fa-arrow-right"></i></a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Submission Modal -->
    <div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="reportModalLabel">
                        <i class="fas fa-shield-alt"></i> Submit Bullying Report
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="submit_report.php" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="victim_name" class="form-label"><i class="fas fa-user"></i> Victim Name *</label>
                                <input type="text" class="form-control" id="victim_name" name="victim_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="bully_name" class="form-label"><i class="fas fa-user-slash"></i> Bully Name *</label>
                                <input type="text" class="form-control" id="bully_name" name="bully_name" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="incident_type" class="form-label"><i class="fas fa-exclamation-triangle"></i> Incident Type *</label>
                                <select class="form-select" id="incident_type" name="incident_type" required>
                                    <option value="">Select type...</option>
                                    <option value="Physical">Physical Bullying</option>
                                    <option value="Verbal">Verbal Bullying</option>
                                    <option value="Cyber">Cyber Bullying</option>
                                    <option value="Social">Social Bullying</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="incident_date" class="form-label"><i class="fas fa-calendar"></i> Incident Date *</label>
                                <input type="date" class="form-control" id="incident_date" name="incident_date" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="incident_location" class="form-label"><i class="fas fa-map-marker-alt"></i> Location *</label>
                                <input type="text" class="form-control" id="incident_location" name="incident_location" placeholder="e.g., Classroom 101, Playground" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="severity_level" class="form-label"><i class="fas fa-chart-line"></i> Severity Level *</label>
                                <select class="form-select" id="severity_level" name="severity_level" required>
                                    <option value="">Select level...</option>
                                    <option value="Low">Low</option>
                                    <option value="Medium">Medium</option>
                                    <option value="High">High</option>
                                    <option value="Critical">Critical</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="witness_name" class="form-label"><i class="fas fa-eye"></i> Witness Name (Optional)</label>
                            <input type="text" class="form-control" id="witness_name" name="witness_name" placeholder="If any">
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label"><i class="fas fa-align-left"></i> Description *</label>
                            <textarea class="form-control" id="description" name="description" rows="5" placeholder="Provide detailed information about the incident..." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="proof" class="form-label"><i class="fas fa-paperclip"></i> Evidence/Proof (Optional)</label>
                            <input type="file" class="form-control" id="proof" name="proof[]" multiple accept="image/*,.pdf,.doc,.docx">
                            <small class="text-muted">You can upload multiple files (images, PDFs, documents)</small>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane"></i> Submit Report
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set today's date as max for incident date
        document.getElementById('incident_date').max = new Date().toISOString().split('T')[0];
    </script>
</body>
</html>
