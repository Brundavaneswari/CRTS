<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

// Check if admin is logged in
if (!isAdmin()) {
    redirect('?page=admin/login');
}

$adminId = $_SESSION['admin_id'];
$admin = getAdminById($adminId);

// Get filters
$filters = [
    'status' => $_GET['status'] ?? '',
    'category' => $_GET['category'] ?? '',
    'priority' => $_GET['priority'] ?? '',
    'search' => $_GET['search'] ?? ''
];

// Pagination
$page = (int)($_GET['page_num'] ?? 1);
$perPage = 10;
$total = countComplaints($filters);
$pagination = paginate($total, $page, $perPage);

// Get complaints
$complaints = getAllComplaints($filters, $perPage, $pagination['offset']);

// Get filter options
$categories = getCategories();
$priorities = getPriorities();
$statuses = getAllStatus();
$staff = getStaffMembers();

// Handle GET delete (fallback link)
if (isset($_GET['delete']) && isAdmin()) {
    $complaintId = sanitize($_GET['delete']);
    
    $result = deleteComplaint($complaintId, $adminId);
    
    $_SESSION['toast'] = $result;
    redirect('?page=admin/all-complaints');
}

// Handle delete complaint (AJAX POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    header('Content-Type: application/json');
    
    // Simplified nonce check - use timestamp
    if (!isset($_POST['complaint_id']) || !isset($_POST['nonce'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid request']);
        exit;
    }
    
    $complaintId = sanitize($_POST['complaint_id']);
    
    $result = deleteComplaint($complaintId, $adminId);
    
    echo json_encode($result);
    exit;
}

// Handle assign to staff
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign_staff'])) {
    $complaintId = sanitize($_POST['complaint_id']);
    $staffId = sanitize($_POST['staff_id']);
    
    try {
        assignComplaintToStaff($complaintId, $staffId, $adminId);
        
        // Notify staff (wrapped in try-catch to handle database errors)
        try {
            createNotification(
                $staffId,
                'staff',
                'New Complaint Assigned',
                "Complaint {$complaintId} has been assigned to you.",
                'info',
                '?page=staff/assigned-complaints'
            );
        } catch (Exception $e) {
            // Log error but continue - notification is not critical
            error_log("Notification creation failed: " . $e->getMessage());
        }
        
        $_SESSION['toast'] = ['message' => 'Complaint assigned successfully', 'type' => 'success'];
    } catch (Exception $e) {
        $_SESSION['toast'] = ['message' => 'Failed to assign complaint: ' . $e->getMessage(), 'type' => 'error'];
    }
    
    redirect('?page=admin/all-complaints');
}

