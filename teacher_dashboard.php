<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teacher') {
    header("Location: index.php");
    exit();
}

$teacher_id = $_SESSION['user_id'];

// Get teacher info
$stmt_user = $conn->prepare("SELECT fullname, email, profile_pic FROM users WHERE id = :id");
$stmt_user->bindParam(':id', $teacher_id);
$stmt_user->execute();
$teacher = $stmt_user->fetch(PDO::FETCH_ASSOC);

// Handle status update
$successMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['report_id'], $_POST['new_status'])) {
    $report_id = intval($_POST['report_id']);
    $new_status = $_POST['new_status'];
    $stmt = $conn->prepare("UPDATE reports SET status = ? WHERE id = ?");
    $stmt->execute([$new_status, $report_id]);
    $successMsg = "Report status updated successfully!";
    header("Location: teacher_dashboard.php?success=" . urlencode($successMsg));
    exit();
}

// Handle action taken update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_action'])) {
    $report_id = intval($_POST['report_id']);
    $action_taken = trim($_POST['action_taken']);
    $stmt = $conn->prepare("UPDATE reports SET action_taken = ? WHERE id = ?");
    $stmt->execute([$action_taken, $report_id]);
    $successMsg = "Action taken updated successfully!";
    header("Location: teacher_dashboard.php?success=" . urlencode($successMsg));
    exit();
}

$success_message = $_GET['success'] ?? '';

// Get statistics
$stmt_total = $conn->query("SELECT COUNT(*) as total FROM reports");
$total_reports = $stmt_total->fetch(PDO::FETCH_ASSOC)['total'];

$stmt_pending = $conn->query("SELECT COUNT(*) as total FROM reports WHERE status = 'pending'");
$pending_reports = $stmt_pending->fetch(PDO::FETCH_ASSOC)['total'];

$stmt_resolved = $conn->query("SELECT COUNT(*) as total FROM reports WHERE status = 'resolved' OR status = 'Solved'");
$resolved_reports = $stmt_resolved->fetch(PDO::FETCH_ASSOC)['total'];

$stmt_in_progress = $conn->query("SELECT COUNT(*) as total FROM reports WHERE status = 'in_progress'");
$in_progress_reports = $stmt_in_progress->fetch(PDO::FETCH_ASSOC)['total'];

