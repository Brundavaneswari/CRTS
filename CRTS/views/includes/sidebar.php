<?php
$currentPage = $_GET['page'] ?? '';
$userType = $_SESSION['user_type'] ?? '';
?>
<style>
    :root {
        --sidebar-width: 280px;
    }
    
    .sidebar {
        width: var(--sidebar-width);
        background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
        color: white;
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        overflow-y: auto;
        z-index: 1000;
        padding: 1.5rem 0;
        transition: transform 0.3s ease-in-out;
    }
    
    .sidebar::-webkit-scrollbar {
        width: 6px;
    }
    
    .sidebar::-webkit-scrollbar-track {
        background: rgba(255,255,255,0.05);
    }
    
    .sidebar::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.2);
        border-radius: 3px;
    }
    
    .sidebar-header {
        text-align: center;
        padding: 0 1.5rem 1.5rem;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        margin-bottom: 1rem;
    }
    
    .sidebar-header .logo {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 1.5rem;
    }
    
    .sidebar-header h2 {
        color: white;
        font-size: 1.25rem;
        margin-bottom: 0.25rem;
        font-weight: 700;
    }
    
    .sidebar-header p {
        color: rgba(255,255,255,0.6);
        font-size: 0.8rem;
        margin-bottom: 0;
    }
    
    .sidebar-section {
        margin-bottom: 1rem;
    }
    
    .sidebar-section-title {
        padding: 0.5rem 1.5rem;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: rgba(255,255,255,0.4);
        font-weight: 600;
    }
    
    .sidebar-menu ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .sidebar-menu li {
        margin: 0.25rem 0.75rem;
    }
    
    .sidebar-menu a {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.875rem 1rem;
        color: rgba(255, 255, 255, 0.7);
        border-radius: 12px;
        transition: all 0.3s;
        font-size: 0.9rem;
        font-weight: 500;
        text-decoration: none;
    }
    
    .sidebar-menu a:hover {
        background: rgba(255, 255, 255, 0.1);
        color: white;
    }
    
    .sidebar-menu a.active {
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        color: white;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }
    
    .sidebar-menu a i {
        font-size: 1.1rem;
        width: 24px;
        text-align: center;
    }
    
    .sidebar-menu .logout {
        color: #f87171;
    }
    
    .sidebar-menu .logout:hover {
        background: rgba(248, 113, 113, 0.1);
        color: #f87171;
    }
    
    .user-card {
        margin: 1rem;
        padding: 1rem;
        background: rgba(255,255,255,0.05);
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .user-card .avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1rem;
    }
    
    .user-card .info h4 {
        color: white;
        font-size: 0.9rem;
        margin-bottom: 0;
    }
    
    .user-card .info p {
        color: rgba(255,255,255,0.5);
        font-size: 0.75rem;
        margin-bottom: 0;
    }
    
    /* Sidebar is always visible on desktop */
    .sidebar {
        transform: translateX(0);
    }
    
    /* Main content wrapper - Fixed overlapping */
    .main-wrapper {
        margin-left: var(--sidebar-width);
        min-height: 100vh;
        padding: 0;
    }
    
    /* Overlay for mobile */
    .sidebar-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 999;
        opacity: 0;
        transition: opacity 0.3s ease-in-out;
    }
    
    .sidebar-overlay.active {
        display: block;
        opacity: 1;
    }
    
    /* Mobile styles */
    @media (max-width: 1024px) {
        .sidebar {
            transform: translateX(-100%);
        }
        
        .sidebar.active {
            transform: translateX(0);
        }
        
        .main-wrapper {
            margin-left: 0;
        }
        
        .sidebar-overlay {
            display: block;
            opacity: 0;
            pointer-events: none;
        }
        
        .sidebar-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }
    }
</style>