// Get all complaints data for view modal (we'll load details via JS)
$allComplaintsData = [];
foreach ($complaints as $c) {
    $allComplaintsData[$c['complaint_id']] = $c;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Complaints - <?php echo SITE_NAME; ?></title>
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
        
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 0;
            min-height: 100vh;
        }
        
        .content-header {
            padding: 1.5rem 2rem;
            margin-bottom: 0;
            border-bottom: none;
        }
        
        .card {
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            background: var(--card-bg);
            border: none;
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
        
        .detail-label {
            font-weight: 600;
            color: var(--text-secondary);
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        
        .detail-value {
            color: var(--text-primary);
            margin-bottom: 16px;
        }

        .filter-form {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .filter-search {
            position: relative;
            flex: 0 0 320px;
            max-width: 320px;
        }

        .filter-search .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            pointer-events: none;
            display: flex;
            align-items: center;
        }

        .filter-search .form-control {
            padding-left: 42px;
            height: 46px;
            border-radius: 12px;
        }

        .filter-form .btn,
        .filter-form select {
            height: 46px;
            border-radius: 12px;
        }

        .filter-form select {
            width: 170px;
            flex: 0 0 170px;
        }
        
        @media (max-width: 1024px) {
            .main-content {
                margin-left: 0;
            }
        }

        @media (max-width: 768px) {
            .filter-form {
                align-items: stretch;
            }

            .filter-search {
                flex: 1 1 100%;
                max-width: 100%;
            }

            .filter-form .btn,
            .filter-form select {
                width: 100%;
                flex: 1 1 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid">
        <!-- Header -->
        <?php include __DIR__ . '/../includes/header.php'; ?>
        
        <div style="padding: 0 2rem 2rem;">
            
            <div class="content-header d-flex justify-content-between align-items-center">
                <h2><i class="bi bi-file-earmark-text"></i> All Complaints</h2>
                <a href="?page=admin/reports" class="btn btn-success">
                    <i class="bi bi-download"></i> Export Report
                </a>
            </div>
            
            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="filter-form">
                        <input type="hidden" name="page" value="admin/all-complaints">
                        
                        <div class="filter-search">
                            <span class="search-icon">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Search complaints..." 
                                   value="<?php echo htmlspecialchars($filters['search']); ?>"> 
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Search
                        </button>

                        <?php if (!empty($filters['search']) || !empty($filters['status']) || !empty($filters['category']) || !empty($filters['priority'])): ?>
                        <a href="?page=admin/all-complaints" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle"></i> Clear
                        </a>
                        <?php endif; ?>
                        
                        <select name="status" class="form-control" onchange="this.form.submit()">
                            <option value="">All Status</option>
                            <?php foreach ($statuses as $s): ?>
                            <option value="<?php echo $s['status_id']; ?>" <?php echo $filters['status'] === $s['status_id'] ? 'selected' : ''; ?>>
                                <?php echo $s['status_name']; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        
                        <select name="category" class="form-control" onchange="this.form.submit()">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['category_id']; ?>" <?php echo $filters['category'] === $cat['category_id'] ? 'selected' : ''; ?>>
                                <?php echo $cat['category_name']; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        
                        <select name="priority" class="form-control" onchange="this.form.submit()">
                            <option value="">All Priorities</option>
                            <?php foreach ($priorities as $p): ?>
                            <option value="<?php echo $p['priority_id']; ?>" <?php echo $filters['priority'] === $p['priority_id'] ? 'selected' : ''; ?>>
                                <?php echo $p['priority_name']; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </div>
            </div>
            
            <!-- Complaints Table -->
            <div class="card">
                <div class="card-body">
                    <?php if (empty($complaints)): ?>
                        <div class="empty-state text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 48px; color: #94a3b8;"></i>
                            <h5 class="mt-3">No Complaints Found</h5>
                            <p class="text-muted">No complaints match your filters.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table data-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>User</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Priority</th>
                                        <th>Assigned To</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($complaints as $complaint): ?>
                                    <tr>
                                        <td><strong>#<?php echo $complaint['complaint_id']; ?></strong></td>
                                        <td>
                                            <div><?php echo $complaint['user_first_name'] . ' ' . $complaint['user_last_name']; ?></div>
                                            <small class="text-muted"><?php echo $complaint['user_email']; ?></small>
                                        </td>
                                        <td><?php echo htmlspecialchars($complaint['title']); ?></td>
                                        <td><?php echo $complaint['category_name']; ?></td>
                                        <td>
                                            <span class="badge" style="background: <?php echo $complaint['priority_color']; ?>20; color: <?php echo $complaint['priority_color']; ?>;">
                                                <?php echo $complaint['priority_name']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($complaint['assigned_staff_id']): ?>
                                                <?php echo $complaint['staff_first_name'] . ' ' . $complaint['staff_last_name']; ?>
                                            <?php else: ?>
                                                <span class="text-muted">Not Assigned</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="status-badge" style="background: <?php echo $complaint['status_color']; ?>20; color: <?php echo $complaint['status_color']; ?>;">
                                                <?php echo $complaint['status_name']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo formatDate($complaint['created_at']); ?></td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" 
                                                        data-bs-target="#assignModal<?php echo $complaint['complaint_id']; ?>"
                                                        title="Assign to Staff">
                                                    <i class="bi bi-person-plus"></i>
                                                </button>
                                                <button class="btn btn-sm btn-info" title="View" 
                                                        onclick="viewComplaint('<?php echo $complaint['complaint_id']; ?>')">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <button type="button"
                                                   class="btn btn-sm btn-danger admin-delete-btn" title="Delete"
                                                   data-complaint-id="<?php echo $complaint['complaint_id']; ?>"
                                                   data-complaint-title="<?php echo htmlspecialchars($complaint['title']); ?>"
                                                   onclick="return openComplaintDeletePopup(this);">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                            
                                            <!-- Assign Modal -->
                                            <div class="modal fade" id="assignModal<?php echo $complaint['complaint_id']; ?>" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content" style="background: var(--card-bg);">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Assign to Staff</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <form method="POST">
                                                            <div class="modal-body">
                                                                <input type="hidden" name="complaint_id" value="<?php echo $complaint['complaint_id']; ?>">
                                                                <input type="hidden" name="assign_staff" value="1">
                                                                <div class="form-group">
                                                                    <label class="form-label">Select Staff</label>
                                                                    <select name="staff_id" class="form-control" required>
                                                                        <option value="">Select Staff</option>
                                                                        <?php foreach ($staff as $s): ?>
                                                                        <option value="<?php echo $s['staff_id']; ?>">
                                                                            <?php echo $s['first_name'] . ' ' . $s['last_name'] . ' - ' . $s['department']; ?>
                                                                        </option>
                                                                        <?php endforeach; ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-primary">Assign</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <?php if ($pagination['totalPages'] > 1): ?>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="text-muted">Showing <?php echo $pagination['offset'] + 1; ?> to <?php echo min($pagination['offset'] + $perPage, $total); ?> of <?php echo $total; ?></div>
                            <ul class="pagination">
                                <?php for ($i = 1; $i <= $pagination['totalPages']; $i++): ?>
                                <li class="<?php echo $i === $page ? 'active' : ''; ?>">
                                    <a href="?page=admin/all-complaints&page_num=<?php echo $i; ?>"><?php echo $i; ?></a>
                                </li>
                                <?php endfor; ?>
                            </ul>
                        </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        </div>
    </div>

    <!-- View Complaint Details Modal -->
    <div class="modal fade" id="viewComplaintModal" tabindex="-1" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="background: var(--card-bg);">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-file-earmark-text me-2"></i>
                        Complaint Details <span id="viewComplaintId"></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-label">User</div>
                            <div class="detail-value" id="viewUser"></div>
                            
                            <div class="detail-label">Category</div>
                            <div class="detail-value" id="viewCategory"></div>
                            
                            <div class="detail-label">Priority</div>
                            <div class="detail-value" id="viewPriority"></div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Assigned To</div>
                            <div class="detail-value" id="viewAssignedTo"></div>
                            
                            <div class="detail-label">Status</div>
                            <div class="detail-value" id="viewStatus"></div>
                            
                            <div class="detail-label">Created Date</div>
                            <div class="detail-value" id="viewCreatedAt"></div>
                        </div>
                    </div>
                    
                    <hr style="border-color: var(--border-color);">
                    
                    <div class="detail-label">Title</div>
                    <div class="detail-value h5" id="viewTitle"></div>
                    
                    <div class="detail-label">Description</div>
                    <div class="detail-value" id="viewDescription" style="white-space: pre-wrap;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Store complaint data as JSON for JavaScript -->
    <script>
        var complaintsData = <?php echo json_encode($allComplaintsData); ?>;
        
        function viewComplaint(complaintId) {
            var complaint = complaintsData[complaintId];
            if (!complaint) {
                alert('Complaint not found');
                return;
            }
            
            // Populate modal
            document.getElementById('viewComplaintId').textContent = '#' + complaint.complaint_id;
            document.getElementById('viewUser').innerHTML = complaint.user_first_name + ' ' + complaint.user_last_name + '<br><small class="text-muted">' + complaint.user_email + '</small>';
            document.getElementById('viewCategory').textContent = complaint.category_name || 'N/A';
            document.getElementById('viewPriority').innerHTML = '<span class="badge" style="background: ' + complaint.priority_color + '20; color: ' + complaint.priority_color + ';">' + complaint.priority_name + '</span>';
            document.getElementById('viewAssignedTo').textContent = complaint.staff_first_name ? (complaint.staff_first_name + ' ' + complaint.staff_last_name) : 'Not Assigned';
            document.getElementById('viewStatus').innerHTML = '<span class="badge" style="background: ' + complaint.status_color + '20; color: ' + complaint.status_color + ';">' + complaint.status_name + '</span>';
            document.getElementById('viewCreatedAt').textContent = complaint.created_at ? new Date(complaint.created_at).toLocaleDateString() : 'N/A';
            document.getElementById('viewTitle').textContent = complaint.title;
            document.getElementById('viewDescription').textContent = complaint.description;
            
            // Show modal
            var modal = new bootstrap.Modal(document.getElementById('viewComplaintModal'));
            modal.show();
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/main.js?v=20260406_3"></script>
    <script>
    function openComplaintDeletePopup(button) {
        var complaintId = button.getAttribute('data-complaint-id') || '';
        var complaintTitle = button.getAttribute('data-complaint-title') || 'No complaint details available';

        function performDelete() {
            var formData = new FormData();
            formData.append('action', 'delete');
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
                    window.location.reload();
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
