<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

if (!isAdmin()) { 
    redirect('?page=admin/login'); 
}

// Handle add staff form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $firstName = sanitize($_POST['first_name']);
    $lastName = sanitize($_POST['last_name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $department = sanitize($_POST['department']);
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    $role = sanitize($_POST['role']);
    
    // Check if email or username already exists
    $existing = $db->selectOne("SELECT * FROM staff WHERE email = ? OR username = ?", [$email, $username]);
    
    if ($existing) {
        showToast('Email or username already exists', 'error');
    } else {
        // Generate staff ID
        $staffId = generateId('STF', 'staff', 'staff_id', $db);
        
        // Insert staff
        $db->insert('staff', [
            'staff_id' => $staffId,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'phone' => $phone,
            'department' => $department,
            'username' => $username,
            'password' => hashPassword($password),
            'role' => $role,
            'status' => 'active'
        ]);

        notifyAdmins(
            'Staff Member Added',
            "Staff member {$firstName} {$lastName} ({$staffId}) was added.",
            'success'
        );
        
        showToast('Staff member added successfully!', 'success');
        redirect('?page=admin/manage-staff');
    }
}

// Handle delete staff
if (isset($_GET['delete'])) {
    $staffId = $_GET['delete'];
    $staffMember = $db->selectOne("SELECT first_name, last_name FROM staff WHERE staff_id = ?", [$staffId]);
    $db->delete('staff', 'staff_id = :id', ['id' => $staffId]);
    if ($staffMember) {
        notifyAdmins(
            'Staff Member Deleted',
            "Staff member {$staffMember['first_name']} {$staffMember['last_name']} ({$staffId}) was deleted.",
            'warning'
        );
    }
    showToast('Staff member deleted successfully!', 'success');
    redirect('?page=admin/manage-staff');
}

$staff = $db->select("SELECT * FROM staff ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Staff - <?php echo SITE_NAME; ?></title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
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
        
        .badge-active { background-color: #d1fae5; color: #065f46; }
        .badge-inactive { background-color: #f3f4f6; color: #6b7280; }
        .badge-on_leave { background-color: #fef3c7; color: #92400e; }
        
        .btn-primary {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            border: none;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #1d4ed8, #6d28d9);
        }
        
        @media (max-width: 1024px) {
            .main-content {
                margin-left: 0;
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
            <div class="content-header">
                <h2><i class="bi bi-person-badge"></i> Manage Staff</h2>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStaffModal">
                    <i class="bi bi-plus-lg"></i> Add Staff
                </button>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <?php if (empty($staff)): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-person-x" style="font-size: 48px; color: #94a3b8;"></i>
                            <h5 class="mt-3">No Staff Members</h5>
                            <p class="text-muted">Add staff members to get started</p>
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
                                        <th>Department</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th>Joined</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($staff as $s): 
                                        $staffStatus = isset($s['status']) ? $s['status'] : 'active';
                                    ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($s['staff_id']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($s['first_name'] . ' ' . $s['last_name']); ?></td>
                                        <td><?php echo htmlspecialchars($s['email']); ?></td>
                                        <td><?php echo !empty($s['phone']) ? htmlspecialchars($s['phone']) : '-'; ?></td>
                                        <td><?php echo !empty($s['department']) ? htmlspecialchars($s['department']) : '-'; ?></td>
                                        <td><span class="badge" style="background: #ede9fe; color: #5b21b6;"><?php echo ucfirst($s['role']); ?></span></td>
                                        <td><span class="badge badge-<?php echo $staffStatus; ?>"><?php echo ucfirst($staffStatus); ?></span></td>
                                        <td><?php echo !empty($s['created_at']) ? date('M d, Y', strtotime($s['created_at'])) : '-'; ?></td>
                                        <td>
                                            <a href="?page=admin/manage-staff&delete=<?php echo $s['staff_id']; ?>" 
                                               class="btn btn-sm btn-danger admin-staff-delete-btn"
                                               data-staff-id="<?php echo htmlspecialchars($s['staff_id']); ?>"
                                               data-staff-name="<?php echo htmlspecialchars($s['first_name'] . ' ' . $s['last_name']); ?>"
                                               onclick="return openStaffDeletePopup(this);">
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
    
    <!-- Add Staff Modal -->
    <div class="modal fade" id="addStaffModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="background: var(--card-bg);">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-person-plus"></i> Add New Staff</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add">
                        
                        <div class="form-group mb-3">
                            <label class="form-label">First Name</label>
                            <input type="text" name="first_name" class="form-control" required>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name" class="form-control" required>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control">
                        </div>
                        
                        <div class="form-group mb-3">
                            <label class="form-label">Department</label>
                            <input type="text" name="department" class="form-control" required>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-control" required>
                                <option value="staff">Staff</option>
                                <option value="technician">Technician</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Staff</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/main.js?v=20260406_4"></script>
    <script>
    function openStaffDeletePopup(button) {
        var deleteUrl = button.getAttribute('href');
        var staffId = button.getAttribute('data-staff-id') || 'Selected staff member';
        var staffName = button.getAttribute('data-staff-name') || 'No staff details available';
        var modalEl = document.getElementById('staffDeleteConfirmModal');

        if (!modalEl) {
            document.body.insertAdjacentHTML('beforeend',
                '<div class="modal fade" id="staffDeleteConfirmModal" tabindex="-1" aria-hidden="true">' +
                    '<div class="modal-dialog">' +
                        '<div class="modal-content">' +
                            '<div class="modal-header">' +
                                '<h5 class="modal-title text-danger"><i class="bi bi-trash me-2"></i>Confirm Delete</h5>' +
                                '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>' +
                            '</div>' +
                            '<div class="modal-body">' +
                                '<p>Are you sure you want to delete this staff member?</p>' +
                                '<div class="alert alert-warning">' +
                                    '<strong id="staffDeleteModalId"></strong><br>' +
                                    '<small id="staffDeleteModalName"></small>' +
                                '</div>' +
                                '<p class="text-danger mb-0"><small>This action cannot be undone.</small></p>' +
                            '</div>' +
                            '<div class="modal-footer">' +
                                '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>' +
                                '<button type="button" class="btn btn-danger" id="staffDeleteConfirmBtn">Delete Staff</button>' +
                            '</div>' +
                        '</div>' +
                    '</div>' +
                '</div>'
            );
            modalEl = document.getElementById('staffDeleteConfirmModal');
        }

        document.getElementById('staffDeleteModalId').textContent = 'Staff #' + staffId;
        document.getElementById('staffDeleteModalName').textContent = staffName;

        if (window.bootstrap && bootstrap.Modal) {
            var modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
            document.getElementById('staffDeleteConfirmBtn').onclick = function() {
                modalInstance.hide();
                window.location.href = deleteUrl;
            };
            modalInstance.show();
            return false;
        }

        if (window.confirm('Are you sure you want to delete staff #' + staffId + '?\n\n' + staffName + '\n\nThis action cannot be undone.')) {
            window.location.href = deleteUrl;
        }
        return false;
    }
    </script>
    </div>
</body>
</html>
