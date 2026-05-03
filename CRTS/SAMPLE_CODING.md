# SAMPLE CODING OF CRTS

Concise code reference for the Complaint Registration and Tracking System.

---

## 1. Project Entry Point & Routing (index.php)

```php
<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'config/functions.php';

$page = $_GET['page'] ?? 'home';
$publicPages = ['home','user/login','user/register','user/forgot-password','admin/login','staff/login'];

if (!in_array($page, $publicPages) && !authCheck()) {
    redirect('?page=home');
}

switch ($page) {
    case 'home':              include 'views/home.php'; break;
    case 'user/login':        include 'views/user/login.php'; break;
    case 'user/register':     include 'views/user/register.php'; break;
    case 'user/dashboard':    include 'views/user/dashboard.php'; break;
    case 'admin/dashboard':   include 'views/admin/dashboard.php'; break;
    case 'staff/dashboard':   include 'views/staff/dashboard.php'; break;
    default:                  include 'views/home.php'; break;
}
?>
```

---

## 2. Configuration & Helpers (config/config.php)

```php
<?php
define('SITE_NAME', 'CRTS');
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
session_start();
date_default_timezone_set('Asia/Kolkata');

function redirect($url) { header("Location: " . $url); exit(); }
function authCheck() {
    return isset($_SESSION['user_id']) || isset($_SESSION['admin_id']) || isset($_SESSION['staff_id']);
}
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}
function generateId($prefix, $table, $column, $db) {
    $result = $db->selectOne("SELECT MAX(CAST(SUBSTRING({$column}, LENGTH('{$prefix}') + 1) AS UNSIGNED)) as max_id FROM {$table}");
    $nextId = ($result && $result['max_id']) ? $result['max_id'] + 1 : 1;
    return $prefix . str_pad($nextId, 5, '0', STR_PAD_LEFT);
}
?>
```

---

## 3. Database Layer (config/database.php)

```php
<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'crts_db';
    private $username = 'root';
    private $password = '';
    private $conn = null;

    public function __construct() {
        $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        $this->conn = new PDO($dsn, $this->username, $this->password, $options);
    }

    public function query($sql, $params = []) {
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
    public function select($sql, $params = []) { return $this->query($sql, $params)->fetchAll(); }
    public function selectOne($sql, $params = []) { return $this->query($sql, $params)->fetch(); }

    public function insert($table, $data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        $this->query($sql, $data);
        return $this->conn->lastInsertId();
    }

    public function update($table, $data, $where, $whereParams = []) {
        $set = [];
        foreach (array_keys($data) as $key) { $set[] = "{$key} = :{$key}"; }
        $sql = "UPDATE {$table} SET " . implode(', ', $set) . " WHERE {$where}";
        $this->query($sql, array_merge($data, $whereParams));
        return true;
    }
}
$db = new Database();
?>
```

---

## 4. Core Business Logic (config/functions.php)

