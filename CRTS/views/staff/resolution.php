<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

if (!isStaff()) { redirect('?page=staff/login'); }

$staffId = $_SESSION['staff_id'];
$complaintId = $_GET['id'] ?? '';
$complaint = getComplaintById($complaintId);

if (!$complaint || $complaint['assigned_staff_id'] !== $staffId) {
    showToast('Complaint not found', 'error');
    redirect('?page=staff/assigned-complaints');
}

// Handle resolution submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $notes = sanitize($_POST['notes']);
    
    updateComplaintStatus($complaintId, 'STS006', $staffId, 'staff', $notes);
    
    createNotification($complaint['user_id'], 'user', 'Complaint Resolved', "Your complaint {$complaintId} has been resolved.", 'success', '?page=user/complaint-details&id=' . $complaintId);

    $staffMember = getStaffById($staffId);
    $staffName = $staffMember ? $staffMember['first_name'] . ' ' . $staffMember['last_name'] : 'Staff';
    notifyAdmins(
        'Complaint Resolved',
        "Complaint {$complaintId} has been resolved by {$staffName}.",
        'success',
        '?page=admin/all-complaints'
    );
    
    showToast('Complaint resolved successfully', 'success');
    redirect('?page=staff/assigned-complaints');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Resolution - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=20260408_2">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
    <div class="wrapper">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        <div class="main-content">
            <div class="container-fluid">
            <?php include __DIR__ . '/../includes/header.php'; ?>
            <div class="content-header">
                <h2><i class="bi bi-check-circle"></i> Resolve Complaint</h2>
            </div>
            <div class="card">
                <div class="card-body">
                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label">Complaint: <?php echo $complaint['complaint_id']; ?></label>
                            <p><?php echo htmlspecialchars($complaint['title']); ?></p>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Resolution Notes</label>
                            <textarea name="notes" class="form-control" rows="5" placeholder="Describe how the issue was resolved..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-success"><i class="bi bi-check-circle"></i> Mark as Resolved</button>
                    </form>
                </div>
            </div>
            </div>
        </div>
    </div>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="../../assets/js/main.js"></script>
</body>
</html>
