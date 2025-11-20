<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$admin_id = $_SESSION['user_id'];

// Get admin info
$stmt_user = $conn->prepare("SELECT fullname, email, profile_pic FROM users WHERE id = :id");
$stmt_user->bindParam(':id', $admin_id);
$stmt_user->execute();
$admin = $stmt_user->fetch(PDO::FETCH_ASSOC);

// Get statistics
$stmt_total = $conn->query("SELECT COUNT(*) as total FROM reports");
$total_reports = $stmt_total->fetch(PDO::FETCH_ASSOC)['total'];

$stmt_pending = $conn->query("SELECT COUNT(*) as total FROM reports WHERE status = 'pending'");
$pending_reports = $stmt_pending->fetch(PDO::FETCH_ASSOC)['total'];

$stmt_resolved = $conn->query("SELECT COUNT(*) as total FROM reports WHERE status = 'resolved'");
$resolved_reports = $stmt_resolved->fetch(PDO::FETCH_ASSOC)['total'];

$stmt_in_progress = $conn->query("SELECT COUNT(*) as total FROM reports WHERE status = 'in_progress'");
$in_progress_reports = $stmt_in_progress->fetch(PDO::FETCH_ASSOC)['total'];

$stmt_archived = $conn->query("SELECT COUNT(*) as total FROM reports WHERE status = 'archived'");
$archived_reports = $stmt_archived->fetch(PDO::FETCH_ASSOC)['total'];

// Get pending users
$stmt_pending_teachers = $conn->prepare("SELECT id, fullname, email, created_at FROM users WHERE role = 'teacher' AND status = 'pending'");
$stmt_pending_teachers->execute();
$pending_teachers = $stmt_pending_teachers->fetchAll(PDO::FETCH_ASSOC);

$stmt_pending_admins = $conn->prepare("SELECT id, fullname, email, created_at FROM users WHERE role = 'admin' AND status = 'pending'");
$stmt_pending_admins->execute();
$pending_admins = $stmt_pending_admins->fetchAll(PDO::FETCH_ASSOC);

// Get all users count
$stmt_total_users = $conn->query("SELECT COUNT(*) as total FROM users");
$total_users = $stmt_total_users->fetch(PDO::FETCH_ASSOC)['total'];

$stmt_students = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'student'");
$total_students = $stmt_students->fetch(PDO::FETCH_ASSOC)['total'];

