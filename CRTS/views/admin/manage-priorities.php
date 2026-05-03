<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

if (!isAdmin()) { redirect('?page=admin/login'); }

$priorities = getPriorities();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Priorities - <?php echo SITE_NAME; ?></title>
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
                <h2><i class="bi bi-flag"></i> Manage Priorities</h2>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead><tr><th>ID</th><th>Name</th><th>Level</th><th>Color</th><th>Description</th></tr></thead>
                            <tbody>
                                <?php foreach ($priorities as $p): ?>
                                <tr>
                                    <td><?php echo $p['priority_id']; ?></td>
                                    <td><span class="badge" style="background: <?php echo $p['color']; ?>; color: white;"><?php echo $p['priority_name']; ?></span></td>
                                    <td><?php echo $p['priority_level']; ?></td>
                                    <td><span style="display: inline-block; width: 20px; height: 20px; background: <?php echo $p['color']; ?>; border-radius: 3px;"></span></td>
                                    <td><?php echo $p['description'] ?? '-'; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
    <script src="../../assets/js/main.js"></script>
</body>
</html>
