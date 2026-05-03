<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

if (!isStaff()) {
    redirect('?page=staff/login');
}

$staffId = $_SESSION['staff_id'];
$staff = getStaffById($staffId);
$notifications = getNotifications($staffId, 'staff', 5);
$unreadCount = getUnreadNotificationsCount($staffId, 'staff');

$history = $db->select(
    "SELECT c.*, cat.category_name, p.priority_name, p.color AS priority_color, cs.status_name, cs.status_color
     FROM complaints c
     LEFT JOIN complaint_categories cat ON c.category_id = cat.category_id
     LEFT JOIN priority_levels p ON c.priority_id = p.priority_id
     LEFT JOIN complaint_status cs ON c.status_id = cs.status_id
     WHERE c.assigned_staff_id = ? AND c.status_id = ?
     ORDER BY COALESCE(c.resolved_date, c.updated_at, c.created_at) DESC",
    [$staffId, 'STS006']
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History - <?php echo SITE_NAME; ?></title>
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

        .table thead th {
            background: var(--border-color);
            color: var(--text-secondary);
            border: none;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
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

        <div style="padding: 0 2rem 2rem;">
            <div class="page-header">
                <h2><i class="bi bi-clock-history"></i> Complaint History</h2>
                <p class="text-muted mb-0 mt-2">Resolved complaints previously handled by you.</p>
            </div>

            <div class="custom-card card">
                <div class="card-body">
                    <?php if (empty($history)): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 48px; color: #94a3b8;"></i>
                            <h5 class="mt-3">No History Yet</h5>
                            <p class="text-muted">Resolved complaints assigned to you will appear here.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                        <th>Resolved</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($history as $complaint): ?>
                                    <tr>
                                        <td><strong>#<?php echo htmlspecialchars($complaint['complaint_id']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($complaint['title']); ?></td>
                                        <td><?php echo htmlspecialchars($complaint['category_name']); ?></td>
                                        <td><span class="badge" style="background: <?php echo $complaint['priority_color']; ?>20; color: <?php echo $complaint['priority_color']; ?>;"><?php echo htmlspecialchars($complaint['priority_name']); ?></span></td>
                                        <td><span class="badge" style="background: <?php echo $complaint['status_color']; ?>20; color: <?php echo $complaint['status_color']; ?>;"><?php echo htmlspecialchars($complaint['status_name']); ?></span></td>
                                        <td><?php echo $complaint['resolved_date'] ? formatDate($complaint['resolved_date']) : formatDate($complaint['updated_at']); ?></td>
                                        <td>
                                            <a href="?page=staff/complaint-details&id=<?php echo urlencode($complaint['complaint_id']); ?>" class="btn btn-sm btn-info">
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
        </div>
    </div>

    <?php if (isset($_SESSION['toast'])): ?>
    <div id="toast-data" style="display: none;"><?php echo json_encode($_SESSION['toast']); ?></div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/main.js"></script>
</body>
</html>