<!-- Overlay for mobile sidebar -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="mainSidebar">
    <div class="sidebar-header">
        <div class="logo">
            <i class="bi bi-shield-check"></i>
        </div>
        <h2>CRTS</h2>
        <p>Complaint Registration & Tracking System</p>
    </div>
    
    <?php if ($userType): ?>
    <div class="user-card">
        <div class="avatar">
            <i class="bi bi-person"></i>
        </div>
        <div class="info">
            <h4><?php echo $_SESSION['user_name'] ?? 'User'; ?></h4>
            <p><?php echo ucfirst($userType); ?></p>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="sidebar-menu">
        <?php if ($userType === 'user'): ?>
        <div class="sidebar-section">
            <div class="sidebar-section-title">Main Menu</div>
            <ul>
                <li>
                    <a href="?page=user/dashboard" class="<?php echo $currentPage === 'user/dashboard' ? 'active' : ''; ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="?page=user/register-complaint" class="<?php echo $currentPage === 'user/register-complaint' ? 'active' : ''; ?>">
                        <i class="bi bi-plus-circle"></i> New Complaint
                    </a>
                </li>
                <li>
                    <a href="?page=user/my-complaints" class="<?php echo $currentPage === 'user/my-complaints' ? 'active' : ''; ?>">
                        <i class="bi bi-list-ul"></i> My Complaints
                    </a>
                </li>
                <li>
                    <a href="?page=user/track-complaint" class="<?php echo $currentPage === 'user/track-complaint' ? 'active' : ''; ?>">
                        <i class="bi bi-search"></i> Track Complaint
                    </a>
                </li>
                <li>
                    <a href="?page=user/notifications" class="<?php echo $currentPage === 'user/notifications' ? 'active' : ''; ?>">
                        <i class="bi bi-bell"></i> Notifications
                    </a>
                </li>
                <li>
                    <a href="?page=user/profile" class="<?php echo $currentPage === 'user/profile' ? 'active' : ''; ?>">
                        <i class="bi bi-person"></i> Profile
                    </a>
                </li>
            </ul>
        </div>
        
        <div class="sidebar-section">
            <div class="sidebar-section-title">Account</div>
            <ul>
                <li>
                    <a href="?page=user/logout" class="logout">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
        
        <?php elseif ($userType === 'admin'): ?>
        <div class="sidebar-section">
            <div class="sidebar-section-title">Main Menu</div>
            <ul>
                <li>
                    <a href="?page=admin/dashboard" class="<?php echo $currentPage === 'admin/dashboard' ? 'active' : ''; ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="?page=admin/all-complaints" class="<?php echo $currentPage === 'admin/all-complaints' ? 'active' : ''; ?>">
                        <i class="bi bi-file-earmark-text"></i> All Complaints
                    </a>
                </li>
                <li>
                    <a href="?page=admin/notifications" class="<?php echo $currentPage === 'admin/notifications' ? 'active' : ''; ?>">
                        <i class="bi bi-bell"></i> Notifications
                    </a>
                </li>
            </ul>
        </div>
        
        <div class="sidebar-section">
            <div class="sidebar-section-title">Management</div>
            <ul>
                <li>
                    <a href="?page=admin/manage-users" class="<?php echo $currentPage === 'admin/manage-users' ? 'active' : ''; ?>">
                        <i class="bi bi-people"></i> Manage Users
                    </a>
                </li>
                <li>
                    <a href="?page=admin/manage-staff" class="<?php echo $currentPage === 'admin/manage-staff' ? 'active' : ''; ?>">
                        <i class="bi bi-person-badge"></i> Manage Staff
                    </a>
                </li>
                <li>
                    <a href="?page=admin/manage-categories" class="<?php echo $currentPage === 'admin/manage-categories' ? 'active' : ''; ?>">
                        <i class="bi bi-tags"></i> Categories
                    </a>
                </li>
            </ul>
        </div>
        
        <div class="sidebar-section">
            <div class="sidebar-section-title">Analytics</div>
            <ul>
                <li>
                    <a href="?page=admin/reports" class="<?php echo $currentPage === 'admin/reports' ? 'active' : ''; ?>">
                        <i class="bi bi-bar-chart"></i> Reports
                    </a>
                </li>
                <li>
                    <a href="?page=admin/settings" class="<?php echo $currentPage === 'admin/settings' ? 'active' : ''; ?>">
                        <i class="bi bi-gear"></i> Settings
                    </a>
                </li>
            </ul>
        </div>
        
        <div class="sidebar-section">
            <div class="sidebar-section-title">Account</div>
            <ul>
                <li>
                    <a href="?page=admin/profile" class="<?php echo $currentPage === 'admin/profile' ? 'active' : ''; ?>">
                        <i class="bi bi-person"></i> Profile
                    </a>
                </li>
                <li>
                    <a href="?page=admin/logout" class="logout">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
        
        <?php elseif ($userType === 'staff'): ?>
        <div class="sidebar-section">
            <div class="sidebar-section-title">Main Menu</div>
            <ul>
                <li>
                    <a href="?page=staff/dashboard" class="<?php echo $currentPage === 'staff/dashboard' ? 'active' : ''; ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="?page=staff/assigned-complaints" class="<?php echo $currentPage === 'staff/assigned-complaints' ? 'active' : ''; ?>">
                        <i class="bi bi-file-earmark-text"></i> Assigned Complaints
                    </a>
                </li>
                <li>
                    <a href="?page=staff/history" class="<?php echo $currentPage === 'staff/history' ? 'active' : ''; ?>">
                        <i class="bi bi-clock-history"></i> History
                    </a>
                </li>
                <li>
                    <a href="?page=staff/feedback-view" class="<?php echo $currentPage === 'staff/feedback-view' ? 'active' : ''; ?>">
                        <i class="bi bi-star"></i> Feedback
                    </a>
                </li>
                <li>
                    <a href="?page=staff/notifications" class="<?php echo $currentPage === 'staff/notifications' ? 'active' : ''; ?>">
                        <i class="bi bi-bell"></i> Notifications
                    </a>
                </li>
                <li>
                    <a href="?page=staff/update-status" class="<?php echo $currentPage === 'staff/update-status' ? 'active' : ''; ?>">
                        <i class="bi bi-pencil"></i> Update Status
                    </a>
                </li>
            </ul>
        </div>
        
        <div class="sidebar-section">
            <div class="sidebar-section-title">Account</div>
            <ul>
                <li>
                    <a href="?page=staff/profile" class="<?php echo $currentPage === 'staff/profile' ? 'active' : ''; ?>">
                        <i class="bi bi-person"></i> Profile
                    </a>
                </li>
                <li>
                    <a href="?page=staff/logout" class="logout">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
        
        <?php else: ?>
        <div class="sidebar-section">
            <ul>
                <li>
                    <a href="?page=home">
                        <i class="bi bi-house"></i> Home
                    </a>
                </li>
                <li>
                    <a href="?page=user/login">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                </li>
            </ul>
        </div>
        <?php endif; ?>
    </div>
</aside>

<script>
    // Initialize sidebar toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('mainSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        
        // Make sidebar globally accessible for header toggle
        window.toggleSidebar = function() {
            if (sidebar) {
                sidebar.classList.toggle('active');
                if (overlay) {
                    overlay.classList.toggle('active');
                }
            }
        };
        
        // Close sidebar when clicking overlay
        if (overlay) {
            overlay.addEventListener('click', function() {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            });
        }
    });
</script>
