<?php
$userType = $_SESSION['user_type'] ?? '';
$userName = $_SESSION['user_name'] ?? 'Guest';
$userId = $_SESSION[$userType . '_id'] ?? '';

$unreadCount = 0;
if ($userId) {
    $unreadCount = getUnreadNotificationsCount($userId, $userType);
}
?>
<style>
    :root {
        --bg-color: #f8fafc;
        --text-color: #1e293b;
        --card-bg: #ffffff;
        --border-color: #e2e8f0;
        --sidebar-width: 280px;
    }
    
    [data-theme="dark"] {
        --bg-color: #0f172a;
        --text-color: #f1f5f9;
        --card-bg: #1e293b;
        --border-color: #334155;
    }
    
    body {
        background-color: var(--bg-color);
        color: var(--text-color);
        transition: background-color 0.3s, color 0.3s;
    }
    
    .top-header {
        background: var(--card-bg);
        padding: 1rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 20px rgba(0, 0, 0, 0.05);
        position: sticky;
        top: 0;
        z-index: 100;
        transition: background-color 0.3s;
    }
    
    .header-left {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .menu-toggle {
        width: 40px;
        height: 40px;
        border: none;
        background: var(--border-color);
        border-radius: 10px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: var(--text-color);
        transition: all 0.3s;
    }
    
    .menu-toggle:hover {
        background: var(--card-bg);
        color: var(--text-color);
    }
    
    /* Hide menu toggle on desktop */
    @media (min-width: 1025px) {
        .menu-toggle {
            display: none;
        }
    }
    
    .header-right {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .header-btn {
        width: 40px;
        height: 40px;
        border: none;
        background: var(--border-color);
        border-radius: 10px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        color: var(--text-color);
        transition: all 0.3s;
        position: relative;
    }
    
    .header-btn:hover {
        background: var(--card-bg);
        color: var(--text-color);
    }
    
    .notification-badge {
        position: absolute;
        top: 4px;
        right: 4px;
        width: 18px;
        height: 18px;
        background: #ef4444;
        color: white;
        font-size: 0.65rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
    }
    
    .user-menu {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.375rem 0.75rem 0.375rem 0.375rem;
        border: 2px solid var(--border-color);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s;
        background: var(--card-bg);
    }
    
    .user-menu:hover {
        border-color: #2563eb;
    }
    
    .user-avatar {
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 0.9rem;
    }
    
    .user-info h4 {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-color);
        margin-bottom: 0;
        line-height: 1.2;
    }
    
    .user-info p {
        font-size: 0.75rem;
        color: var(--text-color);
        opacity: 0.7;
        margin-bottom: 0;
    }
    
    .user-arrow {
        color: var(--text-color);
        opacity: 0.7;
        font-size: 0.875rem;
    }
    
    .dropdown-menu {
        position: absolute;
        top: calc(100% + 0.5rem);
        right: 0;
        background: var(--card-bg);
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        min-width: 180px;
        padding: 0.5rem;
        display: none;
        z-index: 1000;
    }
    
    .dropdown-menu.show {
        display: block;
    }
    
    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 1rem;
        border-radius: 8px;
        color: var(--text-color);
        text-decoration: none;
        transition: all 0.2s;
        font-size: 0.9rem;
    }
    
    .dropdown-item:hover {
        background: var(--border-color);
        color: var(--text-color);
    }
    
    .dropdown-item.danger {
        color: #ef4444;
    }
    
    .dropdown-item.danger:hover {
        background: #fef2f2;
    }

    [data-theme="dark"] .top-header {
        box-shadow: 0 2px 20px rgba(0, 0, 0, 0.25);
    }

    [data-theme="dark"] .menu-toggle,
    [data-theme="dark"] .header-btn {
        border: 1px solid var(--border-color);
    }

    [data-theme="dark"] .menu-toggle:hover,
    [data-theme="dark"] .header-btn:hover {
        background: #334155;
        color: #f8fafc;
    }

    [data-theme="dark"] .dropdown-menu {
        border: 1px solid var(--border-color);
    }

    [data-theme="dark"] .dropdown-item:hover {
        background: #334155;
        color: #f8fafc;
    }

    [data-theme="dark"] .dropdown-item.danger:hover {
        background: rgba(239, 68, 68, 0.15);
    }
    
    @media (max-width: 1024px) {
        .top-header {
            padding: 1rem;
        }
    }
    
    @media (max-width: 640px) {
        .user-info {
            display: none;
        }
    }

    html[data-theme="dark"] .card,
    html[data-theme="dark"] .custom-card,
    html[data-theme="dark"] .stat-card,
    html[data-theme="dark"] .stats-card,
    html[data-theme="dark"] .modal-content,
    html[data-theme="dark"] .table,
    html[data-theme="dark"] .notification-item,
    html[data-theme="dark"] .list-group-item {
        background: #1e293b !important;
        color: #f1f5f9 !important;
        border-color: #334155 !important;
    }

    html[data-theme="dark"] .card-header,
    html[data-theme="dark"] .card-body,
    html[data-theme="dark"] .card-footer,
    html[data-theme="dark"] .modal-header,
    html[data-theme="dark"] .modal-body,
    html[data-theme="dark"] .modal-footer {
        background: #1e293b !important;
        color: #f1f5f9 !important;
        border-color: #334155 !important;
    }

    html[data-theme="dark"] .table > :not(caption) > * > *,
    html[data-theme="dark"] .table thead th,
    html[data-theme="dark"] .table tbody td,
    html[data-theme="dark"] .table tbody th {
        background: #1e293b !important;
        color: #f1f5f9 !important;
        border-color: #334155 !important;
        box-shadow: none !important;
    }

    html[data-theme="dark"] .table thead th {
        background: #334155 !important;
        color: #cbd5e1 !important;
    }

    html[data-theme="dark"] .table-hover > tbody > tr:hover > *,
    html[data-theme="dark"] .table tbody tr:hover > * {
        background: #273449 !important;
        color: #ffffff !important;
    }

    html[data-theme="dark"] .text-muted,
    html[data-theme="dark"] small.text-muted,
    html[data-theme="dark"] p.text-muted,
    html[data-theme="dark"] .stat-label,
    html[data-theme="dark"] .page-header p,
    html[data-theme="dark"] .user-info p {
        color: #94a3b8 !important;
    }

    html[data-theme="dark"] h1,
    html[data-theme="dark"] h2,
    html[data-theme="dark"] h3,
    html[data-theme="dark"] h4,
    html[data-theme="dark"] h5,
    html[data-theme="dark"] h6,
    html[data-theme="dark"] p,
    html[data-theme="dark"] td,
    html[data-theme="dark"] th,
    html[data-theme="dark"] label,
    html[data-theme="dark"] .detail-value,
    html[data-theme="dark"] .notification-item h6,
    html[data-theme="dark"] .notification-item p,
    html[data-theme="dark"] .notification-item small {
        color: #f1f5f9;
    }

    html[data-theme="dark"] .form-control,
    html[data-theme="dark"] .form-select,
    html[data-theme="dark"] textarea,
    html[data-theme="dark"] select,
    html[data-theme="dark"] input {
        background: #1e293b !important;
        color: #f1f5f9 !important;
        border-color: #475569 !important;
    }

    html[data-theme="dark"] .form-control::placeholder,
    html[data-theme="dark"] textarea::placeholder,
    html[data-theme="dark"] input::placeholder {
        color: #94a3b8 !important;
    }

    html[data-theme="dark"] .btn-outline-primary {
        color: #60a5fa !important;
        border-color: #3b82f6 !important;
    }

    html[data-theme="dark"] .btn-outline-primary:hover,
    html[data-theme="dark"] .btn-outline-primary:focus {
        background: #60a5fa !important;
        color: #0f172a !important;
        border-color: #60a5fa !important;
    }

    html[data-theme="dark"] .bg-white {
        background: #1e293b !important;
        color: #f1f5f9 !important;
    }

    html[data-theme="dark"] .bg-light {
        background: #334155 !important;
        color: #f1f5f9 !important;
    }

    html[data-theme="dark"] .alert-info {
        background: rgba(14, 165, 233, 0.12) !important;
        border-color: rgba(56, 189, 248, 0.3) !important;
        color: #bae6fd !important;
    }

    html[data-theme="dark"] .alert-success {
        background: rgba(34, 197, 94, 0.12) !important;
        border-color: rgba(74, 222, 128, 0.3) !important;
        color: #bbf7d0 !important;
    }

    html[data-theme="dark"] .alert-warning {
        background: rgba(245, 158, 11, 0.12) !important;
        border-color: rgba(251, 191, 36, 0.3) !important;
        color: #fde68a !important;
    }

    html[data-theme="dark"] .alert-danger {
        background: rgba(239, 68, 68, 0.12) !important;
        border-color: rgba(248, 113, 113, 0.3) !important;
        color: #fecaca !important;
    }
