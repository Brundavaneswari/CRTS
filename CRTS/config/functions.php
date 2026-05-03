<?php
/**
 * Helper Functions
 * Complaint Registration and Tracking System (CRTS)
 */

require_once __DIR__ . '/database.php';

// Get Setting Value
function getSetting($key, $default = null) {
    global $db;
    $result = $db->selectOne("SELECT setting_value FROM system_settings WHERE setting_key = ?", [$key]);
    return $result ? $result['setting_value'] : $default;
}

// Update Setting
function updateSetting($key, $value) {
    global $db;
    $db->update('system_settings', ['setting_value' => $value], 'setting_key = :key', ['key' => $key]);
}

// Get All Settings
function getAllSettings() {
    global $db;
    $results = $db->select("SELECT * FROM system_settings");
    $settings = [];
    foreach ($results as $row) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    return $settings;
}

// Password Hashing
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

// Password Verification
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Get User by ID
function getUserById($userId) {
    global $db;
    return $db->selectOne("SELECT * FROM users WHERE user_id = ?", [$userId]);
}

// Get Admin by ID
function getAdminById($adminId) {
    global $db;
    return $db->selectOne("SELECT * FROM admins WHERE admin_id = ?", [$adminId]);
}

// Get Admins
function getAdmins($activeOnly = true) {
    global $db;
    $sql = "SELECT * FROM admins";
    if ($activeOnly) {
        $sql .= " WHERE status = 'active'";
    }
    $sql .= " ORDER BY first_name";
    return $db->select($sql);
}

// Get Staff by ID
function getStaffById($staffId) {
    global $db;
    return $db->selectOne("SELECT * FROM staff WHERE staff_id = ?", [$staffId]);
}

