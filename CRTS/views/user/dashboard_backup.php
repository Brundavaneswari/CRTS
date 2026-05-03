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
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-0">
                <?php include __DIR__ . '/../includes/sidebar.php'; ?>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 ms-auto main-content p-4">
                <!-- Header -->
                <?php include __DIR__ . '/../includes/header.php'; ?>
                
                <!-- Dashboard Content -->
                <div class="content-header d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="bi bi-speedometer2"></i> User Dashboard</h2>
                    <a href="?page=user/register-complaint" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> New Complaint
                    </a>
                </div>
                
                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="stats-icon">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>
                            <h3><?php echo $stats['total']; ?></h3>
                            <p>Total Complaints</p>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="stats-card warning">
                            <div class="stats-icon">
                                <i class="bi bi-clock"></i>
                            </div>
                            <h3><?php echo $stats['pending']; ?></h3>
                            <p>Pending</p>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="stats-card info">
                            <div class="stats-icon">
                                <i class="bi bi-gear"></i>
                            </div>
                            <h3><?php echo $stats['in_progress']; ?></h3>
                            <p>In Progress</p>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="stats-card success">
                            <div class="stats-icon">
                                <i class="bi bi-check-circle"></i>
                            </div>
                            <h3><?php echo $stats['resolved']; ?></h3>
                            <p>Resolved</p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <!-- Recent Complaints -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4><i class="bi bi-clock-history"></i> Recent Complaints</h4>
                                <a href="?page=user/my-complaints" class="btn btn-sm btn-outline-primary">View All</a>
                            </div>
                            <div class="card-body">
                                <?php if (empty($recentComplaints)): ?>
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <h3>No Complaints</h3>
                                        <p>You haven't submitted any complaints yet.</p>
                                        <a href="?page=user/register-complaint" class="btn btn-primary">Submit Complaint</a>
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Title</th>
                                                    <th>Category</th>
                                                    <th>Status</th>
                                                    <th>Date</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($recentComplaints as $complaint): ?>
                                                <tr>
                                                    <td><strong><?php echo $complaint['complaint_id']; ?></strong></td>
                                                    <td><?php echo htmlspecialchars($complaint['title']); ?></td>
                                                    <td><?php echo $complaint['category_name']; ?></td>
                                                    <td>
                                                        <span class="badge" style="background: <?php echo $complaint['status_color']; ?>; color: white;">
                                                            <?php echo $complaint['status_name']; ?>
                                                        </span>
                                                    </td>
                                                    <td><?php echo formatDate($complaint['created_at']); ?></td>
                                                    <td>
                                                        <a href="?page=user/complaint-details&id=<?php echo $complaint['complaint_id']; ?>" 
                                                           class="btn btn-sm btn-info">
                                                            <i class="bi bi-eye"></i>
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
                    
                    <!-- Notifications -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4><i class="bi bi-bell"></i> Notifications</h4>
                                <?php if ($unreadCount > 0): ?>
                                    <span class="badge bg-danger"><?php echo $unreadCount; ?> new</span>
                                <?php endif; ?>
                            </div>
                            <div class="card-body p-0">
                                <?php if (empty($notifications)): ?>
                                    <div class="p-3 text-center text-muted">
                                        <i class="bi bi-bell-slash"></i>
                                        <p class="mb-0">No notifications</p>
                                    </div>
                                <?php else: ?>
                                    <div class="list-group list-group-flush">
                                        <?php foreach ($notifications as $notif): ?>
                                        <div class="list-group-item">
                                            <div class="d-flex align-items-start gap-2">
                                                <i class="bi bi-bell-fill text-primary mt-1"></i>
                                                <div>
                                                    <h6 class="mb-0"><?php echo htmlspecialchars($notif['title']); ?></h6>
                                                    <small class="text-muted"><?php echo htmlspecialchars($notif['message']); ?></small>
                                                    <br>
                                                    <small class="text-muted"><?php echo timeAgo($notif['created_at']); ?></small>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="card-footer text-center">
                                        <a href="?page=user/notifications" class="btn btn-sm btn-outline-primary">View All</a>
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
