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
$complaintId = $_GET['id'] ?? '';

// Get complaint
$complaint = getComplaintById($complaintId);

// Check if complaint exists and belongs to user
if (!$complaint || $complaint['user_id'] !== $userId) {
    showToast('Complaint not found', 'error');
    redirect('?page=user/my-complaints');
}

// Check if already feedback given
$existingFeedback = $db->selectOne("SELECT * FROM feedback WHERE complaint_id = ?", [$complaintId]);

// Check if complaint is resolved
if ($complaint['status_id'] !== 'STS006') {
    showToast('You can only provide feedback for resolved complaints', 'warning');
    redirect('?page=user/my-complaints');
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$existingFeedback) {
    $rating = (int)$_POST['rating'];
    $feedbackText = sanitize($_POST['feedback_text']);
    
    if ($rating < 1 || $rating > 5) {
        showToast('Please provide a valid rating', 'error');
    } else {
        submitFeedback($complaintId, $userId, $rating, $feedbackText);
        $submittedBy = $user['first_name'] . ' ' . $user['last_name'];

        notifyAdmins(
            'New Feedback Received',
            "Feedback was submitted for complaint {$complaintId} by {$submittedBy}. Rating: {$rating}/5.",
            'info',
            '?page=admin/all-complaints'
        );
        showToast('Thank you for your feedback!', 'success');
        redirect('?page=user/my-complaints');
    }
}

$notifications = getNotifications($userId, 'user', 5);
$unreadCount = getUnreadNotificationsCount($userId, 'user');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback - <?php echo SITE_NAME; ?></title>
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
        
        .rating-container {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            margin: 1.5rem 0;
        }
        
        .star {
            font-size: 2.5rem;
            color: #ddd;
            cursor: pointer;
            transition: color 0.2s;
        }
        
        .star:hover,
        .star.active {
            color: #f59e0b;
        }
        
        .rating-input {
            display: none;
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
                <h2><i class="bi bi-star"></i> <?php echo $existingFeedback ? 'View Feedback' : 'Provide Feedback'; ?></h2>
                <a href="?page=user/my-complaints" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="custom-card card">
                        <div class="card-header">
                            <h4><?php echo $existingFeedback ? 'Your Submitted Feedback' : 'Rate Your Experience'; ?></h4>
                        </div>
                        <div class="card-body text-center">
                            <?php if ($existingFeedback): ?>
                                <p class="text-muted">
                                    Feedback has already been submitted for complaint <strong><?php echo $complaintId; ?></strong>.
                                </p>

                                <div class="rating-container">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="bi bi-star-fill star <?php echo $i <= (int)$existingFeedback['rating'] ? 'active' : ''; ?>"
                                       data-rating="<?php echo $i; ?>"
                                       style="cursor: default;"></i>
                                    <?php endfor; ?>
                                </div>

                                <div class="mb-3 text-start">
                                    <label class="form-label">Your Comments</label>
                                    <textarea class="form-control" rows="4" readonly><?php echo htmlspecialchars($existingFeedback['feedback_text'] ?: 'No written feedback provided.'); ?></textarea>
                                </div>

                                <button type="button" class="btn btn-outline-success" disabled>
                                    <i class="bi bi-check-circle"></i> Feedback Already Submitted
                                </button>
                            <?php else: ?>
                                <p class="text-muted">
                                    Your complaint <strong><?php echo $complaintId; ?></strong> has been resolved. 
                                    Please take a moment to rate our service.
                                </p>
                                
                                <form method="POST" action="">
                                    <div class="rating-container">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <label>
                                            <input type="radio" name="rating" value="<?php echo $i; ?>" class="rating-input" <?php echo $i === 5 ? 'required' : ''; ?>>
                                            <i class="bi bi-star-fill star" data-rating="<?php echo $i; ?>"></i>
                                        </label>
                                        <?php endfor; ?>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Additional Comments (Optional)</label>
                                        <textarea name="feedback_text" class="form-control" rows="4" 
                                                  placeholder="Tell us about your experience..."></textarea>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle"></i> Submit Feedback
                                    </button>
                                </form>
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
    <script>
        // Star rating functionality
        const stars = document.querySelectorAll('.star');
        const inputs = document.querySelectorAll('.rating-input');
        
        stars.forEach((star, index) => {
            star.addEventListener('click', () => {
                inputs.forEach((input, i) => {
                    input.checked = i <= index;
                    stars[i].classList.toggle('active', i <= index);
                });
            });
        });
    </script>
</body>
</html>
