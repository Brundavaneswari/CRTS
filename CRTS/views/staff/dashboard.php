<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

// Check if staff is logged in
if (!isStaff()) {
    redirect('?page=staff/login');
}

$staffId = $_SESSION['staff_id'];
$staff = getStaffById($staffId);
$stats = getDashboardStats($staffId, 'staff');
$assignedComplaints = getAllComplaints(['staff' => $staffId], 10);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - <?php echo SITE_NAME; ?></title>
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
        
        .page-header p {
            color: var(--text-secondary);
            margin-top: 8px;
            margin-bottom: 0;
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
                    <h2><i class="bi bi-speedometer2"></i> Staff Dashboard</h2>
                    <p>Welcome, <?php echo htmlspecialchars($staff['first_name'] . ' ' . $staff['last_name']); ?></p>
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
                            <div class="stat-number" style="color: #f59e0b;"><?php echo $stats['assigned']; ?></div>
                            <div class="stat-label">Assigned</div>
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
                            <div class="stat-number" style="color: #22c55e;"><?php echo $stats['completed']; ?></div>
                            <div class="stat-label">Completed</div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-12">
                        <div class="custom-card card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4><i class="bi bi-list-ul me-2 text-primary"></i> Assigned Complaints</h4>
                                <a href="?page=staff/assigned-complaints" class="btn btn-sm btn-outline-primary">View All</a>
                            </div>
                            <div class="card-body p-0">
                                <?php if (empty($assignedComplaints)): ?>
                                    <div class="text-center py-5">
                                        <i class="bi bi-inbox" style="font-size: 48px; color: #94a3b8;"></i>
                                        <h5 class="mt-3 text-muted">No Assigned Complaints</h5>
                                        <p class="text-muted">You don't have any complaints assigned yet.</p>
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table mb-0">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Title</th>
                                                    <th>Category</th>
                                                    <th>Priority</th>
                                                    <th>Status</th>
                                                    <th>Date</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($assignedComplaints as $complaint): ?>
                                                <tr>
                                                    <td><strong>#<?php echo $complaint['complaint_id']; ?></strong></td>
                                                    <td><?php echo htmlspecialchars($complaint['title']); ?></td>
                                                    <td><?php echo $complaint['category_name']; ?></td>
                                                    <td>
                                                        <span class="badge" style="background: <?php echo $complaint['priority_color']; ?>20; color: <?php echo $complaint['priority_color']; ?>;">
                                                            <?php echo $complaint['priority_name']; ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge" style="background: <?php echo $complaint['status_color']; ?>20; color: <?php echo $complaint['status_color']; ?>;">
                                                            <?php echo $complaint['status_name']; ?>
                                                        </span>
                                                    </td>
                                                    <td><?php echo formatDate($complaint['created_at']); ?></td>
                                                    <td>
                                                        <a href="?page=staff/complaint-details&id=<?php echo $complaint['complaint_id']; ?>" class="btn btn-sm btn-info">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <a href="?page=staff/update-status&id=<?php echo $complaint['complaint_id']; ?>" class="btn btn-sm btn-primary">
                                                            <i class="bi bi-pencil"></i> Update
                                                        </a>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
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
