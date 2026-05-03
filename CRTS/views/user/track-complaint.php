<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

// Check if user is logged in
if (!isUser()) {
    redirect('?page=user/login');
}

$userId = $_SESSION['user_id'];
$complaint = null;

// Handle search
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $complaintId = sanitize($_POST['complaint_id']);
    $complaint = getComplaintById($complaintId);
    
    // Check if complaint exists
    if (!$complaint) {
        showToast('Complaint not found', 'error');
    } elseif ($complaint['user_id'] !== $userId) {
        showToast('You do not have access to this complaint', 'error');
        $complaint = null;
    }
}

$user = getUserById($userId);
$notifications = getNotifications($userId, 'user', 5);
$unreadCount = getUnreadNotificationsCount($userId, 'user');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Complaint - <?php echo SITE_NAME; ?></title>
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
        
        .search-section {
            max-width: 500px;
            margin: 0 auto;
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
            <div class="page-header">
                <h2><i class="bi bi-search"></i> Track Complaint</h2>
            </div>
            
            <!-- Search Form -->
            <div class="custom-card card mb-4">
                <div class="card-body">
                    <div class="search-section">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Enter Complaint ID</label>
                                <div class="input-group">
                                    <input type="text" name="complaint_id" class="form-control" 
                                           placeholder="e.g., CMP20260001" required>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-search"></i> Track
                                    </button>
                                </div>
                            </div>
                        </form>
            </div>
        </div>
        </div>
    </div>
            
            <!-- Complaint Details -->
            <?php if ($complaint): ?>
            <div class="custom-card card">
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
                    
                    <a href="?page=user/complaint-details&id=<?php echo $complaint['complaint_id']; ?>" class="btn btn-primary mt-3">
                        <i class="bi bi-eye"></i> View Full Details
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/main.js"></script>
</body>
</html>
