<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

if (!isAdmin()) { redirect('?page=admin/login'); }

$users = $db->select("SELECT * FROM users ORDER BY created_at DESC");

// Handle GET delete (admin only)
if (isset($_GET['delete']) && isAdmin()) {
    $adminId = $_SESSION['admin_id'];
    $userId = sanitize($_GET['delete']);
    
    $result = deleteUser($userId, $adminId);
    
    $_SESSION['toast'] = $result;
    redirect('?page=admin/manage-users');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users - <?php echo SITE_NAME; ?></title>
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
        
        .badge-active {
            background-color: #d1fae5 !important;
            color: #065f46 !important;
        }
        
        .badge-inactive {
            background-color: #f3f4f6 !important;
            color: #6b7280 !important;
        }
        
        .badge-suspended {
            background-color: #fee2e2 !important;
            color: #dc2626 !important;
        }
        
        @media (max-width: 1024px) {
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="container-fluid">
        <?php include __DIR__ . '/../includes/header.php'; ?>
        <div style="padding: 0 2rem 2rem;">
            <div class="content-header">
                <h2><i class="bi bi-people"></i> Manage Users</h2>
            </div>
            <div class="card">
                <div class="card-body">
                    <?php if (empty($users)): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-people" style="font-size: 48px; color: #94a3b8;"></i>
                            <h5 class="mt-3">No Users Found</h5>
                            <p class="text-muted">There are no registered users yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">

                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                    <th>Status</th>
                                        <th>Joined</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $u): 
                                        $userStatus = isset($u['status']) ? $u['status'] : 'active';
                                        $statusClass = 'badge-' . $userStatus;
                                        if (!in_array($userStatus, ['active', 'inactive', 'suspended'])) {
                                            $userStatus = 'active';
                                            $statusClass = 'badge-active';
                                        }
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($u['user_id']); ?></td>
                                        <td><?php echo htmlspecialchars($u['first_name'] . ' ' . $u['last_name']); ?></td>
                                        <td><?php echo htmlspecialchars($u['email']); ?></td>
                                        <td><?php echo !empty($u['phone']) ? htmlspecialchars($u['phone']) : '-'; ?></td>
                                        <td>
                                            <span class="badge <?php echo $statusClass; ?>">
                                                <?php echo ucfirst($userStatus); ?>
                                            </span>
                                        </td>
                                        <td><?php echo !empty($u['created_at']) ? date('M d, Y', strtotime($u['created_at'])) : '-'; ?></td>
                                        <td>
                                            <a href="?page=admin/manage-users&delete=<?php echo $u['user_id']; ?>" 
                                               class="btn btn-sm btn-danger admin-user-delete-btn"
                                               data-user-id="<?php echo htmlspecialchars($u['user_id']); ?>"
                                               data-user-name="<?php echo htmlspecialchars($u['first_name'] . ' ' . $u['last_name']); ?>"
                                               onclick="return openUserDeletePopup(this);"
                                               title="Delete User">
                                                <i class="bi bi-trash"></i>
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
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/main.js?v=20260406_4"></script>
    <script>
    function openUserDeletePopup(button) {
        var deleteUrl = button.getAttribute('href');
        var userId = button.getAttribute('data-user-id') || 'Selected user';
        var userName = button.getAttribute('data-user-name') || 'No user details available';
        var modalEl = document.getElementById('userDeleteConfirmModal');

        if (!modalEl) {
            document.body.insertAdjacentHTML('beforeend',
                '<div class="modal fade" id="userDeleteConfirmModal" tabindex="-1" aria-hidden="true">' +
                    '<div class="modal-dialog">' +
                        '<div class="modal-content">' +
                            '<div class="modal-header">' +
                                '<h5 class="modal-title text-danger"><i class="bi bi-trash me-2"></i>Confirm Delete</h5>' +
                                '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>' +
                            '</div>' +
                            '<div class="modal-body">' +
                                '<p>Are you sure you want to delete this user?</p>' +
                                '<div class="alert alert-warning">' +
                                    '<strong id="userDeleteModalId"></strong><br>' +
                                    '<small id="userDeleteModalName"></small>' +
                                '</div>' +
                                '<p class="text-danger mb-0"><small>This action cannot be undone.</small></p>' +
                            '</div>' +
                            '<div class="modal-footer">' +
                                '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>' +
                                '<button type="button" class="btn btn-danger" id="userDeleteConfirmBtn">Delete User</button>' +
                            '</div>' +
                        '</div>' +
                    '</div>' +
                '</div>'
            );
            modalEl = document.getElementById('userDeleteConfirmModal');
        }

        document.getElementById('userDeleteModalId').textContent = 'User #' + userId;
        document.getElementById('userDeleteModalName').textContent = userName;

        if (window.bootstrap && bootstrap.Modal) {
            var modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
            document.getElementById('userDeleteConfirmBtn').onclick = function() {
                modalInstance.hide();
                window.location.href = deleteUrl;
            };
            modalInstance.show();
            return false;
        }

        if (window.confirm('Are you sure you want to delete user #' + userId + '?\n\n' + userName + '\n\nThis action cannot be undone.')) {
            window.location.href = deleteUrl;
        }
        return false;
    }
    </script>
    </div>
</body>
</html>