```php
<?php
require_once __DIR__ . '/database.php';

function getUserById($userId) {
    global $db;
    return $db->selectOne("SELECT * FROM users WHERE user_id = ?", [$userId]);
}

function getStaffById($staffId) {
    global $db;
    return $db->selectOne("SELECT * FROM staff WHERE staff_id = ?", [$staffId]);
}

function getCategories($activeOnly = true) {
    global $db;
    $sql = "SELECT * FROM complaint_categories";
    if ($activeOnly) $sql .= " WHERE status = 'active'";
    $sql .= " ORDER BY category_name";
    return $db->select($sql);
}

function getComplaintById($complaintId) {
    global $db;
    return $db->selectOne(
        "SELECT c.*, u.first_name as user_first_name, u.last_name as user_last_name,
         cat.category_name, p.priority_name, p.color as priority_color,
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

function createComplaint($data) {
    global $db;
    $complaintId = generateId('CMP', 'complaints', 'complaint_id', $db);
    $data['complaint_id'] = $complaintId;
    $data['status_id'] = 'STS001';
    $db->insert('complaints', $data);

    $updateId = generateId('UPD', 'complaint_updates', 'update_id', $db);
    $db->insert('complaint_updates', [
        'update_id' => $updateId, 'complaint_id' => $complaintId,
        'status_from' => null, 'status_to' => 'STS001',
        'updated_by' => $data['user_id'], 'user_type' => 'user',
        'notes' => 'Complaint submitted'
    ]);
    return $complaintId;
}

function updateComplaintStatus($complaintId, $newStatusId, $updatedBy, $userType, $notes = '') {
    global $db;
    $complaint = getComplaintById($complaintId);
    if (!$complaint) return false;
    $oldStatusId = $complaint['status_id'];

    $db->update('complaints', ['status_id' => $newStatusId], 'complaint_id = :id', ['id' => $complaintId]);
    if ($newStatusId === 'STS006') {
        $db->update('complaints', ['resolved_date' => date('Y-m-d H:i:s')], 'complaint_id = :id', ['id' => $complaintId]);
    }

    $updateId = generateId('UPD', 'complaint_updates', 'update_id', $db);
    $db->insert('complaint_updates', [
        'update_id' => $updateId, 'complaint_id' => $complaintId,
        'status_from' => $oldStatusId, 'status_to' => $newStatusId,
        'updated_by' => $updatedBy, 'user_type' => $userType, 'notes' => $notes
    ]);
    return true;
}

function assignComplaintToStaff($complaintId, $staffId, $adminId) {
    global $db;
    $db->update('complaints',
        ['assigned_staff_id' => $staffId, 'status_id' => 'STS003'],
        'complaint_id = :id', ['id' => $complaintId]);

    $updateId = generateId('UPD', 'complaint_updates', 'update_id', $db);
    $staff = getStaffById($staffId);
    $db->insert('complaint_updates', [
        'update_id' => $updateId, 'complaint_id' => $complaintId,
        'status_from' => 'STS002', 'status_to' => 'STS003',
        'updated_by' => $adminId, 'user_type' => 'admin',
        'notes' => 'Assigned to ' . $staff['first_name'] . ' ' . $staff['last_name']
    ]);
    return true;
}

function createNotification($userId, $userType, $title, $message, $type = 'info', $link = null) {
    global $db;
    try {
        $notificationId = generateId('NOT', 'notifications', 'notification_id', $db);
        $db->insert('notifications', [
            'notification_id' => $notificationId, 'user_id' => $userId, 'user_type' => $userType,
            'title' => $title, 'message' => $message, 'type' => $type, 'link' => $link
        ]);
        return true;
    } catch (Exception $e) {
        error_log('Notification error: ' . $e->getMessage());
        return false;
    }
}

function getDashboardStats($userId = null, $userType = null) {
    global $db;
    if ($userType === 'user' && $userId) {
        $r = $db->selectOne("SELECT COUNT(*) as total,
            SUM(CASE WHEN status_id = 'STS001' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status_id = 'STS004' THEN 1 ELSE 0 END) as in_progress,
            SUM(CASE WHEN status_id = 'STS006' THEN 1 ELSE 0 END) as resolved
            FROM complaints WHERE user_id = ?", [$userId]);
        return ['total'=>$r['total']??0,'pending'=>$r['pending']??0,'in_progress'=>$r['in_progress']??0,'resolved'=>$r['resolved']??0];
    } else {
        $r = $db->selectOne("SELECT COUNT(*) as total,
            SUM(CASE WHEN status_id = 'STS001' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status_id = 'STS004' THEN 1 ELSE 0 END) as in_progress,
            SUM(CASE WHEN status_id = 'STS006' THEN 1 ELSE 0 END) as resolved
            FROM complaints");
        return ['total'=>$r['total']??0,'pending'=>$r['pending']??0,'in_progress'=>$r['in_progress']??0,'resolved'=>$r['resolved']??0];
    }
}
?>
```

---

## 5. User Registration (views/user/register.php)

```php
<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $errors = [];
    if ($password !== $confirm_password) $errors[] = "Passwords do not match";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters";

    $existing = $db->selectOne("SELECT * FROM users WHERE email = ?", [$email]);
    if ($existing) $errors[] = "Email already registered";

    $existingUsername = $db->selectOne("SELECT * FROM users WHERE username = ?", [$username]);
    if ($existingUsername) $errors[] = "Username already taken";

    if (empty($errors)) {
        $userId = generateId('USR', 'users', 'user_id', $db);
        $db->insert('users', [
            'user_id' => $userId, 'first_name' => $first_name, 'last_name' => $last_name,
            'email' => $email, 'phone' => $phone, 'address' => $address,
            'username' => $username, 'password' => password_hash($password, PASSWORD_BCRYPT), 'status' => 'active'
        ]);
        showToast('Registration successful! Please login.', 'success');
        redirect('?page=user/login');
    } else {
        foreach ($errors as $error) showToast($error, 'error');
    }
}
?>
```

