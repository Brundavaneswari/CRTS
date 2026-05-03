<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

if (!isStaff()) {
    redirect('?page=staff/login');
}

$staffId = $_SESSION['staff_id'];
$staff = getStaffById($staffId);

if (isset($_GET['read'])) {
    $notifId = sanitize($_GET['read']);
    markNotificationAsRead($notifId);
    redirect('?page=staff/notifications');
}

if (isset($_GET['mark_all_read'])) {
    $db->update('notifications', ['is_read' => 1], 'user_id = :id AND user_type = :user_type AND is_read = 0', ['id' => $staffId, 'user_type' => 'staff']);
    showToast('All notifications marked as read', 'success');
    redirect('?page=staff/notifications');
}

$notifications = getNotifications($staffId, 'staff', 50);
$unreadCount = getUnreadNotificationsCount($staffId, 'staff');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css?v=20260408_2">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --dashboard-bg: #f8fafc;
            --card-bg: #ffffff;
            --text-primary: #1e293b;
            --text-secondary: #6b7280;
            --border-color: #f1f5f9;
        }

        [data-theme="dark"] {
            --dashboard-bg: #0f172a;
            --card-bg: #1e293b;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --border-color: #334155;
        }

        body {
            background-color: var(--dashboard-bg);
            color: var(--text-primary);
            transition: background-color 0.3s, color 0.3s;
        }

        .main-wrapper {
            margin-left: 280px;
            min-height: 100vh;
            background: var(--dashboard-bg);
        }

        .page-content {
            padding: 24px;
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

        .custom-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            background: var(--card-bg);
        }

        .notification-item {
            border-bottom: 1px solid var(--border-color);
            transition: background-color 0.2s;
        }

        .notification-item:hover {
            background: var(--border-color);
        }

        @media (max-width: 1024px) {
            .main-wrapper {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <div class="main-wrapper">
        <div class="container-fluid">
        <?php include __DIR__ . '/../includes/header.php'; ?>

        <div class="page-content">
            <div class="page-header d-flex justify-content-between align-items-center">
                <h2><i class="bi bi-bell"></i> Notifications</h2>
                <?php if ($unreadCount > 0): ?>
                <a href="?page=staff/notifications&mark_all_read=1" class="btn btn-outline-primary">
                    <i class="bi bi-check-all"></i> Mark All Read
                </a>
                <?php endif; ?>
            </div>

            <div class="custom-card card">
                <div class="card-body p-0">
                    <?php if (empty($notifications)): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-bell-slash text-muted" style="font-size: 48px;"></i>
                            <h3 class="mt-3">No Notifications</h3>
                            <p class="text-muted">You don't have any notifications yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="notification-list">
                            <?php foreach ($notifications as $notif): ?>
                            <div class="notification-item p-3"
                                 style="cursor: pointer;"
                                 onclick="location.href='?page=staff/notifications&read=<?php echo $notif['notification_id']; ?>'">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="notification-icon">
                                        <i class="bi bi-bell-fill <?php
                                            echo $notif['type'] === 'success' ? 'text-success' :
                                                ($notif['type'] === 'error' ? 'text-danger' :
                                                ($notif['type'] === 'warning' ? 'text-warning' : 'text-primary'));
                                        ?>" style="font-size: 1.25rem;"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1"><?php echo htmlspecialchars($notif['title']); ?></h6>
                                        <p class="mb-1 text-muted"><?php echo htmlspecialchars($notif['message']); ?></p>
                                        <small class="text-muted"><?php echo timeAgo($notif['created_at']); ?></small>
                                    </div>
                                    <?php if (!$notif['is_read']): ?>
                                    <span class="badge bg-primary">New</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        </div>
    </div>

    <?php if (isset($_SESSION['toast'])): ?>
    <div id="toast-data" style="display: none;"><?php echo json_encode($_SESSION['toast']); ?></div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/main.js"></script>
</body>
</html>
