<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

if (!isStaff()) { redirect('?page=staff/login'); }

$staffId = $_SESSION['staff_id'];
$staff = getStaffById($staffId);
$complaintId = $_GET['id'] ?? '';
$statuses = getAllStatus();
$notifications = getNotifications($staffId, 'staff', 5);
$unreadCount = getUnreadNotificationsCount($staffId, 'staff');

if ($complaintId === '') {
    $complaintsToUpdate = getAllComplaints(['staff' => $staffId]);
} else {
    $complaint = getComplaintById($complaintId);

    if (!$complaint || $complaint['assigned_staff_id'] !== $staffId) {
        showToast('Complaint not found or not assigned to you', 'error');
        redirect('?page=staff/assigned-complaints');
    }
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $complaintId !== '') {
    $newStatusId = sanitize($_POST['status_id']);
    $notes = sanitize($_POST['notes']);
    $status = getStatusById($newStatusId);
    
    updateComplaintStatus($complaintId, $newStatusId, $staffId, 'staff', $notes);
    
    // Notify user
    createNotification(
        $complaint['user_id'],
        'user',
        'Complaint Status Updated',
        "Your complaint {$complaintId} status has been updated.",
        'info',
        '?page=user/complaint-details&id=' . $complaintId
    );

    $staffMember = getStaffById($staffId);
    $staffName = $staffMember ? $staffMember['first_name'] . ' ' . $staffMember['last_name'] : 'Staff';
    $statusName = $status ? $status['status_name'] : $newStatusId;

    notifyAdmins(
        'Complaint Status Updated',
        "Complaint {$complaintId} was updated to {$statusName} by {$staffName}.",
        'info',
        '?page=admin/all-complaints'
    );
    
    showToast('Status updated successfully', 'success');
    redirect('?page=staff/assigned-complaints');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Status - <?php echo SITE_NAME; ?></title>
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
            transition: background-color 0.3s, color 0.3s;
        }
        
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            background: var(--page-bg);
            transition: background-color 0.3s, margin-left 0.3s;
            padding: 2rem;
        }

        .page-body {
            padding-top: 24px;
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
        
        .page-header h2 i {
            color: #3b82f6;
        }
        
        .custom-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            background: var(--card-bg);
            transition: all 0.3s ease;
        }
        
        .custom-card:hover {
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.1);
        }
        
        .custom-card .card-header {
            background: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
            padding: 20px 24px;
            border-radius: 16px 16px 0 0 !important;
            transition: background-color 0.3s, border-color 0.3s;
        }
        
        .custom-card .card-header h4 {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0;
        }
        
        .custom-card .card-body {
            padding: 24px;
            background: var(--card-bg);
            transition: background-color 0.3s;
        }
        
        .form-label {
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }
        
        .form-control {
            border: 2px solid var(--border-color);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            background: var(--card-bg);
            color: var(--text-primary);
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
            outline: none;
        }
        
        select.form-control {
            cursor: pointer;
        }
        
        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .page-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-top: 24px;
            margin-bottom: 32px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--border-color);
        }

        .page-header-row .page-header {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
            flex: 1;
        }

        .table thead th {
            background: var(--border-color);
            color: var(--text-secondary);
            border: none;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        @media (max-width: 1024px) {
            .main-wrapper {
                margin-left: 0;
                padding: 1rem;
            }

            .page-header-row {
                margin-top: 16px;
            }
        }
        
        @media (max-width: 768px) {
            .page-header h2 {
                font-size: 22px;
            }

            .page-header-row {
                flex-direction: column;
                align-items: flex-start;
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

            <?php if ($complaintId === ''): ?>
            <div style="padding: 0 2rem 2rem;">
                <div class="page-header">
                    <h2><i class="bi bi-pencil"></i> Update Complaint Status</h2>
                    <p class="text-muted mb-0 mt-2">Select an assigned complaint to update its current status.</p>
                </div>

                <div class="custom-card card">
                    <div class="card-body">
                        <?php if (empty($complaintsToUpdate)): ?>
                            <div class="text-center py-5">
                                <i class="bi bi-inbox" style="font-size: 48px; color: #94a3b8;"></i>
                                <h5 class="mt-3">No Complaints Available</h5>
                                <p class="text-muted">Assigned complaints that can be updated will appear here.</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Title</th>
                                            <th>Category</th>
                                            <th>Priority</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($complaintsToUpdate as $item): ?>
                                        <tr>
                                            <td><strong>#<?php echo htmlspecialchars($item['complaint_id']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($item['title']); ?></td>
                                            <td><?php echo htmlspecialchars($item['category_name']); ?></td>
                                            <td><span class="badge" style="background: <?php echo $item['priority_color']; ?>20; color: <?php echo $item['priority_color']; ?>;"><?php echo htmlspecialchars($item['priority_name']); ?></span></td>
                                            <td><span class="badge" style="background: <?php echo $item['status_color']; ?>20; color: <?php echo $item['status_color']; ?>;"><?php echo htmlspecialchars($item['status_name']); ?></span></td>
                                            <td><?php echo formatDate($item['created_at']); ?></td>
                                            <td>
                                                <a href="?page=staff/complaint-details&id=<?php echo urlencode($item['complaint_id']); ?>" class="btn btn-sm btn-info" title="View Details">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="?page=staff/update-status&id=<?php echo urlencode($item['complaint_id']); ?>" class="btn btn-sm btn-primary" title="Update Status">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <!-- Page Header -->
            <div class="page-header-row">
                <div class="page-header">
                    <h2><i class="bi bi-pencil"></i> Update Complaint Status</h2>
                </div>
                <a href="?page=staff/update-status" class="btn btn-secondary shadow-sm">
                    <i class="bi bi-arrow-left me-2"></i>Back
                </a>
            </div>
            
            <div class="row page-body">
                <div class="col-lg-6 mb-4">
                    <div class="custom-card card">
                        <div class="card-header">
                            <h4><i class="bi bi-file-earmark-text me-2 text-primary"></i>Complaint Details</h4>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label text-muted small text-uppercase">Complaint ID</label>
                                <p class="fs-5 fw-bold mb-0">#<?php echo $complaint['complaint_id']; ?></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small text-uppercase">Title</label>
                                <p class="fs-5 mb-0"><?php echo htmlspecialchars($complaint['title']); ?></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small text-uppercase">Description</label>
                                <p class="mb-0"><?php echo htmlspecialchars($complaint['description']); ?></p>
                            </div>
                            <div class="mt-3">
                                <label class="form-label text-muted small text-uppercase">Current Status</label>
                                <br>
                                <span class="status-badge" style="background: <?php echo $complaint['status_color']; ?>20; color: <?php echo $complaint['status_color']; ?>;">
                                    <?php echo $complaint['status_name']; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6 mb-4">
                    <div class="custom-card card">
                        <div class="card-header">
                            <h4><i class="bi bi-pencil-square me-2 text-primary"></i>Update Status</h4>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">New Status</label>
                                    <select name="status_id" class="form-control" required>
                                        <?php foreach ($statuses as $s): ?>
                                        <option value="<?php echo $s['status_id']; ?>" <?php echo $s['status_id'] === $complaint['status_id'] ? 'selected' : ''; ?>>
                                            <?php echo $s['status_name']; ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Notes</label>
                                    <textarea name="notes" class="form-control" rows="4" placeholder="Add notes about the status change..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="bi bi-check-circle me-2"></i>Update Status
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/main.js"></script>
</body>
</html>
