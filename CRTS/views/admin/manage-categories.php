<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

if (!isAdmin()) { redirect('?page=admin/login'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = sanitize($_POST['action']);

    try {
        if ($action === 'add_category') {
            $categoryName = trim($_POST['category_name'] ?? '');
            $categoryDescription = trim($_POST['category_description'] ?? '');

            if ($categoryName === '') {
                showToast('Category name is required.', 'error');
            } else {
                $existingCategory = $db->selectOne(
                    "SELECT category_id FROM complaint_categories WHERE category_name = ?",
                    [$categoryName]
                );

                if ($existingCategory) {
                    showToast('A category with that name already exists.', 'error');
                } else {
                    $categoryId = generateId('CAT', 'complaint_categories', 'category_id', $db);
                    $db->query(
                        "INSERT INTO complaint_categories (category_id, category_name, category_description, status) VALUES (?, ?, ?, ?)",
                        [$categoryId, $categoryName, $categoryDescription !== '' ? $categoryDescription : null, 'active']
                    );
                    showToast('Category added successfully.', 'success');
                }
            }
        }

        if ($action === 'edit_category') {
            $categoryId = sanitize($_POST['category_id'] ?? '');
            $categoryName = trim($_POST['category_name'] ?? '');
            $categoryDescription = trim($_POST['category_description'] ?? '');
            $categoryStatus = sanitize($_POST['status'] ?? 'active');

            if ($categoryId === '' || $categoryName === '') {
                showToast('Category name is required.', 'error');
            } else {
                $existingCategory = $db->selectOne(
                    "SELECT category_id FROM complaint_categories WHERE category_name = ? AND category_id != ?",
                    [$categoryName, $categoryId]
                );

                if ($existingCategory) {
                    showToast('Another category with that name already exists.', 'error');
                } else {
                    $db->query(
                        "UPDATE complaint_categories SET category_name = ?, category_description = ?, status = ? WHERE category_id = ?",
                        [$categoryName, $categoryDescription !== '' ? $categoryDescription : null, $categoryStatus, $categoryId]
                    );
                    showToast('Category updated successfully.', 'success');
                }
            }
        }

        if ($action === 'delete_category') {
            $categoryId = sanitize($_POST['category_id'] ?? '');

            if ($categoryId === '') {
                showToast('Invalid category selected.', 'error');
            } else {
                $complaintCount = $db->selectOne(
                    "SELECT COUNT(*) AS count FROM complaints WHERE category_id = ?",
                    [$categoryId]
                );

                if (!empty($complaintCount['count'])) {
                    showToast('This category cannot be deleted because complaints are using it.', 'error');
                } else {
                    $db->query("DELETE FROM complaint_categories WHERE category_id = ?", [$categoryId]);
                    showToast('Category deleted successfully.', 'success');
                }
            }
        }
    } catch (Exception $e) {
        showToast('Unable to save category changes. Please try again.', 'error');
    }

    redirect('?page=admin/manage-categories');
}

$categories = getCategories(false);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Categories - <?php echo SITE_NAME; ?></title>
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
            <div class="content-header d-flex justify-content-between align-items-center">
                <h2><i class="bi bi-tags"></i> Manage Categories</h2>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                    <i class="bi bi-plus-lg"></i> Add Category
                </button>
            </div>
            <div class="card">
                <div class="card-body">
                    <?php if (empty($categories)): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-tags" style="font-size: 48px; color: #94a3b8;"></i>
                            <h5 class="mt-3">No Categories Found</h5>
                            <p class="text-muted">There are no categories yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categories as $c): 
                                        $catStatus = isset($c['status']) ? $c['status'] : 'active';
                                        if (!in_array($catStatus, ['active', 'inactive'])) {
                                            $catStatus = 'active';
                                        }
                                    ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($c['category_id']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($c['category_name']); ?></td>
                                        <td><?php echo !empty($c['category_description']) ? htmlspecialchars($c['category_description']) : '-'; ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo $catStatus; ?>">
                                                <?php echo ucfirst($catStatus); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <button type="button"
                                                        class="btn btn-sm btn-primary"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editCategoryModal<?php echo htmlspecialchars($c['category_id']); ?>">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button type="button"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return openCategoryDeletePopup(this);"
                                                        data-category-id="<?php echo htmlspecialchars($c['category_id']); ?>"
                                                        data-category-name="<?php echo htmlspecialchars($c['category_name']); ?>">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="editCategoryModal<?php echo htmlspecialchars($c['category_id']); ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Edit Category</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form method="POST">
                                                    <div class="modal-body">
                                                        <input type="hidden" name="action" value="edit_category">
                                                        <input type="hidden" name="category_id" value="<?php echo htmlspecialchars($c['category_id']); ?>">

                                                        <div class="mb-3">
                                                            <label class="form-label">Category Name</label>
                                                            <input type="text" name="category_name" class="form-control" value="<?php echo htmlspecialchars($c['category_name']); ?>" required>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label">Description</label>
                                                            <textarea name="category_description" class="form-control" rows="3"><?php echo htmlspecialchars($c['category_description'] ?? ''); ?></textarea>
                                                        </div>

                                                        <div class="mb-0">
                                                            <label class="form-label">Status</label>
                                                            <select name="status" class="form-select">
                                                                <option value="active" <?php echo $catStatus === 'active' ? 'selected' : ''; ?>>Active</option>
                                                                <option value="inactive" <?php echo $catStatus === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary">Save Changes</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-square me-2"></i>Add Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add_category">

                        <div class="mb-3">
                            <label class="form-label">Category Name</label>
                            <input type="text" name="category_name" class="form-control" required>
                        </div>

                        <div class="mb-0">
                            <label class="form-label">Description</label>
                            <textarea name="category_description" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger"><i class="bi bi-trash me-2"></i>Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this category?</p>
                    <div class="alert alert-warning">
                        <strong id="deleteCategoryId"></strong><br>
                        <small id="deleteCategoryName"></small>
                    </div>
                    <p class="text-danger mb-0"><small>This action cannot be undone.</small></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST" id="deleteCategoryForm" class="mb-0">
                        <input type="hidden" name="action" value="delete_category">
                        <input type="hidden" name="category_id" id="deleteCategoryInput">
                        <button type="submit" class="btn btn-danger">Delete Category</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php if (isset($_SESSION['toast'])): ?>
    <div id="toast-data" style="display: none;"><?php echo json_encode($_SESSION['toast']); ?></div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/main.js?v=20260406_5"></script>
    <script>
    function openCategoryDeletePopup(button) {
        var categoryId = button.getAttribute('data-category-id') || '';
        var categoryName = button.getAttribute('data-category-name') || 'No category details available';
        var modalEl = document.getElementById('deleteCategoryModal');

        document.getElementById('deleteCategoryId').textContent = 'Category #' + categoryId;
        document.getElementById('deleteCategoryName').textContent = categoryName;
        document.getElementById('deleteCategoryInput').value = categoryId;

        if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
            return false;
        }

        if (window.confirm('Are you sure you want to delete this category?\n\nCategory #' + categoryId + '\n' + categoryName)) {
            document.getElementById('deleteCategoryForm').submit();
        }
        return false;
    }
    </script>
    </div>
</body>
</html>
