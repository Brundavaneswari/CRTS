<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    
    $staff = $db->selectOne("SELECT * FROM staff WHERE username = ? AND status = 'active'", [$username]);
    
    if ($staff && verifyPassword($password, $staff['password'])) {
        $_SESSION['staff_id'] = $staff['staff_id'];
        $_SESSION['user_type'] = 'staff';
        $_SESSION['user_name'] = $staff['first_name'] . ' ' . $staff['last_name'];
        
        showToast('Login successful! Welcome back, ' . $staff['first_name'], 'success');
        redirect('?page=staff/dashboard');
    } else {
        showToast('Invalid username or password', 'error');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=20260408_2">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        
        body {
            min-height: 100vh;
            display: flex;
            background: linear-gradient(135deg, #0f172a 0%, #065f46 50%, #10b981 100%);
            position: relative;
            overflow: hidden;
        }
        
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        .login-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }
        
        .login-left {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem;
            color: white;
        }
        
        .login-left h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1rem;
            line-height: 1.1;
        }
        
        .login-left h1 span {
            background: linear-gradient(90deg, #34d399, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .login-left p {
            font-size: 1.1rem;
            opacity: 0.9;
            max-width: 400px;
            line-height: 1.7;
        }
        
        .staff-features {
            margin-top: 3rem;
        }
        
        .staff-features div {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
            opacity: 0.9;
        }
        
        .staff-features i {
            font-size: 1.25rem;
            color: #4ade80;
        }
        
        .login-right {
            width: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
        }
        
        .auth-card {
            width: 100%;
            max-width: 400px;
        }
        
        .auth-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .auth-header .logo {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #10b981, #059669);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: white;
        }
        
        .auth-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.5rem;
        }
        
        .auth-header p {
            color: #64748b;
            font-size: 0.95rem;
            margin: 0;
        }
        
        .auth-body {
            padding: 0;
        }

        .auth-body form {
            width: 100%;
        }
        
        .form-group {
            margin-bottom: 1.25rem;
            width: 100%;
        }
        
        .form-label {
            display: block;
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        
        .form-control {
            width: 100%;
            display: block;
            box-sizing: border-box;
            padding: 0.875rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.3s;
            background: #f8fafc;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #10b981;
            background: white;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }
        
        .form-control::placeholder {
            color: #94a3b8;
        }
        
        .btn-primary {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin: 1.5rem 0;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }
        
        .divider span {
            padding: 0 1rem;
            color: #64748b;
            font-size: 0.85rem;
        }
        
        .login-options {
            display: flex;
            gap: 1rem;
        }
        
        .login-options a {
            flex: 1;
            padding: 0.75rem;
            text-align: center;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            color: #64748b;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.3s;
            text-decoration: none;
        }
        
        .login-options a:hover {
            border-color: #10b981;
            color: #10b981;
            background: #ecfdf5;
        }
        
        .auth-footer {
            text-align: center;
            margin-top: 2rem;
        }
        
        .auth-footer a {
            color: #64748b;
            font-size: 0.9rem;
            text-decoration: none;
        }
        
        .auth-footer a:hover {
            color: #10b981;
        }

        .password-field {
            position: relative;
            width: 100%;
            display: block;
            max-width: 100%;
            overflow: hidden;
        }

        .password-field .form-control {
            padding-right: 48px;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 14px;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #334155;
            padding: 0;
            line-height: 1;
            width: 24px;
            height: 24px;
        }
        
        @media (max-width: 1024px) {
            .login-left { display: none; }
            .login-right { width: 100%; }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-left">
            <h1>Staff <span>Portal</span></h1>
            <p>Access your assigned complaints, update status, and provide resolution notes.</p>
            
            <div class="staff-features">
                <div><i class="bi bi-check-circle-fill"></i> <span>View assigned complaints</span></div>
                <div><i class="bi bi-check-circle-fill"></i> <span>Update complaint status</span></div>
                <div><i class="bi bi-check-circle-fill"></i> <span>Add resolution notes</span></div>
                <div><i class="bi bi-check-circle-fill"></i> <span>Upload completion proof</span></div>
            </div>
        </div>
        
        <div class="login-right">
            <div class="auth-card">
                <div class="auth-header">
                    <div class="logo">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h2>Staff Login</h2>
                    <p>Enter your credentials to access staff portal</p>
                </div>
                
                <div class="auth-body">
                    <form method="POST" action="">
                        <div class="form-group">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Enter username" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <div class="password-field">
                                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                                <button type="button" class="password-toggle" aria-label="Show password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn-primary">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </button>
                    </form>
                    
                    <div class="divider"><span>or</span></div>
                    
                    <div class="login-options">
                        <a href="?page=user/login"><i class="bi bi-person"></i> User</a>
                        <a href="?page=admin/login"><i class="bi bi-person-gear"></i> Admin</a>
                    </div>
                </div>
                
                <div class="auth-footer">
                    <a href="?page=home"><i class="bi bi-arrow-left"></i> Back to Home</a>
                </div>
            </div>
        </div>
    </div>

    <?php if (isset($_SESSION['toast'])): ?>
    <div id="toast-data" style="display: none;"><?php echo json_encode($_SESSION['toast']); ?></div>
    <?php endif; ?>
    
    <script src="../../assets/js/main.js"></script>
    <script>
        document.querySelectorAll('.password-toggle').forEach(function(toggleButton) {
            toggleButton.addEventListener('click', function() {
                var input = this.parentElement.querySelector('input');
                var icon = this.querySelector('i');
                var isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
                this.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
            });
        });
    </script>
</body>
</html>