</style>

<header class="top-header">
    <div class="header-left">
        <button class="menu-toggle" id="sidebarToggle" type="button" onclick="window.toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>
    </div>
    
    <div class="header-right">
        <button class="header-btn" id="darkModeToggle" title="Toggle Dark Mode">
            <i class="bi bi-moon"></i>
        </button>
        
        <?php if (isLoggedIn()): ?>
        <button class="header-btn" onclick="window.location.href='?page=<?php echo $userType; ?>/notifications'">
            <i class="bi bi-bell"></i>
            <?php if ($unreadCount > 0): ?>
            <span class="notification-badge"><?php echo $unreadCount; ?></span>
            <?php endif; ?>
        </button>
        
        <div class="user-menu" onclick="this.querySelector('.dropdown-menu').classList.toggle('show')">
            <div class="user-avatar">
                <?php echo strtoupper(substr($userName, 0, 1)); ?>
            </div>
            <div class="user-info">
                <h4><?php echo htmlspecialchars($userName); ?></h4>
                <p><?php echo ucfirst($userType); ?></p>
            </div>
            <i class="bi bi-chevron-down user-arrow"></i>
            
            <div class="dropdown-menu">
                <?php if ($userType === 'user'): ?>
                <a class="dropdown-item" href="?page=user/profile">
                    <i class="bi bi-person"></i> Profile
                </a>
                <?php elseif ($userType === 'admin'): ?>
                <a class="dropdown-item" href="?page=admin/profile">
                    <i class="bi bi-person"></i> Profile
                </a>
                <?php elseif ($userType === 'staff'): ?>
                <a class="dropdown-item" href="?page=staff/profile">
                    <i class="bi bi-person"></i> Profile
                </a>
                <?php endif; ?>
                <a class="dropdown-item danger" href="?page=<?php echo $userType; ?>/logout">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</header>

<script>
    // Dark Mode Toggle Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const darkModeToggle = document.getElementById('darkModeToggle');
        
        // Check for saved theme preference or default to light mode
        const savedTheme = localStorage.getItem('theme') || 'light';
        if (savedTheme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
            if (darkModeToggle) {
                darkModeToggle.innerHTML = '<i class="bi bi-sun"></i>';
            }
        }
        
        // Toggle dark mode on button click
        if (darkModeToggle) {
            darkModeToggle.addEventListener('click', function() {
                const currentTheme = document.documentElement.getAttribute('data-theme');
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                
                if (newTheme === 'dark') {
                    document.documentElement.setAttribute('data-theme', 'dark');
                    darkModeToggle.innerHTML = '<i class="bi bi-sun"></i>';
                    localStorage.setItem('theme', 'dark');
                } else {
                    document.documentElement.removeAttribute('data-theme');
                    darkModeToggle.innerHTML = '<i class="bi bi-moon"></i>';
                    localStorage.setItem('theme', 'light');
                }
            });
        }
    });
</script>
