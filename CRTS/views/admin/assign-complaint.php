<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

if (!isAdmin()) { redirect('?page=admin/login'); }

$adminId = $_SESSION['admin_id'];
$complaints = getAllComplaints(['status' => 'STS002']); // Pending review
$staff = getStaffMembers();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $complaintId = sanitize($_POST['complaint_id']);
    $staffId = sanitize($_POST['staff_id']);
    
    assignComplaintToStaff($complaintId, $staffId, $adminId);
    showToast('Complaint assigned successfully', 'success');
    redirect('?page=admin/assign-complaint');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assign Complaint - <?php echo SITE_NAME; ?></title>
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
                <h2><i class="bi bi-person-plus"></i> Assign Complaints</h2>
            </div>
            <div class="card">
                <div class="card-body">
                    <?php if (empty($complaints)): ?>
                        <div class="empty-state"><i class="bi bi-check-circle"></i><h3>No Pending Complaints</h3></div>
                    <?php else: ?>
                        <table class="table">
                            <thead><tr><th>ID</th><th>Title</th><th>Category</th><th>Priority</th><th>Action</th></tr></thead>
                            <tbody>
                                <?php foreach ($complaints as $c): ?>
                                <tr>
                                    <td><?php echo $c['complaint_id']; ?></td>
                                    <td><?php echo htmlspecialchars($c['title']); ?></td>
                                    <td><?php echo $c['category_name']; ?></td>
                                    <td><span class="badge badge-<?php echo strtolower($c['priority_name']); ?>"><?php echo $c['priority_name']; ?></span></td>
                                    <td>
                                        <form method="POST" class="d-flex gap-2">
                                            <input type="hidden" name="complaint_id" value="<?php echo $c['complaint_id']; ?>">
                                            <select name="staff_id" class="form-control" required>
                                                <option value="">Select Staff</option>
                                                <?php foreach ($staff as $s): ?>
                                                <option value="<?php echo $s['staff_id']; ?>"><?php echo $s['first_name'] . ' ' . $s['last_name']; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" class="btn btn-primary btn-sm">Assign</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        </div>
    </div>
    <script src="../../assets/js/main.js"></script>
</body>
</html>
