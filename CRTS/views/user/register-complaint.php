<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

// Check if user is logged in
if (!isUser()) {
    redirect('?page=user/login');
}

// Get categories and priorities
$categories = getCategories();
$priorities = getPriorities();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = sanitize($_POST['category_id']);
    $priority_id = sanitize($_POST['priority_id']);
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $location = sanitize($_POST['location']);
    
    // Validation
    $errors = [];
    
    if (empty($category_id)) {
        $errors[] = "Please select a category";
    }
    
    if (empty($title)) {
        $errors[] = "Please enter a title";
    }
    
    if (empty($description)) {
        $errors[] = "Please enter a description";
    }
    
    if (empty($errors)) {
        // Create complaint
        $complaintId = createComplaint([
            'user_id' => $_SESSION['user_id'],
            'category_id' => $category_id,
            'priority_id' => $priority_id,
            'title' => $title,
            'description' => $description,
            'location' => $location
        ]);
        
        // Create notification for the user (confirmation)
        createNotification(
            $_SESSION['user_id'],
            'user',
            'Complaint Submitted',
            "Your complaint has been submitted successfully. Complaint ID: {$complaintId}",
            'success',
            '?page=user/complaint-details&id=' . $complaintId
        );

        $submittedBy = $_SESSION['user_name'] ?? 'a user';
        notifyAdmins(
            'New Complaint Submitted',
            "Complaint {$complaintId} has been submitted by {$submittedBy}.",
            'info',
            '?page=admin/all-complaints'
        );
        
        showToast('Complaint submitted successfully! Your Complaint ID is: ' . $complaintId, 'success');
        redirect('?page=user/my-complaints');
    } else {
        foreach ($errors as $error) {
            showToast($error, 'error');
        }
    }
}

$userId = $_SESSION['user_id'];
$user = getUserById($userId);
$notifications = getNotifications($userId, 'user', 5);
$unreadCount = getUnreadNotificationsCount($userId, 'user');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Complaint - <?php echo SITE_NAME; ?></title>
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
            max-width: 800px;
            margin: 0 auto;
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
        
        .custom-card .card-body {
            padding: 24px;
        }
        
        .form-label {
            color: var(--text-primary);
            font-weight: 500;
        }
        
        .form-control {
            background: var(--card-bg);
            border-color: var(--border-color);
            color: var(--text-primary);
        }
        
        .form-control:focus {
            background: var(--card-bg);
            color: var(--text-primary);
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
                <h2><i class="bi bi-plus-circle"></i> Register New Complaint</h2>
            </div>
            
            <div class="custom-card card">
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-control" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['category_id']; ?>">
                                        <?php echo htmlspecialchars($cat['category_name']); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Priority <span class="text-danger">*</span></label>
                                <select name="priority_id" class="form-control" required>
                                    <?php foreach ($priorities as $pri): ?>
                                    <option value="<?php echo $pri['priority_id']; ?>">
                                        <?php echo htmlspecialchars($pri['priority_name']); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Complaint Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" 
                                   placeholder="Brief title of your complaint" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control" rows="5" 
                                      placeholder="Describe your complaint in detail..." required></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Location / Address</label>
                            <input type="text" name="location" class="form-control" 
                                   placeholder="Where did this issue occur?">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Upload Documents (Optional)</label>
                            <input type="file" name="attachments[]" class="form-control" multiple 
                                   accept="image/*,.pdf,.doc,.docx">
                            <small class="text-muted">Supported: Images, PDF, Word documents</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="declaration" required>
                                <label class="form-check-label" for="declaration">
                                    I declare that the information provided is true and accurate.
                                </label>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Submit Complaint
                            </button>
                            <a href="?page=user/dashboard" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/main.js"></script>
</body>
</html>