---

## 6. User Login (views/user/login.php)

```php
<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    $user = $db->selectOne("SELECT * FROM users WHERE email = ? AND status = 'active'", [$email]);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['user_type'] = 'user';
        $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
        showToast('Welcome back, ' . $user['first_name'], 'success');
        redirect('?page=user/dashboard');
    } else {
        showToast('Invalid email or password', 'error');
    }
}
?>
```

---

## 7. Complaint Registration (views/user/register-complaint.php)

```php
<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

if (!isUser()) redirect('?page=user/login');
$categories = getCategories();
$priorities = getPriorities();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = sanitize($_POST['category_id']);
    $priority_id = sanitize($_POST['priority_id']);
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $location = sanitize($_POST['location']);

    $errors = [];
    if (empty($category_id)) $errors[] = "Please select a category";
    if (empty($title)) $errors[] = "Please enter a title";
    if (empty($description)) $errors[] = "Please enter a description";

    if (empty($errors)) {
        $complaintId = createComplaint([
            'user_id' => $_SESSION['user_id'], 'category_id' => $category_id,
            'priority_id' => $priority_id, 'title' => $title,
            'description' => $description, 'location' => $location
        ]);

        createNotification($_SESSION['user_id'], 'user', 'Complaint Submitted',
            "Your complaint has been submitted. Complaint ID: {$complaintId}", 'success',
            '?page=user/complaint-details&id=' . $complaintId);

        notifyAdmins('New Complaint Submitted',
            "Complaint {$complaintId} submitted by {$_SESSION['user_name']}.",
            'info', '?page=admin/all-complaints');

        showToast('Complaint submitted! ID: ' . $complaintId, 'success');
        redirect('?page=user/my-complaints');
    }
}
?>
```

---

## 8. Admin Dashboard (views/admin/dashboard.php)

```php
<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

if (!isAdmin()) redirect('?page=admin/login');

$stats = getDashboardStats();
$recentComplaints = getAllComplaints([], 10);
?>

<table class="table">
    <thead>
        <tr><th>ID</th><th>User</th><th>Title</th><th>Status</th><th>Date</th><th>Action</th></tr>
    </thead>
    <tbody>
    <?php foreach ($recentComplaints as $c): ?>
        <tr>
            <td>#<?php echo $c['complaint_id']; ?></td>
            <td><?php echo $c['user_first_name'] . ' ' . $c['user_last_name']; ?></td>
            <td><?php echo htmlspecialchars($c['title']); ?></td>
            <td>
                <span class="badge" style="background:<?php echo $c['status_color']; ?>20;color:<?php echo $c['status_color']; ?>">
                    <?php echo $c['status_name']; ?>
                </span>
            </td>
            <td><?php echo date('Y-m-d', strtotime($c['created_at'])); ?></td>
            <td>
                <a href="?page=admin/all-complaints&view=<?php echo $c['complaint_id']; ?>" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
```

---

## 9. Database Schema (database/schema.sql)

```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id VARCHAR(20) UNIQUE NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE complaints (
    id INT PRIMARY KEY AUTO_INCREMENT,
    complaint_id VARCHAR(20) UNIQUE NOT NULL,
    user_id VARCHAR(20) NOT NULL,
    category_id VARCHAR(20) NOT NULL,
    priority_id VARCHAR(20) NOT NULL,
    assigned_staff_id VARCHAR(20),
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    location VARCHAR(255),
    status_id VARCHAR(20) DEFAULT 'STS001',
    resolved_date TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE complaint_updates (
    id INT PRIMARY KEY AUTO_INCREMENT,
    update_id VARCHAR(20) UNIQUE NOT NULL,
    complaint_id VARCHAR(20) NOT NULL,
    status_from VARCHAR(20),
    status_to VARCHAR(20) NOT NULL,
    updated_by VARCHAR(20) NOT NULL,
    user_type ENUM('user','admin','staff') NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    notification_id VARCHAR(20) UNIQUE NOT NULL,
    user_id VARCHAR(20) NOT NULL,
    user_type ENUM('user','admin','staff') NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('info','success','warning','error') DEFAULT 'info',
    link VARCHAR(500),
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

