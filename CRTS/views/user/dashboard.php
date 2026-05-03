<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

// Check if user is logged in
if (!isUser()) {
    redirect('?page=user/login');
}

$userId = $_SESSION['user_id'];
$user = getUserById($userId);
$stats = getDashboardStats($userId, 'user');
$recentComplaints = getUserComplaints($userId, 5);
$notifications = getNotifications($userId, 'user', 5);
$unreadCount = getUnreadNotificationsCount($userId, 'user');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css?v=20260408_2">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --dashboard-bg: #f8fafc;
            --card-bg: #ffffff;
            --text-primary: #1e293b;
            --text-secondary: #6b7280;
            --text-muted: #9ca3af;
            --border-color: #f1f5f9;
            --table-hover: #f8fafc;
            --stat-card-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            --stat-card-hover: 0 12px 20px rgba(0, 0, 0, 0.1);
            --sidebar-width: 280px;
        }
        
        [data-theme="dark"] {
            --dashboard-bg: #0f172a;
            --card-bg: #1e293b;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --border-color: #334155;
            --table-hover: #1e293b;
            --stat-card-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
            --stat-card-hover: 0 12px 20px rgba(0, 0, 0, 0.4);
        }
        
        body {
            background-color: var(--dashboard-bg);
            color: var(--text-primary);
            transition: background-color 0.3s, color 0.3s;
        }
        
        /* Main content wrapper - adjusted for fixed sidebar */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            background: var(--dashboard-bg);
            transition: background-color 0.3s, margin-left 0.3s;
        }
        
        /* Custom Stats Card Styles */
        .stat-card {
            border: none;
            border-radius: 16px;
            padding: 24px;
            transition: all 0.3s ease;
            box-shadow: var(--stat-card-shadow);
            height: 100%;
            background: var(--card-bg);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--stat-card-hover);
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
        
        /* Card Styles */
        .custom-card {
            border: none;
            border-radius: 16px;
            box-shadow: var(--stat-card-shadow);
            transition: all 0.3s ease;
            background: var(--card-bg);
        }
        
        .custom-card:hover {
            box-shadow: var(--stat-card-hover);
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
        
        /* Header Section */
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
        
        /* Section titles */
        .section-title {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
        }
        
        /* Table improvements */
        .custom-table {
            margin-bottom: 0;
            --bs-table-bg: var(--card-bg);
            --bs-table-color: var(--text-primary);
            --bs-table-border-color: var(--border-color);
            --bs-table-hover-bg: var(--table-hover);
            --bs-table-hover-color: var(--text-primary);
        }
        
        .custom-table thead th {
            background: var(--border-color);
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 16px;
            border: none;
        }
        
        .custom-table tbody td {
            padding: 16px;
            vertical-align: middle;
            color: var(--text-primary);
            border-bottom: 1px solid var(--border-color);
        }
        
        .custom-table tbody tr:hover {
            background: var(--table-hover);
        }
        
        /* Notification items */
        .notification-item {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border-color);
            transition: all 0.2s ease;
        }
        
        .notification-item:last-child {
            border-bottom: none;
        }
        
        .notification-item:hover {
            background: var(--table-hover);
        }

        .notification-item h6,
        .notification-item p,
        .notification-item small {
            color: inherit;
        }

        .custom-card .card-footer {
            background: var(--card-bg);
            border-top: 1px solid var(--border-color);
            transition: background-color 0.3s, border-color 0.3s;
        }

        .custom-table tbody td strong,
        .custom-card .text-muted {
            color: var(--text-secondary) !important;
        }

        [data-theme="dark"] .custom-card .btn-outline-primary {
            color: #60a5fa;
            border-color: #3b82f6;
        }

        [data-theme="dark"] .custom-card .btn-outline-primary:hover {
            color: #0f172a;
            background: #60a5fa;
            border-color: #60a5fa;
        }

        [data-theme="dark"] .badge.bg-secondary {
            background-color: #64748b !important;
            color: #f8fafc;
        }
        
        /* Status badges */
        .status-badge-custom {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        /* Color variations */
        .bg-primary-light { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
        .bg-warning-light { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
        .bg-info-light { background: rgba(14, 165, 233, 0.1); color: #0ea5e9; }
        .bg-success-light { background: rgba(34, 197, 94, 0.1); color: #22c55e; }
        
        .text-primary-dark { color: #1e40af; }
        .text-warning-dark { color: #b45309; }
        .text-info-dark { color: #0369a1; }
        .text-success-dark { color: #15803d; }
        
        [data-theme="dark"] .text-primary-dark { color: #60a5fa; }
        [data-theme="dark"] .text-warning-dark { color: #fbbf24; }
        [data-theme="dark"] .text-info-dark { color: #38bdf8; }
        [data-theme="dark"] .text-success-dark { color: #4ade80; }
        
        [data-theme="dark"] .stat-icon.bg-white {
            background: var(--border-color) !important;
        }
        
        /* Gap between stat cards */
        .stat-card-wrapper {
            margin-bottom: 24px;
        }
        
        @media (max-width: 1024px) {
            .main-wrapper {
                margin-left: 0;
            }
        }
        
        @media (max-width: 768px) {
            .page-header h2 {
                font-size: 22px;
            }
            
            .stat-card {
                padding: 20px;
            }
            
            .stat-card .stat-number {
                font-size: 26px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar (fixed position) -->
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <!-- Main Content -->
    <div class="main-wrapper">
        <div class="container-fluid">
            <!-- Header -->
            <?php include __DIR__ . '/../includes/header.php'; ?>
            
            <div style="padding: 0 2rem 2rem;">
                <!-- Dashboard Content -->
                <div class="page-header d-flex justify-content-between align-items-center">
                    <h2><i class="bi bi-speedometer2"></i> User Dashboard</h2>
                    <a href="?page=user/register-complaint" class="btn btn-primary btn-lg shadow-sm">
                        <i class="bi bi-plus-circle me-2"></i>New Complaint
                    </a>
                </div>
                
                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 stat-card-wrapper">
                        <div class="stat-card bg-primary-light">
                            <div class="stat-icon bg-white">
                                <i class="bi bi-file-earmark-text text-primary-dark"></i>
                            </div>
                            <div class="stat-number text-primary-dark"><?php echo $stats['total']; ?></div>
                            <div class="stat-label">Total Complaints</div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 stat-card-wrapper">
                        <div class="stat-card bg-warning-light">
                            <div class="stat-icon bg-white">
                                <i class="bi bi-clock text-warning-dark"></i>
                            </div>
                            <div class="stat-number text-warning-dark"><?php echo $stats['pending']; ?></div>
                            <div class="stat-label">Pending</div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 stat-card-wrapper">
                        <div class="stat-card bg-info-light">
                            <div class="stat-icon bg-white">
                                <i class="bi bi-gear text-info-dark"></i>
                            </div>
                            <div class="stat-number text-info-dark"><?php echo $stats['in_progress']; ?></div>
                            <div class="stat-label">In Progress</div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 stat-card-wrapper">
                        <div class="stat-card bg-success-light">
                            <div class="stat-icon bg-white">
                                <i class="bi bi-check-circle text-success-dark"></i>
                            </div>
                            <div class="stat-number text-success-dark"><?php echo $stats['resolved']; ?></div>
                            <div class="stat-label">Resolved</div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <!-- Recent Complaints -->
                    <div class="col-lg-8 mb-4">
                        <div class="custom-card card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4><i class="bi bi-clock-history me-2 text-primary"></i>Recent Complaints</h4>
                                <a href="?page=user/my-complaints" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-eye me-1"></i>View All
                                </a>
                            </div>
                            <div class="card-body p-0">
                                <?php if (empty($recentComplaints)): ?>
                                    <div class="text-center py-5">
                                        <i class="bi bi-inbox text-muted" style="font-size: 48px;"></i>
                                        <h5 class="mt-3 text-muted">No Complaints</h5>
                                        <p class="text-muted">You haven't submitted any complaints yet.</p>
                                        <a href="?page=user/register-complaint" class="btn btn-primary">
                                            <i class="bi bi-plus-circle me-2"></i>Submit Complaint
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table custom-table mb-0">
                                            <thead>
                                                <tr>
                                                    <th class="ps-4">ID</th>
                                                    <th>Title</th>
                                                    <th>Category</th>
                                                    <th>Status</th>
                                                    <th>Date</th>
                                                    <th class="pe-4">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($recentComplaints as $complaint): ?>
                                                <tr>
                                                    <td class="ps-4"><strong>#<?php echo $complaint['complaint_id']; ?></strong></td>
                                                    <td><?php echo htmlspecialchars($complaint['title']); ?></td>
                                                    <td><span class="badge bg-secondary"><?php echo $complaint['category_name']; ?></span></td>
                                                    <td>
                                                        <span class="status-badge-custom" style="background: <?php echo $complaint['status_color']; ?>20; color: <?php echo $complaint['status_color']; ?>;">
                                                            <?php echo $complaint['status_name']; ?>
                                                        </span>
                                                    </td>
                                                    <td><?php echo formatDate($complaint['created_at']); ?></td>
                                                    <td class="pe-4">
                                                        <a href="?page=user/complaint-details&id=<?php echo $complaint['complaint_id']; ?>" 
                                                           class="btn btn-sm btn-info">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <button class="btn btn-sm btn-danger user-delete-btn" 
                                                                data-complaint-id="<?php echo $complaint['complaint_id']; ?>"
                                                                data-complaint-title="<?php echo htmlspecialchars($complaint['title']); ?>"
                                                                onclick="return openComplaintDeletePopup(this);"
                                                                title="Delete">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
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
                    
                    <!-- Notifications -->
                    <div class="col-lg-4 mb-4">
                        <div class="custom-card card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4><i class="bi bi-bell me-2 text-primary"></i>Notifications</h4>
                                <?php if ($unreadCount > 0): ?>
                                    <span class="badge bg-danger"><?php echo $unreadCount; ?> new</span>
                                <?php endif; ?>
                            </div>
                            <div class="card-body p-0">
                                <?php if (empty($notifications)): ?>
                                    <div class="text-center py-4">
                                        <i class="bi bi-bell-slash text-muted" style="font-size: 36px;"></i>
                                        <p class="text-muted mt-2 mb-0">No notifications</p>
                                    </div>
                                <?php else: ?>
                                    <div class="notification-list">
                                        <?php foreach ($notifications as $notif): ?>
                                        <div class="notification-item">
                                            <div class="d-flex align-items-start gap-3">
                                                <div class="notification-icon">
                                                    <i class="bi bi-bell-fill text-primary fs-5"></i>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-1 fw-semibold"><?php echo htmlspecialchars($notif['title']); ?></h6>
                                                    <p class="text-muted small mb-1"><?php echo htmlspecialchars($notif['message']); ?></p>
                                                    <small class="text-muted"><?php echo timeAgo($notif['created_at']); ?></small>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="card-footer bg-white text-center py-3">
                                        <a href="?page=user/notifications" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-eye me-1"></i>View All Notifications
                                        </a>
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
    <script src="../../assets/js/main.js?v=20260406_3"></script>
    <script>
    function openComplaintDeletePopup(button) {
        var complaintId = button.getAttribute('data-complaint-id') || '';
        var complaintTitle = button.getAttribute('data-complaint-title') || 'No complaint details available';

        function performDelete() {
            var formData = new FormData();
            formData.append('action', 'delete_user_complaint');
            formData.append('complaint_id', complaintId);
            formData.append('nonce', String(new Date().getTime()));

            fetch(window.location.href, {
                method: 'POST',
                body: formData
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                if (data.success) {
                    if (typeof showToast === 'function') {
                        showToast(data.message, 'success');
                    }
                    var row = button.closest('tr');
                    if (row) {
                        row.remove();
                    }
                } else if (typeof showToast === 'function') {
                    showToast(data.message || 'Delete failed', 'error');
                } else {
                    alert(data.message || 'Delete failed');
                }
            })
            .catch(function() {
                alert('An error occurred while deleting. Please try again.');
            });
        }

        if (window.bootstrap && bootstrap.Modal) {
            var modalEl = document.getElementById('sharedComplaintDeleteModal');
            if (!modalEl) {
                document.body.insertAdjacentHTML('beforeend',
                    '<div class="modal fade" id="sharedComplaintDeleteModal" tabindex="-1" aria-hidden="true">' +
                        '<div class="modal-dialog">' +
                            '<div class="modal-content">' +
                                '<div class="modal-header">' +
                                    '<h5 class="modal-title text-danger"><i class="bi bi-trash me-2"></i>Confirm Delete</h5>' +
                                    '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>' +
                                '</div>' +
                                '<div class="modal-body">' +
                                    '<p>Are you sure you want to delete this complaint?</p>' +
                                    '<div class="alert alert-warning">' +
                                        '<strong id="sharedDeleteComplaintId"></strong><br>' +
                                        '<small id="sharedDeleteComplaintTitle"></small>' +
                                    '</div>' +
                                    '<p class="text-danger mb-0"><small>This action cannot be undone.</small></p>' +
                                '</div>' +
                                '<div class="modal-footer">' +
                                    '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>' +
                                    '<button type="button" class="btn btn-danger" id="sharedDeleteComplaintConfirmBtn">Delete Complaint</button>' +
                                '</div>' +
                            '</div>' +
                        '</div>' +
                    '</div>'
                );
                modalEl = document.getElementById('sharedComplaintDeleteModal');
            }

            document.getElementById('sharedDeleteComplaintId').textContent = 'Complaint #' + complaintId;
            document.getElementById('sharedDeleteComplaintTitle').textContent = complaintTitle;
            var modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
            document.getElementById('sharedDeleteComplaintConfirmBtn').onclick = function() {
                modalInstance.hide();
                performDelete();
            };
            modalInstance.show();
            return false;
        }

        if (window.confirm('Are you sure you want to delete complaint #' + complaintId + '?\n\n' + complaintTitle + '\n\nThis action cannot be undone.')) {
            performDelete();
        }
        return false;
    }
    </script>
</body>
</html>
