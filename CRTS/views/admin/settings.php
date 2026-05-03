<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

if (!isAdmin()) { redirect('?page=admin/login'); }

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    updateSetting('site_name', sanitize($_POST['site_name']));
    updateSetting('site_title', sanitize($_POST['site_title']));
    updateSetting('email_from', sanitize($_POST['email_from']));
    showToast('Settings updated successfully', 'success');
    redirect('?page=admin/settings');
}

$settings = getAllSettings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settings - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css?v=20260408_2">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background: #f8fafc; }
        .main-content { margin-left: 280px; padding: 0; min-height: 100vh; }
        .content-header { padding: 1.5rem 2rem; margin-bottom: 0; border-bottom: none; }
        .card { border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="container-fluid">
        <?php include __DIR__ . '/../includes/header.php'; ?>
        <div style="padding: 0 2rem 2rem;">
            <div class="content-header">
                <h2><i class="bi bi-gear"></i> System Settings</h2>
            </div>
            <div class="card">
                <div class="card-header"><h4>General Settings</h4></div>
                <div class="card-body">
                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label">Site Name</label>
                            <input type="text" name="site_name" class="form-control" value="<?php echo $settings['site_name'] ?? 'CRTS'; ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Site Title</label>
                            <input type="text" name="site_title" class="form-control" value="<?php echo $settings['site_title'] ?? 'Complaint Registration & Tracking System'; ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email From</label>
                            <input type="email" name="email_from" class="form-control" value="<?php echo $settings['email_from'] ?? 'noreply@crts.com'; ?>">
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Save Settings</button>
                    </form>
                </div>
            </div>
        </div>
        </div>
    </div>
    <script src="../../assets/js/main.js"></script>
</body>
</html>
