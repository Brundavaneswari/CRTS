<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

if (!isStaff()) { redirect('?page=staff/login'); }

$staffId = $_SESSION['staff_id'];

// **AJAX STAFF DELETE HANDLER**
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_staff_complaint') {
    header('Content-Type: application/json');
    
    if (!isset($_POST['complaint_id']) || !isset($_POST['nonce'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid request']);
        exit;
    }
    
    $complaintId = sanitize($_POST['complaint_id']);
    $result = staffDeleteComplaint($complaintId, $staffId);
    
    echo json_encode($result);
    exit;
}

$complaints = getAllComplaints(['staff' => $staffId]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assigned Complaints - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
        
        .custom-card .card-body {
            padding: 0;
            background: var(--card-bg);
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead th {
            background: var(--border-color);
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 16px;
            border: none;
        }
        
        .table tbody td {
            padding: 16px;
            vertical-align: middle;
            color: var(--text-primary);
            border-bottom: 1px solid var(--border-color);
        }
        
        .table tbody tr:hover {
            background: var(--page-bg);
        }
        
        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-warning { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
        .badge-danger { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
        .badge-success { background: rgba(34, 197, 94, 0.1); color: #22c55e; }
        .badge-info { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        
        .empty-state i {
            font-size: 64px;
            color: var(--text-secondary);
            opacity: 0.5;
        }
        
        .empty-state h3 {
            margin-top: 16px;
            color: var(--text-secondary);
        }
        
        @media (max-width: 1024px) {
            .main-wrapper {
                margin-left: 0;
                padding: 1rem;
            }
        }
        
        @media (max-width: 768px) {
            .page-header h2 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <div class="main-wrapper">
        <div class="container-fluid">
            <?php include __DIR__ . '/../includes/header.php'; ?>
            
            <div class="page-header">
                <h2><i class="bi bi-list-ul"></i> Assigned Complaints</h2>
            </div>
            
            <div class="custom-card card">

                <div class="card-body">
                    <?php if (empty($complaints)): ?>
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <h3>No Assigned Complaints</h3>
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
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($complaints as $c): ?>
                                    <tr>
                                        <td><strong>#<?php echo $c['complaint_id']; ?></strong></td>
                                        <td><?php echo htmlspecialchars($c['title']); ?></td>
                                        <td><?php echo $c['category_name']; ?></td>
                                        <td>
                                            <?php 
                                            $priorityClass = 'info';
                                            if (stripos($c['priority_name'], 'High') !== false) $priorityClass = 'danger';
                                            elseif (stripos($c['priority_name'], 'Medium') !== false) $priorityClass = 'warning';
                                            ?>
                                            <span class="badge badge-<?php echo $priorityClass; ?>"><?php echo $c['priority_name']; ?></span>
                                        </td>
                                        <td>
                                            <span class="status-badge" style="background: <?php echo $c['status_color']; ?>20; color: <?php echo $c['status_color']; ?>;">
                                                <?php echo $c['status_name']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo formatDate($c['created_at']); ?></td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="?page=staff/complaint-details&id=<?php echo $c['complaint_id']; ?>" class="btn btn-sm btn-info" title="View Details">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="?page=staff/update-status&id=<?php echo $c['complaint_id']; ?>" class="btn btn-sm btn-primary">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <button class="btn btn-sm btn-danger staff-delete-btn" 
                                                        data-complaint-id="<?php echo $c['complaint_id']; ?>"
                                                        data-complaint-title="<?php echo htmlspecialchars($c['title']); ?>"
                                                        onclick="return openComplaintDeletePopup(this);"
                                                        title="Delete Complaint">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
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
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/main.js?v=20260406_3"></script>
    <script>
    function openComplaintDeletePopup(button) {
        var complaintId = button.getAttribute('data-complaint-id') || '';
        var complaintTitle = button.getAttribute('data-complaint-title') || 'No complaint details available';

        function performDelete() {
            var formData = new FormData();
            formData.append('action', 'delete_staff_complaint');
            formData.append('complaint_id', complaintId);
            formData.append('nonce', String(new Date().getTime()));

            fetch(window.location.href, {
                method: 'POST',
                body: formData
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                if (data.success) {
                    if (typeof showToast === 'function') {
                        showToast(data.message, 'success');
                    }
                    var row = button.closest('tr');
                    if (row) {
                        row.remove();
                    }
                } else if (typeof showToast === 'function') {
                    showToast(data.message || 'Delete failed', 'error');
                } else {
                    alert(data.message || 'Delete failed');
                }
            })
            .catch(function() {
                alert('An error occurred while deleting. Please try again.');
            });
        }

        if (window.bootstrap && bootstrap.Modal) {
            var modalEl = document.getElementById('sharedComplaintDeleteModal');
            if (!modalEl) {
                document.body.insertAdjacentHTML('beforeend',
                    '<div class="modal fade" id="sharedComplaintDeleteModal" tabindex="-1" aria-hidden="true">' +
                        '<div class="modal-dialog">' +
                            '<div class="modal-content">' +
                                '<div class="modal-header">' +
                                    '<h5 class="modal-title text-danger"><i class="bi bi-trash me-2"></i>Confirm Delete</h5>' +
                                    '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>' +
                                '</div>' +
                                '<div class="modal-body">' +
                                    '<p>Are you sure you want to delete this complaint?</p>' +
                                    '<div class="alert alert-warning">' +
                                        '<strong id="sharedDeleteComplaintId"></strong><br>' +
                                        '<small id="sharedDeleteComplaintTitle"></small>' +
                                    '</div>' +
                                    '<p class="text-danger mb-0"><small>This action cannot be undone.</small></p>' +
                                '</div>' +
                                '<div class="modal-footer">' +
                                    '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>' +
                                    '<button type="button" class="btn btn-danger" id="sharedDeleteComplaintConfirmBtn">Delete Complaint</button>' +
                                '</div>' +
                            '</div>' +
                        '</div>' +
                    '</div>'
                );
                modalEl = document.getElementById('sharedComplaintDeleteModal');
            }

            document.getElementById('sharedDeleteComplaintId').textContent = 'Complaint #' + complaintId;
            document.getElementById('sharedDeleteComplaintTitle').textContent = complaintTitle;
            var modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
            document.getElementById('sharedDeleteComplaintConfirmBtn').onclick = function() {
                modalInstance.hide();
                performDelete();
            };
            modalInstance.show();
            return false;
        }

        if (window.confirm('Are you sure you want to delete complaint #' + complaintId + '?\n\n' + complaintTitle + '\n\nThis action cannot be undone.')) {
            performDelete();
        }
        return false;
    }
    </script>
</body>
</html>