// Get Complaint by ID
function getComplaintById($complaintId) {
    global $db;
    return $db->selectOne("SELECT c.*, 
        u.first_name as user_first_name, u.last_name as user_last_name, u.email as user_email,
        cat.category_name,
        p.priority_name, p.color as priority_color,
        s.first_name as staff_first_name, s.last_name as staff_last_name,
        cs.status_name, cs.status_color
        FROM complaints c
        LEFT JOIN users u ON c.user_id = u.user_id
        LEFT JOIN complaint_categories cat ON c.category_id = cat.category_id
        LEFT JOIN priority_levels p ON c.priority_id = p.priority_id
        LEFT JOIN staff s ON c.assigned_staff_id = s.staff_id
        LEFT JOIN complaint_status cs ON c.status_id = cs.status_id
        WHERE c.complaint_id = ?", [$complaintId]);
}

// Get All Categories
function getCategories($activeOnly = true) {
    global $db;
    $sql = "SELECT * FROM complaint_categories";
    if ($activeOnly) {
        $sql .= " WHERE status = 'active'";
    }
    $sql .= " ORDER BY category_name";
    return $db->select($sql);
}

// Get Category by ID
function getCategoryById($categoryId) {
    global $db;
    return $db->selectOne("SELECT * FROM complaint_categories WHERE category_id = ?", [$categoryId]);
}

// Get All Priorities
function getPriorities() {
    global $db;
    return $db->select("SELECT * FROM priority_levels ORDER BY priority_level DESC");
}

// Get Priority by ID
function getPriorityById($priorityId) {
    global $db;
    return $db->selectOne("SELECT * FROM priority_levels WHERE priority_id = ?", [$priorityId]);
}

// Get All Status
function getAllStatus() {
    global $db;
    return $db->select("SELECT * FROM complaint_status ORDER BY order_num");
}

// Get Status by ID
function getStatusById($statusId) {
    global $db;
    return $db->selectOne("SELECT * FROM complaint_status WHERE status_id = ?", [$statusId]);
}

// Get Staff Members
function getStaffMembers($activeOnly = true) {
    global $db;
    $sql = "SELECT * FROM staff";
    if ($activeOnly) {
        $sql .= " WHERE status = 'active'";
    }
    $sql .= " ORDER BY first_name";
    return $db->select($sql);
}

// Get Complaint Updates
function getComplaintUpdates($complaintId) {
    global $db;
    return $db->select("SELECT cu.*, 
        CASE 
            WHEN cu.user_type = 'user' THEN CONCAT(u.first_name, ' ', u.last_name)
            WHEN cu.user_type = 'admin' THEN CONCAT(a.first_name, ' ', a.last_name)
            WHEN cu.user_type = 'staff' THEN CONCAT(s.first_name, ' ', s.last_name)
        END as updated_by_name
        FROM complaint_updates cu
        LEFT JOIN users u ON cu.updated_by = u.user_id AND cu.user_type = 'user'
        LEFT JOIN admins a ON cu.updated_by = a.admin_id AND cu.user_type = 'admin'
        LEFT JOIN staff s ON cu.updated_by = s.staff_id AND cu.user_type = 'staff'
        WHERE cu.complaint_id = ?
        ORDER BY cu.created_at DESC", [$complaintId]);
}

// Create Notification
function createNotification($userId, $userType, $title, $message, $type = 'info', $link = null) {
    global $db;
    try {
        $notificationId = generateId('NOT', 'notifications', 'notification_id', $db);
        $db->insert('notifications', [
            'notification_id' => $notificationId,
            'user_id' => $userId,
            'user_type' => $userType,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'link' => $link
        ]);
        return true;
    } catch (Exception $e) {
        error_log('Notification insert failed for ' . $userType . ' ' . $userId . ': ' . $e->getMessage());
        return false;
    }
}

function notifyAdmins($title, $message, $type = 'info', $link = null, $excludeAdminId = null) {
    $admins = getAdmins(true);
    foreach ($admins as $admin) {
        if ($excludeAdminId && $admin['admin_id'] === $excludeAdminId) {
            continue;
        }

        createNotification(
            $admin['admin_id'],
            'admin',
            $title,
            $message,
            $type,
            $link
        );
    }
}

// Get Notifications
function getNotifications($userId, $userType, $limit = 20) {
    global $db;
    return $db->select("SELECT * FROM notifications 
        WHERE user_id = ? AND user_type = ? 
        ORDER BY created_at DESC LIMIT ?", [$userId, $userType, $limit]);
}

// Get Unread Notifications Count
function getUnreadNotificationsCount($userId, $userType) {
    global $db;
    $result = $db->selectOne("SELECT COUNT(*) as count FROM notifications 
        WHERE user_id = ? AND user_type = ? AND is_read = 0", [$userId, $userType]);
    return $result ? $result['count'] : 0;
}

// Mark Notification as Read
function markNotificationAsRead($notificationId) {
    global $db;
    $db->update('notifications', ['is_read' => 1], 'notification_id = :id', ['id' => $notificationId]);
}

// Create Complaint
function createComplaint($data) {
    global $db;
    $complaintId = generateId('CMP', 'complaints', 'complaint_id', $db);
    
    $data['complaint_id'] = $complaintId;
    $data['status_id'] = 'STS001'; // Pending
    
    $db->insert('complaints', $data);
    
    // Create initial complaint update
    $updateId = generateId('UPD', 'complaint_updates', 'update_id', $db);
    $db->insert('complaint_updates', [
        'update_id' => $updateId,
        'complaint_id' => $complaintId,
        'status_from' => null,
        'status_to' => 'STS001',
        'updated_by' => $data['user_id'],
        'user_type' => 'user',
        'notes' => 'Complaint submitted'
    ]);
    
    return $complaintId;
}

// Update Complaint Status
function updateComplaintStatus($complaintId, $newStatusId, $updatedBy, $userType, $notes = '') {
    global $db;
    
    // Get current status
    $complaint = getComplaintById($complaintId);
    if (!$complaint) return false;
    
    $oldStatusId = $complaint['status_id'];
    
    // Update complaint
    $db->update('complaints', 
        ['status_id' => $newStatusId],
        'complaint_id = :id',
        ['id' => $complaintId]
    );
    
    // If resolved, set resolved date
    if ($newStatusId === 'STS006') {
        $db->update('complaints',
            ['resolved_date' => date('Y-m-d H:i:s')],
            'complaint_id = :id',
            ['id' => $complaintId]
        );
    }
    
    // Create complaint update record
    $updateId = generateId('UPD', 'complaint_updates', 'update_id', $db);
    $db->insert('complaint_updates', [
        'update_id' => $updateId,
        'complaint_id' => $complaintId,
        'status_from' => $oldStatusId,
        'status_to' => $newStatusId,
        'updated_by' => $updatedBy,
        'user_type' => $userType,
        'notes' => $notes
    ]);
    
    return true;
}

// Assign Complaint to Staff
function assignComplaintToStaff($complaintId, $staffId, $adminId) {
    global $db;
    
    $db->update('complaints',
        ['assigned_staff_id' => $staffId, 'status_id' => 'STS003'],
        'complaint_id = :id',
        ['id' => $complaintId]
    );
    
    // Create update record
    $updateId = generateId('UPD', 'complaint_updates', 'update_id', $db);
    $staff = getStaffById($staffId);
    $db->insert('complaint_updates', [
        'update_id' => $updateId,
        'complaint_id' => $complaintId,
        'status_from' => 'STS002',
        'status_to' => 'STS003',
        'updated_by' => $adminId,
        'user_type' => 'admin',
        'notes' => 'Assigned to ' . $staff['first_name'] . ' ' . $staff['last_name']
    ]);
    
    return true;
}

// Submit Feedback
function submitFeedback($complaintId, $userId, $rating, $feedbackText) {
    global $db;
    $feedbackId = generateId('FDB', 'feedback', 'feedback_id', $db);
    
    $db->insert('feedback', [
        'feedback_id' => $feedbackId,
        'complaint_id' => $complaintId,
        'user_id' => $userId,
        'rating' => $rating,
        'feedback_text' => $feedbackText
    ]);

    $complaint = getComplaintById($complaintId);
    $user = getUserById($userId);

    if ($complaint && !empty($complaint['assigned_staff_id']) && $user) {
        $submittedBy = trim($user['first_name'] . ' ' . $user['last_name']);
        createNotification(
            $complaint['assigned_staff_id'],
            'staff',
            'New Feedback Received',
            "User {$submittedBy} submitted feedback for complaint {$complaintId}. Rating: {$rating}/5.",
            'info',
            '?page=staff/complaint-details&id=' . urlencode($complaintId)
        );
    }
    
    return $feedbackId;
}

// Get User Complaints
function getUserComplaints($userId, $limit = null, $status = null, $search = null) {
    global $db;
    
    $sql = "SELECT c.*, cat.category_name, p.priority_name, p.color as priority_color, 
            s.first_name as staff_first_name, s.last_name as staff_last_name,
            cs.status_name, cs.status_color
            FROM complaints c
            LEFT JOIN complaint_categories cat ON c.category_id = cat.category_id
            LEFT JOIN priority_levels p ON c.priority_id = p.priority_id
            LEFT JOIN staff s ON c.assigned_staff_id = s.staff_id
            LEFT JOIN complaint_status cs ON c.status_id = cs.status_id
            WHERE c.user_id = ?";
    
    $params = [$userId];
    
    if ($status) {
        $sql .= " AND c.status_id = ?";
        $params[] = $status;
    }

    if ($search !== null && $search !== '') {
        $sql .= " AND (
            c.complaint_id LIKE ?
            OR c.title LIKE ?
            OR c.description LIKE ?
            OR c.location LIKE ?
            OR cat.category_name LIKE ?
        )";
        $searchTerm = '%' . $search . '%';
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }
    
    $sql .= " ORDER BY c.created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT ?";
        $params[] = $limit;
    }
    
    return $db->select($sql, $params);
}

// Get All Complaints (Admin/Staff)
function getAllComplaints($filters = [], $limit = null, $offset = 0) {
    global $db;
    
    $sql = "SELECT c.*, u.first_name as user_first_name, u.last_name as user_last_name, u.email as user_email, u.phone as user_phone,
            cat.category_name, p.priority_name, p.color as priority_color,
            s.first_name as staff_first_name, s.last_name as staff_last_name,
            cs.status_name, cs.status_color
            FROM complaints c
            LEFT JOIN users u ON c.user_id = u.user_id
            LEFT JOIN complaint_categories cat ON c.category_id = cat.category_id
            LEFT JOIN priority_levels p ON c.priority_id = p.priority_id
            LEFT JOIN staff s ON c.assigned_staff_id = s.staff_id
            LEFT JOIN complaint_status cs ON c.status_id = cs.status_id
            WHERE 1=1";
    
    $params = [];
    
    if (!empty($filters['status'])) {
        $sql .= " AND c.status_id = ?";
        $params[] = $filters['status'];
    }
    
    if (!empty($filters['category'])) {
        $sql .= " AND c.category_id = ?";
        $params[] = $filters['category'];
    }
    
    if (!empty($filters['priority'])) {
        $sql .= " AND c.priority_id = ?";
        $params[] = $filters['priority'];
    }
    
    if (!empty($filters['staff'])) {
        $sql .= " AND c.assigned_staff_id = ?";
        $params[] = $filters['staff'];
    }
    
    if (!empty($filters['date_from'])) {
        $sql .= " AND DATE(c.created_at) >= ?";
        $params[] = $filters['date_from'];
    }
    
    if (!empty($filters['date_to'])) {
        $sql .= " AND DATE(c.created_at) <= ?";
        $params[] = $filters['date_to'];
    }
    
    if (!empty($filters['search'])) {
        $sql .= " AND (
            c.complaint_id LIKE ?
            OR c.title LIKE ?
            OR c.description LIKE ?
            OR u.first_name LIKE ?
            OR u.last_name LIKE ?
            OR CONCAT(COALESCE(u.first_name, ''), ' ', COALESCE(u.last_name, '')) LIKE ?
        )";
        $searchTerm = '%' . $filters['search'] . '%';
        $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm]);
    }
    
    $sql .= " ORDER BY c.created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
    }
    
    return $db->select($sql, $params);
}