// Get messages
$stmt_messages = $conn->prepare("SELECT m.id, m.message, m.sent_at, m.status, s.fullname AS student_name, s.id AS student_id
                                 FROM messages m 
                                 JOIN users s ON m.sender_id = s.id 
                                 WHERE m.receiver_id = :teacher_id 
                                 ORDER BY m.sent_at DESC");
$stmt_messages->bindParam(':teacher_id', $teacher_id);
$stmt_messages->execute();
$messages = $stmt_messages->fetchAll(PDO::FETCH_ASSOC);

$unread_count = 0;
foreach ($messages as $msg) {
    if ($msg['status'] === 'unread') {
        $unread_count++;
    }
}

// Get reports with filters
$filter = $_GET['filter'] ?? 'all';
$search = $_GET['search'] ?? '';

$sql = "SELECT r.*, u.fullname as student_name, u.email as student_email 
        FROM reports r 
        LEFT JOIN users u ON r.student_id = u.id 
        WHERE 1=1";

if ($filter === 'pending') {
    $sql .= " AND r.status = 'pending'";
} elseif ($filter === 'resolved') {
    $sql .= " AND (r.status = 'resolved' OR r.status = 'Solved')";
} elseif ($filter === 'in_progress') {
    $sql .= " AND r.status = 'in_progress'";
}

if (!empty($search)) {
    $sql .= " AND (r.victim_name LIKE :search OR r.bully_name LIKE :search OR r.incident_type LIKE :search OR r.description LIKE :search)";
}

$sql .= " ORDER BY r.submitted_at DESC LIMIT 50";

$stmt_reports = $conn->prepare($sql);
if (!empty($search)) {
    $searchParam = "%$search%";
    $stmt_reports->bindParam(':search', $searchParam);
}
$stmt_reports->execute();
$reports = $stmt_reports->fetchAll(PDO::FETCH_ASSOC);

// Get recent reports (last 5)
$stmt_recent = $conn->prepare("SELECT r.*, u.fullname as student_name 
                               FROM reports r 
                               LEFT JOIN users u ON r.student_id = u.id 
                               ORDER BY r.submitted_at DESC 
                               LIMIT 5");
$stmt_recent->execute();
$recent_reports = $stmt_recent->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - Anti-Bullying System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #28a745;
            --secondary-color: #6c757d;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
        }

        body {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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

        .nav-link:hover, .nav-link.active {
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

        .report-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid;
            transition: all 0.3s;
        }

        .report-card:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }

        .report-card.pending { border-left-color: var(--warning-color); }
        .report-card.resolved { border-left-color: var(--success-color); }
        .report-card.in_progress { border-left-color: var(--info-color); }

        .badge-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-action {
            margin: 2px;
        }

        .filter-tabs {
            margin-bottom: 20px;
        }

        .filter-tab {
            padding: 10px 20px;
            margin-right: 10px;
            border: none;
            background: #e9ecef;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .filter-tab.active {
            background: var(--primary-color);
            color: white;
        }

        .search-box {
            margin-bottom: 20px;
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

        .message-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            border-left: 4px solid var(--info-color);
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
            <img src="<?php echo !empty($teacher['profile_pic']) ? htmlspecialchars($teacher['profile_pic']) : 'https://via.placeholder.com/80'; ?>" alt="Profile">
            <h5 class="mt-2 mb-0"><?php echo htmlspecialchars($teacher['fullname']); ?></h5>
            <small class="text-muted">Teacher</small>
        </div>
        
        <a href="#dashboard" class="nav-link active" onclick="showSection('dashboard')">
            <i class="fas fa-home"></i> Dashboard
        </a>
        <a href="#reports" class="nav-link" onclick="showSection('reports')">
            <i class="fas fa-file-alt"></i> Reports
        </a>
        <a href="#messages" class="nav-link" onclick="showSection('messages')">
            <i class="fas fa-envelope"></i> Messages
            <?php if ($unread_count > 0): ?>
                <span class="badge-notification"><?php echo $unread_count; ?></span>
            <?php endif; ?>
        </a>
        <a href="logout.php" class="nav-link text-danger" onclick="return confirm('Are you sure you want to logout?');">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Success Message -->
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Dashboard Section -->
        <div id="dashboardSection" class="section-content">
            <div class="welcome-card">
                <h2 class="mb-2">Welcome, <?php echo htmlspecialchars($teacher['fullname']); ?>! 👋</h2>
                <p class="text-muted mb-0">Manage student reports and track bullying cases</p>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stat-card total">
                        <div class="stat-icon text-success">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="stat-value text-success"><?php echo $total_reports; ?></div>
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

            <!-- Recent Reports -->
            <div class="section-card">
                <div class="section-title">
                    <i class="fas fa-list"></i> Recent Reports
                </div>
                <?php if (empty($recent_reports)): ?>
                    <div class="empty-state">
                        <i class="fas fa-file-alt"></i>
                        <p>No reports yet.</p>
                    </div>
                <?php else: ?>
                    <?php foreach (array_slice($recent_reports, 0, 5) as $report): ?>
                        <div class="report-card <?php echo $report['status']; ?>">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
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
                                </div>
                                <div>
                                    <span class="badge badge-status 
                                        <?php 
                                        if ($report['status'] == 'pending') echo 'bg-warning text-dark';
                                        elseif ($report['status'] == 'resolved' || $report['status'] == 'Solved') echo 'bg-success';
                                        else echo 'bg-info';
                                        ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $report['status'])); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Reports Section -->
        <div id="reportsSection" class="section-content" style="display:none;">
            <div class="section-card">
                <div class="section-title">
                    <i class="fas fa-file-alt"></i> Manage Reports
                </div>

                <!-- Filter Tabs -->
                <div class="filter-tabs">
                    <button class="filter-tab <?php echo $filter === 'all' ? 'active' : ''; ?>" onclick="filterReports('all')">All</button>
                    <button class="filter-tab <?php echo $filter === 'pending' ? 'active' : ''; ?>" onclick="filterReports('pending')">Pending</button>
                    <button class="filter-tab <?php echo $filter === 'in_progress' ? 'active' : ''; ?>" onclick="filterReports('in_progress')">In Progress</button>
                    <button class="filter-tab <?php echo $filter === 'resolved' ? 'active' : ''; ?>" onclick="filterReports('resolved')">Resolved</button>
                </div>

                <!-- Search Box -->
                <div class="search-box">
                    <form method="GET" class="d-flex">
                        <input type="hidden" name="filter" value="<?php echo htmlspecialchars($filter); ?>">
                        <input type="text" class="form-control me-2" name="search" placeholder="Search reports..." value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit" class="btn btn-success"><i class="fas fa-search"></i> Search</button>
                        <?php if (!empty($search)): ?>
                            <a href="teacher_dashboard.php?filter=<?php echo htmlspecialchars($filter); ?>" class="btn btn-secondary ms-2">Clear</a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Reports List -->
                <?php if (empty($reports)): ?>
                    <div class="empty-state">
                        <i class="fas fa-file-alt"></i>
                        <p>No reports found.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($reports as $report): ?>
                        <div class="report-card <?php echo $report['status']; ?>">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="flex-grow-1">
                                    <h5 class="mb-2">
                                        <strong>Report #<?php echo $report['id']; ?></strong> - 
                                        <?php echo htmlspecialchars($report['incident_type']); ?>
                                    </h5>
                                    <p class="mb-2"><strong>Victim:</strong> <?php echo htmlspecialchars($report['victim_name']); ?> | 
                                    <strong>Bully:</strong> <?php echo htmlspecialchars($report['bully_name']); ?></p>
                                    <p class="mb-2 text-muted"><?php echo htmlspecialchars(substr($report['description'], 0, 150)); ?>...</p>
                                    <div class="small text-muted">
                                        <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($report['incident_location']); ?> | 
                                        <i class="fas fa-calendar"></i> <?php echo date('M d, Y', strtotime($report['submitted_at'])); ?> |
                                        <i class="fas fa-user"></i> <?php echo htmlspecialchars($report['student_name'] ?? 'Unknown'); ?>
                                    </div>
                                    <?php if (!empty($report['severity_level'])): ?>
                                        <span class="badge bg-danger mt-2">Severity: <?php echo htmlspecialchars($report['severity_level']); ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($report['action_taken'])): ?>
                                        <div class="mt-2 p-2 bg-light rounded">
                                            <strong>Action Taken:</strong> <?php echo htmlspecialchars($report['action_taken']); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <span class="badge badge-status 
                                        <?php 
                                        if ($report['status'] == 'pending') echo 'bg-warning text-dark';
                                        elseif ($report['status'] == 'resolved' || $report['status'] == 'Solved') echo 'bg-success';
                                        else echo 'bg-info';
                                        ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $report['status'])); ?>
                                    </span>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <button class="btn btn-info btn-sm btn-action" onclick="viewReport(<?php echo htmlspecialchars(json_encode($report)); ?>)">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <button class="btn btn-warning btn-sm btn-action" onclick="addAction(<?php echo $report['id']; ?>, '<?php echo htmlspecialchars(addslashes($report['action_taken'] ?? '')); ?>')">
                                    <i class="fas fa-edit"></i> Add Action
                                </button>
                                <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to change the status?');">
                                    <input type="hidden" name="report_id" value="<?php echo $report['id']; ?>">
                                    <input type="hidden" name="new_status" value="<?php echo ($report['status'] == 'pending' || $report['status'] == 'in_progress') ? 'resolved' : 'pending'; ?>">
                                    <button type="submit" class="btn btn-success btn-sm btn-action">
                                        <i class="fas fa-check"></i> <?php echo ($report['status'] == 'pending' || $report['status'] == 'in_progress') ? 'Mark Resolved' : 'Mark Pending'; ?>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Messages Section -->
        <div id="messagesSection" class="section-content" style="display:none;">
            <div class="section-card">
                <div class="section-title">
                    <i class="fas fa-envelope"></i> Student Messages
                </div>
                <?php if (empty($messages)): ?>
                    <div class="empty-state">
                        <i class="fas fa-envelope-open"></i>
                        <p>No messages yet.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($messages as $msg): ?>
                        <div class="message-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">
                                        <i class="fas fa-user"></i> <?php echo htmlspecialchars($msg['student_name']); ?>
                                        <span class="badge badge-status <?php echo $msg['status'] == 'unread' ? 'bg-danger' : 'bg-success'; ?> ms-2">
                                            <?php echo $msg['status'] == 'unread' ? 'Unread' : 'Read'; ?>
                                        </span>
                                    </h6>
                                    <p class="mb-2"><?php echo htmlspecialchars($msg['message']); ?></p>
                                    <small class="text-muted">
                                        <i class="fas fa-clock"></i> <?php echo date('M d, Y H:i', strtotime($msg['sent_at'])); ?>
                                    </small>
                                </div>
                            </div>
                            <div class="mt-3">
                                <form action="send_reply.php" method="POST">
                                    <input type="hidden" name="message_id" value="<?php echo $msg['id']; ?>">
                                    <input type="hidden" name="student_id" value="<?php echo $msg['student_id']; ?>">
                                    <div class="input-group">
                                        <textarea class="form-control" name="reply_message" rows="2" required placeholder="Type your reply here..."></textarea>
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-paper-plane"></i> Send
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- View Report Modal -->
    <div class="modal fade" id="viewReportModal" tabindex="-1" aria-labelledby="viewReportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="viewReportModalLabel">
                        <i class="fas fa-eye"></i> Report Details
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="viewReportContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Add Action Modal -->
    <div class="modal fade" id="addActionModal" tabindex="-1" aria-labelledby="addActionModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="addActionModalLabel">
                        <i class="fas fa-edit"></i> Add/Update Action Taken
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="teacher_dashboard.php">
                        <input type="hidden" name="update_action" value="1">
                        <input type="hidden" name="report_id" id="action_report_id">
                        <div class="mb-3">
                            <label class="form-label">Action Taken *</label>
                            <textarea class="form-control" name="action_taken" id="action_taken" rows="5" required placeholder="Describe the action taken to address this report..."></textarea>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fas fa-save"></i> Save Action
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showSection(section) {
            document.querySelectorAll('.section-content').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));
            
            if (section === 'dashboard') {
                document.getElementById('dashboardSection').style.display = 'block';
            } else if (section === 'reports') {
                document.getElementById('reportsSection').style.display = 'block';
            } else if (section === 'messages') {
                document.getElementById('messagesSection').style.display = 'block';
            }
            
            event.target.classList.add('active');
        }

        function filterReports(filter) {
            window.location.href = 'teacher_dashboard.php?filter=' + filter;
        }

        function viewReport(report) {
            var content = `
                <div class="mb-3">
                    <h6><strong>Report #${report.id}</strong></h6>
                    <p><strong>Incident Type:</strong> ${report.incident_type || 'N/A'}</p>
                    <p><strong>Victim Name:</strong> ${report.victim_name || 'N/A'}</p>
                    <p><strong>Bully Name:</strong> ${report.bully_name || 'N/A'}</p>
                    <p><strong>Location:</strong> ${report.incident_location || 'N/A'}</p>
                    <p><strong>Date:</strong> ${report.incident_date || 'N/A'}</p>
                    <p><strong>Severity:</strong> ${report.severity_level || 'N/A'}</p>
                    <p><strong>Witness:</strong> ${report.witness_name || 'None'}</p>
                    <p><strong>Status:</strong> <span class="badge bg-${report.status === 'pending' ? 'warning' : 'success'}">${report.status || 'Pending'}</span></p>
                    <hr>
                    <p><strong>Description:</strong></p>
                    <p>${report.description || 'No description provided.'}</p>
                    ${report.action_taken ? `<hr><p><strong>Action Taken:</strong></p><p>${report.action_taken}</p>` : ''}
                </div>
            `;
            document.getElementById('viewReportContent').innerHTML = content;
            var viewModal = new bootstrap.Modal(document.getElementById('viewReportModal'));
            viewModal.show();
        }

        function addAction(reportId, currentAction) {
            document.getElementById('action_report_id').value = reportId;
            document.getElementById('action_taken').value = currentAction || '';
            var actionModal = new bootstrap.Modal(document.getElementById('addActionModal'));
            actionModal.show();
        }
    </script>
</body>
</html>
