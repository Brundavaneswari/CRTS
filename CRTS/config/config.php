<?php
/**
 * Application Configuration
 * Complaint Registration and Tracking System (CRTS)
 */

// Site Configuration
define('SITE_NAME', 'CRTS');
define('SITE_TITLE', 'Complaint Registration & Tracking System');
define('SITE_URL', 'http://localhost/CRTMS');

// Session Configuration
define('SESSION_LIFETIME', 86400); // 24 hours
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
session_start();

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Error Reporting (Disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Auto-load Classes
spl_autoload_register(function ($class) {
    $paths = [
        'models/',
        'controllers/'
    ];
    
    foreach ($paths as $path) {
        $file = __DIR__ . '/../' . $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Helper Functions
function redirect($url) {
    // Check if it's already a full URL
    if (strpos($url, 'http://') === 0 || strpos($url, 'https://') === 0) {
        header("Location: " . $url);
    } else {
        // Use relative path for local development
        header("Location: " . $url);
    }
    exit();
}

function redirectBack() {
    $referer = $_SERVER['HTTP_REFERER'] ?? '/CRTMS/views/';
    redirect($referer);
}

function currentUrl() {
    return 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

function authCheck() {
    return isset($_SESSION['user_id']) || isset($_SESSION['admin_id']) || isset($_SESSION['staff_id']);
}

function isUser() {
    return isset($_SESSION['user_id']) && $_SESSION['user_type'] === 'user';
}

function isAdmin() {
    return isset($_SESSION['admin_id']) && $_SESSION['user_type'] === 'admin';
}

function isStaff() {
    return isset($_SESSION['staff_id']) && $_SESSION['user_type'] === 'staff';
}

function isLoggedIn() {
    return authCheck();
}

function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function generateId($prefix, $table, $column, $db) {
    $result = $db->selectOne("SELECT MAX(CAST(SUBSTRING({$column}, LENGTH('{$prefix}') + 1) AS UNSIGNED)) as max_id FROM {$table}");
    $nextId = ($result && $result['max_id']) ? $result['max_id'] + 1 : 1;
    return $prefix . str_pad($nextId, 5, '0', STR_PAD_LEFT);
}

function formatDate($date, $format = 'Y-m-d') {
    return date($format, strtotime($date));
}

function formatDateTime($date, $format = 'Y-m-d H:i:s') {
    return date($format, strtotime($date));
}

function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if ($diff < 60) return $diff . ' seconds ago';
    if ($diff < 3600) return floor($diff / 60) . ' minutes ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    
    return date('M j, Y', $timestamp);
}

function showToast($message, $type = 'info') {
    $_SESSION['toast'] = [
        'message' => $message,
        'type' => $type
    ];
}

function getToast() {
    if (isset($_SESSION['toast'])) {
        $toast = $_SESSION['toast'];
        unset($_SESSION['toast']);
        return $toast;
    }
    return null;
}