// Get Dashboard Statistics
function getDashboardStats($userId = null, $userType = null) {
    global $db;
    
    $stats = [];
    
    if ($userType === 'user' && $userId) {
        // User dashboard stats
        $result = $db->selectOne("SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status_id = 'STS001' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status_id = 'STS002' THEN 1 ELSE 0 END) as under_review,
            SUM(CASE WHEN status_id = 'STS003' THEN 1 ELSE 0 END) as assigned,
            SUM(CASE WHEN status_id = 'STS004' THEN 1 ELSE 0 END) as in_progress,
            SUM(CASE WHEN status_id = 'STS006' THEN 1 ELSE 0 END) as resolved,
            SUM(CASE WHEN status_id = 'STS007' THEN 1 ELSE 0 END) as rejected
            FROM complaints WHERE user_id = ?", [$userId]);
        
        $stats = [
            'total' => $result['total'] ?? 0,
            'pending' => $result['pending'] ?? 0,
            'under_review' => $result['under_review'] ?? 0,
            'assigned' => $result['assigned'] ?? 0,
            'in_progress' => $result['in_progress'] ?? 0,
            'resolved' => $result['resolved'] ?? 0,
            'rejected' => $result['rejected'] ?? 0
        ];
    } elseif ($userType === 'staff' && $userId) {
        // Staff dashboard stats
        $result = $db->selectOne("SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status_id = 'STS003' THEN 1 ELSE 0 END) as assigned,
            SUM(CASE WHEN status_id = 'STS004' THEN 1 ELSE 0 END) as in_progress,
            SUM(CASE WHEN status_id = 'STS006' THEN 1 ELSE 0 END) as completed
            FROM complaints WHERE assigned_staff_id = ?", [$userId]);
        
        $stats = [
            'total' => $result['total'] ?? 0,
            'assigned' => $result['assigned'] ?? 0,
            'in_progress' => $result['in_progress'] ?? 0,
            'completed' => $result['completed'] ?? 0
        ];
    } else {
        // Admin dashboard stats
        $result = $db->selectOne("SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status_id = 'STS001' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status_id = 'STS002' THEN 1 ELSE 0 END) as under_review,
            SUM(CASE WHEN status_id = 'STS003' THEN 1 ELSE 0 END) as assigned,
            SUM(CASE WHEN status_id = 'STS004' THEN 1 ELSE 0 END) as in_progress,
            SUM(CASE WHEN status_id = 'STS006' THEN 1 ELSE 0 END) as resolved,
            SUM(CASE WHEN status_id = 'STS007' THEN 1 ELSE 0 END) as rejected
            FROM complaints");
        
        $stats = [
            'total' => $result['total'] ?? 0,
            'pending' => $result['pending'] ?? 0,
            'under_review' => $result['under_review'] ?? 0,
            'assigned' => $result['assigned'] ?? 0,
            'in_progress' => $result['in_progress'] ?? 0,
            'resolved' => $result['resolved'] ?? 0,
            'rejected' => $result['rejected'] ?? 0
        ];
    }
    
    return $stats;
}

// Get Monthly Complaints (for charts)
function getMonthlyComplaints($year = null) {
    global $db;
    $year = $year ?? date('Y');
    
    return $db->select("SELECT 
        MONTH(created_at) as month,
        COUNT(*) as count
        FROM complaints
        WHERE YEAR(created_at) = ?
        GROUP BY MONTH(created_at)
        ORDER BY month", [$year]);
}

// Get Complaints by Category (for pie chart)
function getComplaintsByCategory() {
    global $db;
    
    return $db->select("SELECT 
        cat.category_name,
        COUNT(c.id) as count
        FROM complaints c
        LEFT JOIN complaint_categories cat ON c.category_id = cat.category_id
        GROUP BY c.category_id
        ORDER BY count DESC");
}

// Count Total Records
function countComplaints($filters = []) {
    global $db;
    
    $sql = "SELECT COUNT(*) as total
            FROM complaints c
            LEFT JOIN users u ON c.user_id = u.user_id
            WHERE 1=1";
    $params = [];
    
    if (!empty($filters['status'])) {
        $sql .= " AND c.status_id = ?";
        $params[] = $filters['status'];
    }
    
    if (!empty($filters['category'])) {
        $sql .= " AND c.category_id = ?";
        $params[] = $filters['category'];
    }

    if (!empty($filters['priority'])) {
        $sql .= " AND c.priority_id = ?";
        $params[] = $filters['priority'];
    }
    
    if (!empty($filters['user_id'])) {
        $sql .= " AND c.user_id = ?";
        $params[] = $filters['user_id'];
    }
    
    if (!empty($filters['staff_id'])) {
        $sql .= " AND c.assigned_staff_id = ?";
        $params[] = $filters['staff_id'];
    }

    if (!empty($filters['staff'])) {
        $sql .= " AND c.assigned_staff_id = ?";
        $params[] = $filters['staff'];
    }

    if (!empty($filters['date_from'])) {
        $sql .= " AND DATE(c.created_at) >= ?";
        $params[] = $filters['date_from'];
    }

    if (!empty($filters['date_to'])) {
        $sql .= " AND DATE(c.created_at) <= ?";
        $params[] = $filters['date_to'];
    }

    if (!empty($filters['search'])) {
        $sql .= " AND (
            c.complaint_id LIKE ?
            OR c.title LIKE ?
            OR c.description LIKE ?
            OR u.first_name LIKE ?
            OR u.last_name LIKE ?
            OR CONCAT(COALESCE(u.first_name, ''), ' ', COALESCE(u.last_name, '')) LIKE ?
        )";
        $searchTerm = '%' . $filters['search'] . '%';
        $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm]);
    }
    
    $result = $db->selectOne($sql, $params);
    return $result ? $result['total'] : 0;
}

// Pagination
function paginate($total, $page, $perPage = 10) {
    $totalPages = ceil($total / $perPage);
    $page = max(1, min($page, $totalPages));
    $offset = ($page - 1) * $perPage;
    
    return [
        'page' => $page,
        'perPage' => $perPage,
        'total' => $total,
        'totalPages' => $totalPages,
        'offset' => $offset
    ];
}

// Export to CSV
function exportToCSV($data, $filename) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    
    // Add header row
    if (!empty($data)) {
        fputcsv($output, array_keys($data[0]));
        
        // Add data rows
        foreach ($data as $row) {
            fputcsv($output, $row);
        }
    }
    
    fclose($output);
    exit;
}

// **NEW** Delete Complaint (User only - can only delete own complaints)
function userDeleteComplaint($complaintId, $userId) {
    global $db;
    
    try {
        // Verify user exists
        $user = getUserById($userId);
        if (!$user) {
            throw new Exception('User not authorized');
        }
        
        // Verify complaint exists and belongs to user
        $complaint = getComplaintById($complaintId);
        if (!$complaint || $complaint['user_id'] !== $userId) {
            throw new Exception('Complaint not found or not authorized');
        }
        
        // Use same deletion logic as admin but with user validation
        $db->beginTransaction();
        
        // Delete feedback
        $db->query("DELETE FROM feedback WHERE complaint_id = ?", [$complaintId]);
        
        // Delete notifications related to this complaint
        $db->query("DELETE FROM notifications WHERE message LIKE ?", ['%' . $complaintId . '%']);
        
        // Delete complaint updates
        $db->query("DELETE FROM complaint_updates WHERE complaint_id = ?", [$complaintId]);
        
        // Delete main complaint
        $db->query("DELETE FROM complaints WHERE complaint_id = ?", [$complaintId]);
        
        $db->commit();
        
        return ['success' => true, 'message' => 'Complaint deleted successfully'];
        
    } catch (Exception $e) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        error_log('User delete complaint error: ' . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to delete complaint: ' . $e->getMessage()];
    }
}

// Delete Complaint (Admin only)
function deleteComplaint($complaintId, $adminId) {
    global $db;
    
    try {
        // Verify admin exists (basic auth check)
        $admin = getAdminById($adminId);
        if (!$admin) {
            throw new Exception('Admin not authorized');
        }
        
        // Verify complaint exists
        $complaint = getComplaintById($complaintId);
        if (!$complaint) {
            throw new Exception('Complaint not found');
        }
        
        $db->beginTransaction();
        
        // Delete related records first (if foreign keys allow)
        // Delete feedback
        $db->query("DELETE FROM feedback WHERE complaint_id = ?", [$complaintId]);
        
        // Delete notifications related to this complaint
        $db->query("DELETE FROM notifications WHERE message LIKE ?", ['%' . $complaintId . '%']);
        
        // Delete complaint updates
        $db->query("DELETE FROM complaint_updates WHERE complaint_id = ?", [$complaintId]);
        
        // Delete main complaint
        $db->query("DELETE FROM complaints WHERE complaint_id = ?", [$complaintId]);
        
        $db->commit();
        
        return ['success' => true, 'message' => 'Complaint deleted successfully'];
        
    } catch (Exception $e) {
        $db->rollBack();
        error_log('Delete complaint error: ' . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to delete complaint: ' . $e->getMessage()];
    }
}

// Delete User (Admin only)
function deleteUser($userId, $adminId) {
    global $db;
    
    try {
        // Verify admin exists
        $admin = getAdminById($adminId);
        if (!$admin) {
            throw new Exception('Admin not authorized');
        }
        
        // Verify user exists and is not admin
        $user = getUserById($userId);
        if (!$user || $user['user_id'] === $adminId) {
            throw new Exception('Cannot delete this user');
        }
        
        $db->beginTransaction();
        
        // Delete user's complaints first
        $complaints = $db->select("SELECT complaint_id FROM complaints WHERE user_id = ?", [$userId]);
        foreach ($complaints as $complaint) {
            $db->query("DELETE FROM feedback WHERE complaint_id = ?", [$complaint['complaint_id']]);
            $db->query("DELETE FROM notifications WHERE message LIKE ?", ['%' . $complaint['complaint_id'] . '%']);
            $db->query("DELETE FROM complaint_updates WHERE complaint_id = ?", [$complaint['complaint_id']]);
        }
        $db->query("DELETE FROM complaints WHERE user_id = ?", [$userId]);
        
        // Delete notifications for this user
        $db->query("DELETE FROM notifications WHERE user_id = ?", [$userId]);
        
        // Delete user
        $db->query("DELETE FROM users WHERE user_id = ?", [$userId]);
        
        $db->commit();

        notifyAdmins(
            'User Deleted',
            "User {$user['first_name']} {$user['last_name']} ({$userId}) was deleted.",
            'warning'
        );
        
        return ['success' => true, 'message' => 'User deleted successfully'];
        
    } catch (Exception $e) {
        $db->rollBack();
        error_log('Delete user error: ' . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to delete user: ' . $e->getMessage()];
    }
}

// **NEW** Delete Complaint (Staff only - can only delete assigned complaints)
function staffDeleteComplaint($complaintId, $staffId) {
    global $db;
    
    try {
        // Verify staff exists
        $staff = getStaffById($staffId);
        if (!$staff) {
            throw new Exception('Staff not authorized');
        }
        
        // Verify complaint exists and is assigned to this staff
        $complaint = getComplaintById($complaintId);
        if (!$complaint || $complaint['assigned_staff_id'] !== $staffId) {
            throw new Exception('Complaint not found or not assigned to you');
        }
        
        $db->beginTransaction();
        
        // Delete feedback
        $db->query("DELETE FROM feedback WHERE complaint_id = ?", [$complaintId]);
        
        // Delete notifications
        $db->query("DELETE FROM notifications WHERE message LIKE ?", ['%' . $complaintId . '%']);
        
        // Delete complaint updates
        $db->query("DELETE FROM complaint_updates WHERE complaint_id = ?", [$complaintId]);
        
        // Delete main complaint
        $db->query("DELETE FROM complaints WHERE complaint_id = ?", [$complaintId]);
        
        $db->commit();
        
        return ['success' => true, 'message' => 'Complaint deleted successfully'];
        
    } catch (Exception $e) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        error_log('Staff delete complaint error: ' . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to delete complaint: ' . $e->getMessage()];
    }
}
?>
