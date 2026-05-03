<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

if (!isAdmin()) { redirect('?page=admin/login'); }

$stats = getDashboardStats();
$monthly = getMonthlyComplaints();
$category = getComplaintsByCategory();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports - <?php echo SITE_NAME; ?></title>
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
                <h2><i class="bi bi-bar-chart"></i> Reports & Analytics</h2>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header"><h4>Complaints by Status</h4></div>
                        <div class="card-body">
                            <div class="mb-2"><div class="d-flex justify-content-between"><span>Pending</span><span><?php echo $stats['pending']; ?></span></div><div class="progress"><div class="progress-bar" style="width: <?php echo $stats['total'] ? ($stats['pending']/$stats['total']*100):0; ?>%; background: #ffc107;"></div></div></div>
                            <div class="mb-2"><div class="d-flex justify-content-between"><span>In Progress</span><span><?php echo $stats['in_progress']; ?></span></div><div class="progress"><div class="progress-bar" style="width: <?php echo $stats['total'] ? ($stats['in_progress']/$stats['total']*100):0; ?>%; background: #007bff;"></div></div></div>
                            <div class="mb-2"><div class="d-flex justify-content-between"><span>Resolved</span><span><?php echo $stats['resolved']; ?></span></div><div class="progress"><div class="progress-bar" style="width: <?php echo $stats['total'] ? ($stats['resolved']/$stats['total']*100):0; ?>%; background: #28a745;"></div></div></div>
                            <div><div class="d-flex justify-content-between"><span>Rejected</span><span><?php echo $stats['rejected']; ?></span></div><div class="progress"><div class="progress-bar" style="width: <?php echo $stats['total'] ? ($stats['rejected']/$stats['total']*100):0; ?>%; background: #dc3545;"></div></div></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header"><h4>Complaints by Category</h4></div>
                        <div class="card-body">
                            <?php foreach ($category as $c): ?>
                            <div class="mb-2">
                                <div class="d-flex justify-content-between"><span><?php echo $c['category_name']; ?></span><span><?php echo $c['count']; ?></span></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
    <script src="../../assets/js/main.js"></script>
</body>
</html>
