<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

if (!isStaff()) {
    redirect('?page=staff/login');
}

$staffId = $_SESSION['staff_id'];
$complaintId = $_GET['id'] ?? '';
$complaint = getComplaintById($complaintId);

if (!$complaint || $complaint['assigned_staff_id'] !== $staffId) {
    showToast('Complaint not found or not assigned to you', 'error');
    redirect('?page=staff/assigned-complaints');
}

$updates = getComplaintUpdates($complaintId);
$feedback = $db->selectOne("SELECT f.*, u.first_name, u.last_name FROM feedback f LEFT JOIN users u ON f.user_id = u.user_id WHERE f.complaint_id = ?", [$complaintId]);
$notifications = getNotifications($staffId, 'staff', 5);
$unreadCount = getUnreadNotificationsCount($staffId, 'staff');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint Details - <?php echo htmlspecialchars($complaintId); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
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

        .timeline-item {
            padding: 16px 0;
            border-bottom: 1px solid var(--border-color);
        }

        .timeline-item:last-child {
            border-bottom: none;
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
                <h2><i class="bi bi-file-earmark-text"></i> Complaint Details</h2>
                <a href="?page=staff/assigned-complaints" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="custom-card card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="mb-0"><?php echo htmlspecialchars($complaint['complaint_id']); ?></h4>
                            <span class="badge" style="background: <?php echo $complaint['status_color']; ?>20; color: <?php echo $complaint['status_color']; ?>;">
                                <?php echo htmlspecialchars($complaint['status_name']); ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <h5><?php echo htmlspecialchars($complaint['title']); ?></h5>
                            <p class="text-muted mb-4"><?php echo nl2br(htmlspecialchars($complaint['description'])); ?></p>

                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong><i class="bi bi-person"></i> User:</strong> <?php echo htmlspecialchars($complaint['user_first_name'] . ' ' . $complaint['user_last_name']); ?></p>
                                    <p><strong><i class="bi bi-envelope"></i> Email:</strong> <?php echo htmlspecialchars($complaint['user_email']); ?></p>
                                    <p><strong><i class="bi bi-tag"></i> Category:</strong> <?php echo htmlspecialchars($complaint['category_name']); ?></p>
                                    <p><strong><i class="bi bi-flag"></i> Priority:</strong> <?php echo htmlspecialchars($complaint['priority_name']); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong><i class="bi bi-geo-alt"></i> Location:</strong> <?php echo htmlspecialchars($complaint['location'] ?: 'Not specified'); ?></p>
                                    <p><strong><i class="bi bi-calendar"></i> Submitted:</strong> <?php echo formatDateTime($complaint['created_at']); ?></p>
                                    <p><strong><i class="bi bi-check2-circle"></i> Resolved:</strong> <?php echo $complaint['resolved_date'] ? formatDateTime($complaint['resolved_date']) : 'Not resolved'; ?></p>
                                    <p><strong><i class="bi bi-paperclip"></i> Attachment:</strong> <?php echo htmlspecialchars($complaint['attachments'] ?: 'No attachment'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="custom-card card">
                        <div class="card-header">
                            <h4><i class="bi bi-clock-history"></i> Status Timeline</h4>
                        </div>
                        <div class="card-body">
                            <?php if (empty($updates)): ?>
                                <p class="text-muted mb-0">No updates yet.</p>
                            <?php else: ?>
                                <?php foreach ($updates as $update): ?>
                                <div class="timeline-item">
                                    <div class="d-flex justify-content-between">
                                        <strong><?php $status = getStatusById($update['status_to']); echo htmlspecialchars($status ? $status['status_name'] : 'Updated'); ?></strong>
                                        <small class="text-muted"><?php echo formatDateTime($update['created_at']); ?></small>
                                    </div>
                                    <?php if ($update['notes']): ?>
                                    <p class="mb-1"><?php echo htmlspecialchars($update['notes']); ?></p>
                                    <?php endif; ?>
                                    <small class="text-muted">By: <?php echo htmlspecialchars($update['updated_by_name']); ?></small>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="custom-card card mb-4">
                        <div class="card-header">
                            <h4><i class="bi bi-lightning"></i> Quick Actions</h4>
                        </div>
                        <div class="card-body">
                            <a href="?page=staff/update-status&id=<?php echo urlencode($complaintId); ?>" class="btn btn-primary w-100 mb-2">
                                <i class="bi bi-pencil"></i> Update Status
                            </a>
                            <a href="?page=staff/assigned-complaints" class="btn btn-outline-primary w-100">
                                <i class="bi bi-list-ul"></i> Assigned Complaints
                            </a>
                        </div>
                    </div>

                    <div class="custom-card card">
                        <div class="card-header">
                            <h4><i class="bi bi-star"></i> Feedback</h4>
                        </div>
                        <div class="card-body">
                            <?php if ($feedback): ?>
                                <p class="mb-2"><strong>User:</strong> <?php echo htmlspecialchars(trim(($feedback['first_name'] ?? '') . ' ' . ($feedback['last_name'] ?? ''))); ?></p>
                                <p class="mb-2"><strong>Rating:</strong> <?php echo (int)$feedback['rating']; ?>/5</p>
                                <p class="mb-0 text-muted"><?php echo htmlspecialchars($feedback['feedback_text'] ?: 'No written feedback provided.'); ?></p>
                            <?php else: ?>
                                <p class="text-muted mb-0">No feedback submitted for this complaint yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>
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
