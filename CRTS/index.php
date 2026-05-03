<?php
/**
 * Main Entry Point
 * Complaint Registration and Tracking System (CRTS)
 */

require_once 'config/config.php';
require_once 'config/database.php';
require_once 'config/functions.php';

// Get the requested page
$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'view';

// User authentication check for protected pages
$publicPages = [
    'home', 'user/login', 'user/register', 'user/forgot-password',
    'admin/login', 'staff/login', 'home'
];

$isPublicPage = in_array($page, $publicPages);

// Redirect to login if not authenticated and trying to access protected page
if (!$isPublicPage && !authCheck()) {
    redirect('?page=home');
}

// Handle Actions
switch ($page) {
    // Home
    case 'home':
        include 'views/home.php';
        break;
    
    // User Authentication
    case 'user/login':
        include 'views/user/login.php';
        break;
    case 'user/register':
        include 'views/user/register.php';
        break;
    case 'user/forgot-password':
        include 'views/user/forgot-password.php';
        break;
    case 'user/logout':
        session_destroy();
        redirect('?page=home');
        break;
    
    // User Dashboard
    case 'user/dashboard':
        include 'views/user/dashboard.php';
        break;
    case 'user/register-complaint':
        include 'views/user/register-complaint.php';
        break;
    case 'user/my-complaints':
        include 'views/user/my-complaints.php';
        break;
    case 'user/complaint-details':
        include 'views/user/complaint-details.php';
        break;
    case 'user/track-complaint':
        include 'views/user/track-complaint.php';
        break;
    case 'user/notifications':
        include 'views/user/notifications.php';
        break;
    case 'user/feedback':
        include 'views/user/feedback.php';
        break;
    case 'user/profile':
        include 'views/user/profile.php';
        break;
    
    // Admin Authentication
    case 'admin/login':
        include 'views/admin/login.php';
        break;
    case 'admin/logout':
        session_destroy();
        redirect('?page=home');
        break;
    
    // Admin Dashboard
    case 'admin/dashboard':
        include 'views/admin/dashboard.php';
        break;
    case 'admin/all-complaints':
        include 'views/admin/all-complaints.php';
        break;
    case 'admin/assign-complaint':
        include 'views/admin/assign-complaint.php';
        break;
    case 'admin/manage-users':
        include 'views/admin/manage-users.php';
        break;
    case 'admin/manage-staff':
        include 'views/admin/manage-staff.php';
        break;
    case 'admin/manage-categories':
        include 'views/admin/manage-categories.php';
        break;
    case 'admin/manage-priorities':
        include 'views/admin/manage-priorities.php';
        break;
    case 'admin/profile':
        include 'views/admin/profile.php';
        break;
    case 'admin/notifications':
        include 'views/admin/notifications.php';
        break;
    case 'admin/reports':
        include 'views/admin/reports.php';
        break;
    case 'admin/settings':
        include 'views/admin/settings.php';
        break;
    
    // Staff Authentication
    case 'staff/login':
        include 'views/staff/login.php';
        break;
    case 'staff/logout':
        session_destroy();
        redirect('?page=home');
        break;
    
    // Staff Dashboard
    case 'staff/dashboard':
        include 'views/staff/dashboard.php';
        break;
    case 'staff/assigned-complaints':
        include 'views/staff/assigned-complaints.php';
        break;
    case 'staff/complaint-details':
        include 'views/staff/complaint-details.php';
        break;
    case 'staff/history':
        include 'views/staff/history.php';
        break;
    case 'staff/feedback-view':
        include 'views/staff/feedback-view.php';
        break;
    case 'staff/profile':
        include 'views/staff/profile.php';
        break;
    case 'staff/update-status':
        include 'views/staff/update-status.php';
        break;
    case 'staff/resolution':
        include 'views/staff/resolution.php';
        break;
    case 'staff/notifications':
        include 'views/staff/notifications.php';
        break;
    
    // API Endpoints
    case 'api/login':
        include 'api/login.php';
        break;
    case 'api/register':
        include 'api/register.php';
        break;
    case 'api/complaint':
        include 'api/complaint.php';
        break;
    case 'api/notifications':
        include 'api/notifications.php';
        break;
    
    // Default
    default:
        include 'views/home.php';
        break;
}
