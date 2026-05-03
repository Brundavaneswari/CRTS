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

$feedbackEntries = $db->select(
    "SELECT f.*, c.complaint_id, c.title, c.resolved_date, u.first_name, u.last_name
     FROM feedback f
     INNER JOIN complaints c ON f.complaint_id = c.complaint_id
     INNER JOIN users u ON f.user_id = u.user_id
     WHERE c.assigned_staff_id = ?
     ORDER BY f.created_at DESC",
    [$staffId]
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback - <?php echo SITE_NAME; ?></title>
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

        .feedback-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            background: var(--card-bg);
            margin-bottom: 1rem;
        }

        .rating-stars {
            color: #f59e0b;
            letter-spacing: 2px;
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
                <h2><i class="bi bi-star"></i> User Feedback</h2>
                <p class="text-muted mb-0 mt-2">Ratings and comments for complaints handled by you.</p>
            </div>

            <?php if (empty($feedbackEntries)): ?>
                <div class="feedback-card card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-chat-square-heart" style="font-size: 48px; color: #94a3b8;"></i>
                        <h5 class="mt-3">No Feedback Yet</h5>
                        <p class="text-muted mb-0">Feedback from resolved complaints will appear here.</p>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($feedbackEntries as $entry): ?>
                <div class="feedback-card card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                            <div>
                                <h5 class="mb-1"><?php echo htmlspecialchars($entry['title']); ?></h5>
                                <p class="text-muted mb-0">
                                    Complaint #<?php echo htmlspecialchars($entry['complaint_id']); ?> by
                                    <?php echo htmlspecialchars($entry['first_name'] . ' ' . $entry['last_name']); ?>
                                </p>
                            </div>
                            <a href="?page=staff/complaint-details&id=<?php echo urlencode($entry['complaint_id']); ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> View Complaint
                            </a>
                        </div>

                        <div class="mb-2">
                            <strong>Rating:</strong>
                            <span class="rating-stars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="bi <?php echo $i <= (int)$entry['rating'] ? 'bi-star-fill' : 'bi-star'; ?>"></i>
                                <?php endfor; ?>
                            </span>
                            <span class="text-muted ms-2"><?php echo (int)$entry['rating']; ?>/5</span>
                        </div>

                        <p class="mb-2"><?php echo nl2br(htmlspecialchars($entry['feedback_text'] ?: 'No written feedback provided.')); ?></p>
                        <small class="text-muted">Submitted on <?php echo formatDateTime($entry['created_at']); ?></small>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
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
