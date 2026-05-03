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

// Get complaint ID
$complaintId = $_GET['id'] ?? '';

// Get complaint details
$complaint = getComplaintById($complaintId);

// Check if complaint exists and belongs to user
if (!$complaint || $complaint['user_id'] !== $userId) {
    showToast('Complaint not found', 'error');
    redirect('?page=user/my-complaints');
}

// Get complaint updates
$updates = getComplaintUpdates($complaintId);
$notifications = getNotifications($userId, 'user', 5);
$unreadCount = getUnreadNotificationsCount($userId, 'user');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint Details - <?php echo $complaintId; ?></title>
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
            transition: background-color 0.3s;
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
    <!-- Sidebar -->
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <!-- Main Content -->
    <div class="main-wrapper">
        <div class="container-fluid">
        <!-- Header -->
        <?php include __DIR__ . '/../includes/header.php'; ?>
        
        <div class="page-content">
            <div class="page-header d-flex justify-content-between align-items-center">
                <h2><i class="bi bi-file-earmark-text"></i> Complaint Details</h2>
                <a href="?page=user/my-complaints" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
            
            <div class="row">
                <!-- Complaint Info -->
                <div class="col-md-8">
                    <div class="custom-card card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="mb-0"><?php echo $complaint['complaint_id']; ?></h4>
                            <span class="status-badge-custom" 
                                  style="background: <?php echo $complaint['status_color']; ?>20; color: <?php echo $complaint['status_color']; ?>;">
                                <?php echo $complaint['status_name']; ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <h5><?php echo htmlspecialchars($complaint['title']); ?></h5>
                            <p class="text-muted"><?php echo nl2br(htmlspecialchars($complaint['description'])); ?></p>
                            
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <p><strong><i class="bi bi-tag"></i> Category:</strong> <?php echo $complaint['category_name']; ?></p>
                                    <p><strong><i class="bi bi-flag"></i> Priority:</strong> 
                                        <span class="badge bg-secondary">
                                            <?php echo $complaint['priority_name']; ?>
                                        </span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong><i class="bi bi-geo-alt"></i> Location:</strong> <?php echo htmlspecialchars($complaint['location'] ?? 'Not specified'); ?></p>
                                    <p><strong><i class="bi bi-calendar"></i> Submitted:</strong> <?php echo formatDateTime($complaint['created_at']); ?></p>
                                </div>
                            </div>
                            
                            <?php if ($complaint['assigned_staff_id']): ?>
                            <div class="alert alert-info mt-3">
                                <i class="bi bi-person"></i> Assigned to: 
                                <strong><?php echo $complaint['staff_first_name'] . ' ' . $complaint['staff_last_name']; ?></strong>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Timeline -->
                    <div class="custom-card card">
                        <div class="card-header">
                            <h4><i class="bi bi-clock-history"></i> Status Timeline</h4>
                        </div>
                        <div class="card-body">
                            <?php if (empty($updates)): ?>
                                <p class="text-muted">No updates yet.</p>
                            <?php else: ?>
                                <?php foreach ($updates as $update): ?>
                                <div class="timeline-item">
                                    <div class="d-flex justify-content-between">
                                        <strong><?php 
                                        $status = getStatusById($update['status_to']);
                                        echo $status ? $status['status_name'] : 'Updated';
                                        ?></strong>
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
                
                <!-- Sidebar -->
                <div class="col-md-4">
                    <!-- Actions -->
                    <?php if ($complaint['status_id'] === 'STS006'): ?>
                    <?php $feedback = $db->selectOne("SELECT * FROM feedback WHERE complaint_id = ?", [$complaintId]); ?>
                    <?php if (!$feedback): ?>
                    <div class="custom-card card mb-4">
                        <div class="card-header">
                            <h4><i class="bi bi-star"></i> Rate This Service</h4>
                        </div>
                        <div class="card-body text-center">
                            <p>Your complaint has been resolved. Please take a moment to rate our service.</p>
                            <a href="?page=user/feedback&id=<?php echo $complaintId; ?>" class="btn btn-success">
                                <i class="bi bi-star"></i> Give Feedback
                            </a>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="custom-card card mb-4">
                        <div class="card-header">
                            <h4><i class="bi bi-check-circle"></i> Feedback Submitted</h4>
                        </div>
                        <div class="card-body">
                            <p><strong>Rating:</strong> <?php echo (int)$feedback['rating']; ?>/5</p>
                            <p class="mb-3"><strong>Comments:</strong> <?php echo htmlspecialchars($feedback['feedback_text'] ?: 'No written feedback provided.'); ?></p>
                            <button type="button" class="btn btn-outline-success" disabled>
                                <i class="bi bi-check-circle"></i> Feedback Already Submitted
                            </button>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php endif; ?>
                    
                    <!-- Quick Actions -->
                    <div class="custom-card card mb-4">
                        <div class="card-header">
                            <h4><i class="bi bi-lightning"></i> Quick Actions</h4>
                        </div>
                        <div class="card-body">
                            <a href="?page=user/track-complaint" class="btn btn-outline-primary w-100 mb-2">
                                <i class="bi bi-search"></i> Track Another
                            </a>
                            <a href="?page=user/register-complaint" class="btn btn-outline-primary w-100">
                                <i class="bi bi-plus-circle"></i> New Complaint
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
