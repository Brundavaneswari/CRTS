<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

// Check if admin is logged in
if (!isAdmin()) {
    redirect('?page=admin/login');
}

$adminId = $_SESSION['admin_id'];
$admin = getAdminById($adminId);
$stats = getDashboardStats();
$recentComplaints = getAllComplaints([], 10);
$monthlyData = getMonthlyComplaints();
$categoryData = getComplaintsByCategory();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css?v=20260408_2">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --page-bg: #f8fafc;
            --card-bg: #ffffff;
            --text-primary: #1e293b;
            --text-secondary: #6b7280;
            --border-color: #e2e8f0;
            --sidebar-width: 280px;
        }
        
        [data-theme="dark"] {
            --page-bg: #0f172a;
            --card-bg: #1e293b;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --border-color: #334155;
        }
        
        body {
            background-color: var(--page-bg);
            color: var(--text-primary);
            transition: background-color 0.3s, color 0.3s;
        }
        
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            background: var(--page-bg);
            transition: background-color 0.3s, margin-left 0.3s;
        }
        
        .page-header {
            margin-bottom: 32px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--border-color);
        }
        
        .page-header h2 {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .page-header h2 i {
            color: #3b82f6;
        }
        
        .custom-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            background: var(--card-bg);
            transition: all 0.3s ease;
        }
        
        .custom-card:hover {
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.1);
        }
        
        .custom-card .card-header {
            background: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
            padding: 20px 24px;
            border-radius: 16px 16px 0 0 !important;
            transition: background-color 0.3s, border-color 0.3s;
        }
        
        .custom-card .card-header h4 {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0;
        }
        
        .custom-card .card-body {
            padding: 24px;
            background: var(--card-bg);
            transition: background-color 0.3s;
        }
        
        .stat-card {
            border: none;
            border-radius: 16px;
            padding: 24px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            height: 100%;
            background: var(--card-bg);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.1);
        }
        
        .stat-card .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 16px;
        }
        
        .stat-card .stat-number {
            font-size: 32px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 4px;
            color: var(--text-primary);
        }
        
        .stat-card .stat-label {
            font-size: 14px;
            color: var(--text-secondary);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead th {
            background: var(--border-color);
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 16px;
            border: none;
        }
        
        .table tbody td {
            padding: 16px;
            vertical-align: middle;
            color: var(--text-primary);
            border-bottom: 1px solid var(--border-color);
        }
        
        .table tbody tr:hover {
            background: var(--page-bg);
        }
        
        @media (max-width: 1024px) {
            .main-wrapper {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <!-- Main Content -->
    <div class="main-wrapper">
        <div class="container-fluid">
            <!-- Header -->
            <?php include __DIR__ . '/../includes/header.php'; ?>
            
            <div style="padding: 0 2rem 2rem;">
                <div class="page-header">
                    <h2><i class="bi bi-speedometer2"></i> Admin Dashboard</h2>
                </div>
                
                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="stat-card" style="background: rgba(59, 130, 246, 0.1);">
                            <div class="stat-icon bg-white">
                                <i class="bi bi-file-earmark-text" style="color: #3b82f6;"></i>
                            </div>
                            <div class="stat-number" style="color: #3b82f6;"><?php echo $stats['total']; ?></div>
                            <div class="stat-label">Total Complaints</div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <div class="stat-card" style="background: rgba(245, 158, 11, 0.1);">
                            <div class="stat-icon bg-white">
                                <i class="bi bi-clock" style="color: #f59e0b;"></i>
                            </div>
                            <div class="stat-number" style="color: #f59e0b;"><?php echo $stats['pending']; ?></div>
                            <div class="stat-label">Pending</div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <div class="stat-card" style="background: rgba(59, 130, 246, 0.1);">
                            <div class="stat-icon bg-white">
                                <i class="bi bi-gear" style="color: #3b82f6;"></i>
                            </div>
                            <div class="stat-number" style="color: #3b82f6;"><?php echo $stats['in_progress']; ?></div>
                            <div class="stat-label">In Progress</div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <div class="stat-card" style="background: rgba(34, 197, 94, 0.1);">
                            <div class="stat-icon bg-white">
                                <i class="bi bi-check-circle" style="color: #22c55e;"></i>
                            </div>
                            <div class="stat-number" style="color: #22c55e;"><?php echo $stats['resolved']; ?></div>
                            <div class="stat-label">Resolved</div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <!-- Recent Complaints -->
                    <div class="col-lg-8 mb-4">
                        <div class="custom-card card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4><i class="bi bi-clock-history me-2 text-primary"></i> Recent Complaints</h4>
                                <a href="?page=admin/all-complaints" class="btn btn-sm btn-outline-primary">View All</a>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table mb-0">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>User</th>
                                                <th>Title</th>
                                                <th>Status</th>
                                                <th>Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recentComplaints as $complaint): ?>
                                            <tr>
                                                <td><strong>#<?php echo $complaint['complaint_id']; ?></strong></td>
                                                <td><?php echo $complaint['user_first_name'] . ' ' . $complaint['user_last_name']; ?></td>
                                                <td><?php echo htmlspecialchars($complaint['title']); ?></td>
                                                <td>
                                                    <span class="badge" style="background: <?php echo $complaint['status_color']; ?>20; color: <?php echo $complaint['status_color']; ?>;">
                                                        <?php echo $complaint['status_name']; ?>
                                                    </span>
                                                </td>
                                                <td><?php echo formatDate($complaint['created_at']); ?></td>
                                                <td>
                                                    <a href="?page=admin/all-complaints&view=<?php echo $complaint['complaint_id']; ?>" 
                                                       class="btn btn-sm btn-info">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Stats -->
                    <div class="col-lg-4">
                        <div class="custom-card card mb-4">
                            <div class="card-header">
                                <h4><i class="bi bi-pie-chart me-2 text-primary"></i> By Status</h4>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>Pending</span>
                                        <span><?php echo $stats['pending']; ?></span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar" style="width: <?php echo $stats['total'] ? ($stats['pending'] / $stats['total'] * 100) : 0; ?>%; background: #ffc107;"></div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>In Progress</span>
                                        <span><?php echo $stats['in_progress']; ?></span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar" style="width: <?php echo $stats['total'] ? ($stats['in_progress'] / $stats['total'] * 100) : 0; ?>%; background: #007bff;"></div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>Resolved</span>
                                        <span><?php echo $stats['resolved']; ?></span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar" style="width: <?php echo $stats['total'] ? ($stats['resolved'] / $stats['total'] * 100) : 0; ?>%; background: #28a745;"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>Rejected</span>
                                        <span><?php echo $stats['rejected']; ?></span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar" style="width: <?php echo $stats['total'] ? ($stats['rejected'] / $stats['total'] * 100) : 0; ?>%; background: #dc3545;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Quick Actions -->
                        <div class="custom-card card">
                            <div class="card-header">
                                <h4><i class="bi bi-lightning me-2 text-primary"></i> Quick Actions</h4>
                            </div>
                            <div class="card-body">
                                <a href="?page=admin/all-complaints" class="btn btn-outline-primary w-100 mb-2">
                                    <i class="bi bi-list-ul me-2"></i> View All Complaints
                                </a>
                                <a href="?page=admin/manage-users" class="btn btn-outline-primary w-100 mb-2">
                                    <i class="bi bi-people me-2"></i> Manage Users
                                </a>
                                <a href="?page=admin/manage-staff" class="btn btn-outline-primary w-100 mb-2">
                                    <i class="bi bi-person-badge me-2"></i> Manage Staff
                                </a>
                                <a href="?page=admin/reports" class="btn btn-outline-primary w-100">
                                    <i class="bi bi-bar-chart me-2"></i> View Reports
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/main.js"></script>
</body>
</html>
