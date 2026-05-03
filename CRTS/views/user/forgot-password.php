<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

// Handle forgot password
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    
    $user = $db->selectOne("SELECT * FROM users WHERE email = ?", [$email]);
    
    if ($user) {
        // Simulate password reset email
        showToast('Password reset link sent to your email (simulated)', 'success');
    } else {
        showToast('Email not found', 'error');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css?v=20260408_2">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            padding: 2rem; 
        }
        .auth-card { 
            background: white; 
            border-radius: 16px; 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); 
            width: 100%; 
            max-width: 450px; 
            overflow: hidden; 
        }
        .auth-header { 
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); 
            padding: 2rem; 
            text-align: center; 
            color: white; 
        }
        .auth-header h2 { 
            color: white; 
            margin-bottom: 0.5rem; 
        }
        .auth-header p {
            color: rgba(255,255,255,0.9);
            margin: 0;
        }
        .auth-body { 
            padding: 2rem; 
        }
        .auth-footer { 
            text-align: center; 
            padding: 1.5rem; 
            background: #f8f9fa; 
            border-top: 1px solid #e9ecef; 
        }
        .auth-footer a {
            color: #2563eb;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-header">
            <i class="bi bi-key" style="font-size: 3rem; margin-bottom: 1rem;"></i>
            <h2>Forgot Password</h2>
            <p>Enter your email to reset your password</p>
        </div>
        <div class="auth-body">
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-send"></i> Send Reset Link</button>
            </form>
        </div>
        <div class="auth-footer">
            <p class="mb-0">Remember your password? <a href="?page=user/login">Login here</a></p>
        </div>
    </div>
    <?php if (isset($_SESSION['toast'])): ?><div id="toast-data" style="display: none;"><?php echo json_encode($_SESSION['toast']); ?></div><?php endif; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/main.js"></script>
</body>
</html>