$stmt_teachers = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'teacher' AND status = 'approved'");
$total_teachers = $stmt_teachers->fetch(PDO::FETCH_ASSOC)['total'];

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
    $sql .= " AND r.status = 'resolved'";
} elseif ($filter === 'in_progress') {
    $sql .= " AND r.status = 'in_progress'";
} elseif ($filter === 'archived') {
    $sql .= " AND r.status = 'archived'";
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

$success_message = $_GET['success'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Anti-Bullying System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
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
        .stat-card.archived { border-left-color: #6c757d; }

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
        .report-card.archived { border-left-color: #6c757d; }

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
            <img src="<?php echo !empty($admin['profile_pic']) ? htmlspecialchars($admin['profile_pic']) : 'https://via.placeholder.com/80'; ?>" alt="Profile">
            <h5 class="mt-2 mb-0"><?php echo htmlspecialchars($admin['fullname']); ?></h5>
            <small class="text-muted">Administrator</small>
        </div>
        
        <a href="#dashboard" class="nav-link active" onclick="showSection('dashboard')">
            <i class="fas fa-home"></i> Dashboard
        </a>
        <a href="#reports" class="nav-link" onclick="showSection('reports')">
            <i class="fas fa-file-alt"></i> Reports
        </a>
        <a href="#users" class="nav-link" onclick="showSection('users')">
            <i class="fas fa-users"></i> User Management
        </a>
        <a href="#approvals" class="nav-link" onclick="showSection('approvals')">
            <i class="fas fa-user-check"></i> Approvals
            <?php if (count($pending_teachers) + count($pending_admins) > 0): ?>
                <span class="badge-notification"><?php echo count($pending_teachers) + count($pending_admins); ?></span>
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
                <h2 class="mb-2">Welcome, <?php echo htmlspecialchars($admin['fullname']); ?>! 👋</h2>
                <p class="text-muted mb-0">Admin Dashboard Overview</p>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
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
                <div class="col-md-3">
                    <div class="stat-card archived">
                        <div class="stat-icon text-secondary">
                            <i class="fas fa-archive"></i>
                        </div>
                        <div class="stat-value text-secondary"><?php echo $archived_reports; ?></div>
                        <div class="stat-label">Archived</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card total">
                        <div class="stat-icon text-primary">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-value text-primary"><?php echo $total_users; ?></div>
                        <div class="stat-label">Total Users</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card total">
                        <div class="stat-icon text-info">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="stat-value text-info"><?php echo $total_students; ?></div>
                        <div class="stat-label">Students</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card total">
                        <div class="stat-icon text-success">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div class="stat-value text-success"><?php echo $total_teachers; ?></div>
                        <div class="stat-label">Teachers</div>
                    </div>
                </div>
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
                    <button class="filter-tab <?php echo $filter === 'archived' ? 'active' : ''; ?>" onclick="filterReports('archived')">Archived</button>
                </div>

                <!-- Search Box -->
                <div class="search-box">
                    <form method="GET" class="d-flex">
                        <input type="hidden" name="filter" value="<?php echo htmlspecialchars($filter); ?>">
                        <input type="text" class="form-control me-2" name="search" placeholder="Search reports..." value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
                        <?php if (!empty($search)): ?>
                            <a href="admin_dashboard.php?filter=<?php echo htmlspecialchars($filter); ?>" class="btn btn-secondary ms-2">Clear</a>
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
                                </div>
                                <div>
                                    <span class="badge badge-status 
                                        <?php 
                                        if ($report['status'] == 'pending') echo 'bg-warning text-dark';
                                        elseif ($report['status'] == 'resolved') echo 'bg-success';
                                        elseif ($report['status'] == 'archived') echo 'bg-secondary';
                                        else echo 'bg-info';
                                        ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $report['status'])); ?>
                                    </span>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <button class="btn btn-info btn-sm btn-action" onclick="viewReport(<?php echo $report['id']; ?>)">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <button class="btn btn-warning btn-sm btn-action" onclick="editReport(<?php echo htmlspecialchars(json_encode($report)); ?>)">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form method="POST" action="admin_actions.php" class="d-inline" onsubmit="return confirm('Are you sure you want to archive this report?');">
                                    <input type="hidden" name="archive_report_id" value="<?php echo $report['id']; ?>">
                                    <button type="submit" class="btn btn-secondary btn-sm btn-action">
                                        <i class="fas fa-archive"></i> Archive
                                    </button>
                                </form>
                                <form method="POST" action="admin_actions.php" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this report? This action cannot be undone!');">
                                    <input type="hidden" name="delete_report_id" value="<?php echo $report['id']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm btn-action">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Approvals Section -->
        <div id="approvalsSection" class="section-content" style="display:none;">
            <div class="section-card">
                <div class="section-title">
                    <i class="fas fa-user-check"></i> Pending Account Approvals
                </div>

                <h4 class="mt-4">Pending Teachers (<?php echo count($pending_teachers); ?>)</h4>
                <?php if (empty($pending_teachers)): ?>
                    <div class="alert alert-info">No pending teacher approvals.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Registered</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pending_teachers as $teacher): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($teacher['fullname']); ?></td>
                                        <td><?php echo htmlspecialchars($teacher['email']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($teacher['created_at'])); ?></td>
                                        <td>
                                            <form action="approve_teacher.php" method="POST" class="d-inline">
                                                <input type="hidden" name="teacher_id" value="<?php echo $teacher['id']; ?>">
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="fas fa-check"></i> Approve
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <h4 class="mt-4">Pending Admins (<?php echo count($pending_admins); ?>)</h4>
                <?php if (empty($pending_admins)): ?>
                    <div class="alert alert-info">No pending admin approvals.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Registered</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pending_admins as $admin_user): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($admin_user['fullname']); ?></td>
                                        <td><?php echo htmlspecialchars($admin_user['email']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($admin_user['created_at'])); ?></td>
                                        <td>
                                            <form action="approve_teacher.php" method="POST" class="d-inline">
                                                <input type="hidden" name="teacher_id" value="<?php echo $admin_user['id']; ?>">
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="fas fa-check"></i> Approve
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Users Section -->
        <div id="usersSection" class="section-content" style="display:none;">
            <div class="section-card">
                <div class="section-title">
                    <i class="fas fa-users"></i> User Management
                </div>
                <p class="text-muted">User management features coming soon...</p>
            </div>
        </div>
    </div>

    <!-- Edit Report Modal -->
    <div class="modal fade" id="editReportModal" tabindex="-1" aria-labelledby="editReportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="editReportModalLabel">
                        <i class="fas fa-edit"></i> Edit Report
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="admin_actions.php" id="editReportForm">
                        <input type="hidden" name="update_report_id" id="edit_report_id">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Victim Name *</label>
                                <input type="text" class="form-control" name="victim_name" id="edit_victim_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Bully Name *</label>
                                <input type="text" class="form-control" name="bully_name" id="edit_bully_name" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Incident Type *</label>
                                <select class="form-select" name="incident_type" id="edit_incident_type" required>
                                    <option value="Physical">Physical Bullying</option>
                                    <option value="Verbal">Verbal Bullying</option>
                                    <option value="Cyber">Cyber Bullying</option>
                                    <option value="Social">Social Bullying</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Incident Date *</label>
                                <input type="date" class="form-control" name="incident_date" id="edit_incident_date" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Location *</label>
                                <input type="text" class="form-control" name="incident_location" id="edit_incident_location" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Severity Level *</label>
                                <select class="form-select" name="severity_level" id="edit_severity_level" required>
                                    <option value="Low">Low</option>
                                    <option value="Medium">Medium</option>
                                    <option value="High">High</option>
                                    <option value="Critical">Critical</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Witness Name</label>
                            <input type="text" class="form-control" name="witness_name" id="edit_witness_name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description *</label>
                            <textarea class="form-control" name="description" id="edit_description" rows="5" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status *</label>
                            <select class="form-select" name="status" id="edit_status" required>
                                <option value="pending">Pending</option>
                                <option value="in_progress">In Progress</option>
                                <option value="resolved">Resolved</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Action Taken</label>
                            <textarea class="form-control" name="action_taken" id="edit_action_taken" rows="3"></textarea>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fas fa-save"></i> Update Report
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- View Report Modal -->
    <div class="modal fade" id="viewReportModal" tabindex="-1" aria-labelledby="viewReportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showSection(section) {
            document.querySelectorAll('.section-content').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));
            
            if (section === 'dashboard') {
                document.getElementById('dashboardSection').style.display = 'block';
            } else if (section === 'reports') {
                document.getElementById('reportsSection').style.display = 'block';
            } else if (section === 'approvals') {
                document.getElementById('approvalsSection').style.display = 'block';
            } else if (section === 'users') {
                document.getElementById('usersSection').style.display = 'block';
            }
            
            event.target.classList.add('active');
        }

        function filterReports(filter) {
            window.location.href = 'admin_dashboard.php?filter=' + filter;
        }

        function editReport(report) {
            document.getElementById('edit_report_id').value = report.id;
            document.getElementById('edit_victim_name').value = report.victim_name || '';
            document.getElementById('edit_bully_name').value = report.bully_name || '';
            document.getElementById('edit_incident_type').value = report.incident_type || '';
            document.getElementById('edit_incident_date').value = report.incident_date || '';
            document.getElementById('edit_incident_location').value = report.incident_location || '';
            document.getElementById('edit_severity_level').value = report.severity_level || '';
            document.getElementById('edit_witness_name').value = report.witness_name || '';
            document.getElementById('edit_description').value = report.description || '';
            document.getElementById('edit_status').value = report.status || 'pending';
            document.getElementById('edit_action_taken').value = report.action_taken || '';
            
            var editModal = new bootstrap.Modal(document.getElementById('editReportModal'));
            editModal.show();
        }

        function viewReport(reportId) {
            // Load report details via AJAX or show in modal
            document.getElementById('viewReportContent').innerHTML = '<p>Loading report details...</p>';
            var viewModal = new bootstrap.Modal(document.getElementById('viewReportModal'));
            viewModal.show();
            
            // You can implement AJAX call here to fetch full report details
            // For now, just show a message
            setTimeout(() => {
                document.getElementById('viewReportContent').innerHTML = '<p>Report #' + reportId + ' details will be shown here.</p>';
            }, 500);
        }
    </script>
</body>
</html>
