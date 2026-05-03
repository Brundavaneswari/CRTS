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

// **AJAX USER DELETE HANDLER**
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_user_complaint') {
    header('Content-Type: application/json');
    
    if (!isset($_POST['complaint_id']) || !isset($_POST['nonce'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid request']);
        exit;
    }
    
    $complaintId = sanitize($_POST['complaint_id']);
    $result = userDeleteComplaint($complaintId, $userId);
    
    echo json_encode($result);
    exit;
}

// Get filter parameters
$status = $_GET['status'] ?? '';
$search = trim($_GET['search'] ?? '');

// Get complaints
$complaints = getUserComplaints($userId, null, $status, $search);
$notifications = getNotifications($userId, 'user', 5);
$unreadCount = getUnreadNotificationsCount($userId, 'user');
$allStatus = getAllStatus();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Complaints - <?php echo SITE_NAME; ?></title>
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
        
        .custom-card .card-body {
            padding: 24px;
        }
        
        .form-control, .form-select {
            background: var(--card-bg);
            border-color: var(--border-color);
            color: var(--text-primary);
        }
        
        .form-control:focus, .form-select:focus {
            background: var(--card-bg);
            color: var(--text-primary);
        }
        
        .table {
            color: var(--text-primary);
        }
        
        .table thead th {
            background: var(--border-color);
            color: var(--text-secondary);
            border-color: var(--border-color);
        }
        
        .table tbody td {
            border-color: var(--border-color);
        }
        
        .table tbody tr:hover {
            background: var(--border-color);
        }

        .filter-group {
            display: flex;
            flex-wrap: nowrap;
            gap: 16px;
            align-items: center;
            justify-content: space-between;
        }

        .search-box {
            position: relative;
            flex: 0 1 520px;
            max-width: 520px;
            min-width: 280px;
        }

        .search-box .form-control {
            padding-left: 44px;
            min-height: 48px;
            border-radius: 12px;
        }

        .search-box i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            font-size: 18px;
            pointer-events: none;
        }

        .filter-actions {
            display: flex;
            flex-wrap: nowrap;
            gap: 12px;
            align-items: center;
            flex: 0 0 auto;
        }

        .filter-actions .form-select {
            width: 220px;
            min-width: 220px;
            min-height: 48px;
            border-radius: 12px;
        }

        .filter-actions .btn {
            min-height: 48px;
            border-radius: 12px;
            white-space: nowrap;
        }
        
        @media (max-width: 1024px) {
            .main-wrapper {
                margin-left: 0;
            }

            .filter-group {
                flex-wrap: wrap;
            }

            .search-box,
            .filter-actions {
                flex: 1 1 100%;
            }

            .filter-actions {
                flex-wrap: wrap;
            }

            .filter-actions .form-select {
                flex: 1 1 220px;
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
                <h2><i class="bi bi-list-ul"></i> My Complaints</h2>
                <a href="?page=user/register-complaint" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> New Complaint
                </a>
            </div>
            
            <!-- Filters -->
            <div class="custom-card card mb-4">
                <div class="card-body">
                    <form method="GET" class="filter-group">
                        <input type="hidden" name="page" value="user/my-complaints">
                        <div class="search-box">
                            <i class="bi bi-search"></i>
                            <input type="text" name="search" class="form-control" placeholder="Search complaints..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="filter-actions">
                            <select name="status" class="form-select">
                                <option value="">All Status</option>
                                <?php foreach ($allStatus as $s): ?>
                                <option value="<?php echo $s['status_id']; ?>" <?php echo $status === $s['status_id'] ? 'selected' : ''; ?>>
                                    <?php echo $s['status_name']; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i> Search
                            </button>
                            <?php if ($search !== '' || $status !== ''): ?>
                            <a href="?page=user/my-complaints" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Clear
                            </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Complaints Table -->
            <div class="custom-card card">
                <div class="card-body">
                    <?php if (empty($complaints)): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-inbox text-muted" style="font-size: 48px;"></i>
                            <h3 class="mt-3">No Complaints Found</h3>
                            <p class="text-muted">You haven't submitted any complaints yet.</p>
                            <a href="?page=user/register-complaint" class="btn btn-primary">Submit Complaint</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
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
                                    <?php foreach ($complaints as $complaint): ?>
                                    <tr>
                                        <td><strong><?php echo $complaint['complaint_id']; ?></strong></td>
                                        <td>
                                            <div><?php echo htmlspecialchars($complaint['title']); ?></div>
                                            <?php if ($complaint['location']): ?>
                                            <small class="text-muted"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($complaint['location']); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $complaint['category_name']; ?></td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                <?php echo $complaint['priority_name']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="status-badge-custom" 
                                                  style="background: <?php echo $complaint['status_color']; ?>20; color: <?php echo $complaint['status_color']; ?>;">
                                                <?php echo $complaint['status_name']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div><?php echo formatDate($complaint['created_at']); ?></div>
                                            <small class="text-muted"><?php echo timeAgo($complaint['created_at']); ?></small>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="?page=user/complaint-details&id=<?php echo $complaint['complaint_id']; ?>" 
                                                   class="btn btn-sm btn-info" title="View Details">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <button class="btn btn-sm btn-danger user-delete-btn" 
                                                        data-complaint-id="<?php echo $complaint['complaint_id']; ?>"
                                                        data-complaint-title="<?php echo htmlspecialchars($complaint['title']); ?>"
                                                        onclick="return openComplaintDeletePopup(this);"
                                                        title="Delete Complaint">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                                <?php if ($complaint['status_id'] === 'STS006'): ?>
                                                <?php $feedback = $db->selectOne("SELECT * FROM feedback WHERE complaint_id = ?", [$complaint['complaint_id']]); ?>
                                                <?php if (!$feedback): ?>
                                                <a href="?page=user/feedback&id=<?php echo $complaint['complaint_id']; ?>" 
                                                   class="btn btn-sm btn-success" title="Give Feedback">
                                                    <i class="bi bi-star"></i>
                                                </a>
                                                <?php else: ?>
                                                <a href="?page=user/feedback&id=<?php echo $complaint['complaint_id']; ?>"
                                                   class="btn btn-sm btn-outline-success"
                                                   title="View Feedback">
                                                    <i class="bi bi-check-circle"></i>
                                                </a>
                                                <?php endif; ?>
                                                <?php endif; ?>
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
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/main.js?v=20260406_3"></script>
    <script>
    function openComplaintDeletePopup(button) {
        var complaintId = button.getAttribute('data-complaint-id') || '';
        var complaintTitle = button.getAttribute('data-complaint-title') || 'No complaint details available';
        var actionName = 'delete_user_complaint';

        function removeRow() {
            var row = button.closest('tr');
            if (row) {
                row.remove();
            }
        }

        function performDelete() {
            var formData = new FormData();
            formData.append('action', actionName);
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
                    removeRow();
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
