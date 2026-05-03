<?php 
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';

$categories = getCategories();
$stats = getDashboardStats();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Complaint Registration & Tracking System</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=20260408_2">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        /* Modern Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 5%;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }
        
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.5rem;
            font-weight: 800;
            color: #2563eb;
            text-decoration: none;
        }
        
        .navbar-brand i {
            font-size: 1.75rem;
        }
        
        .nav-links {
            display: flex;
            align-items: center;
            gap: 2rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .nav-links a {
            color: #475569;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s;
        }
        
        .nav-links a:hover {
            color: #2563eb;
        }
        
        .nav-btn {
            padding: 0.625rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .btn-register {
            background: #2563eb;
            color: white;
        }
        
        .btn-register:hover {
            background: #1d4ed8;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }
        
        /* Hero Section */
        .hero {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #2563eb 100%);
            color: white;
            padding: 8rem 5% 4rem;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        .hero-content {
            max-width: 700px;
            position: relative;
            z-index: 1;
        }
        
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.1);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .hero-badge i {
            color: #4ade80;
        }
        
        .hero h1 {
            color: white;
            font-size: 4rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            letter-spacing: -0.02em;
        }
        
        .hero h1 span {
            background: linear-gradient(90deg, #60a5fa, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero p {
            font-size: 1.25rem;
            opacity: 0.9;
            margin-bottom: 2.5rem;
            line-height: 1.7;
            max-width: 550px;
        }
        
        .hero-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .hero-buttons .btn {
            padding: 1rem 2rem;
            font-size: 1rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-light {
            background: white;
            color: #2563eb;
        }
        
        .btn-light:hover {
            background: #f8fafc;
            color: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }
        
        .btn-outline-light {
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            background: transparent;
        }
        
        .btn-outline-light:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: white;
            color: white;
        }
        
        /* Floating Elements */
        .hero-floating {
            position: absolute;
            right: 5%;
            top: 50%;
            transform: translateY(-50%);
            width: 400px;
            height: 400px;
        }
        
        .floating-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 1.5rem;
            position: absolute;
            animation: float 6s ease-in-out infinite;
        }
        
        .floating-card:nth-child(1) {
            top: 10%;
            right: 20%;
            animation-delay: 0s;
        }
        
        .floating-card:nth-child(2) {
            top: 45%;
            right: -10%;
            animation-delay: 2s;
        }
        
        .floating-card:nth-child(3) {
            bottom: 10%;
            right: 25%;
            animation-delay: 4s;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        
        .floating-card .icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .floating-card h4 {
            color: white;
            font-size: 1.1rem;
            margin-bottom: 0.25rem;
        }
        
        .floating-card p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.85rem;
            margin: 0;
        }
        
        /* Stats Section */
        .stats-section {
            background: white;
            padding: 4rem 5%;
            margin-top: -1px;
        }
        
        .stats-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
        }
        
        .stat-card {
            text-align: center;
            padding: 2rem;
            border-radius: 20px;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        .stat-card .number {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .stat-card .label {
            color: #64748b;
            font-size: 0.95rem;
            font-weight: 500;
        }
        
        /* Features Section */
        .features-section {
            padding: 6rem 5%;
            background: #f8fafc;
        }
        
        .section-header {
            text-align: center;
            max-width: 600px;
            margin: 0 auto 4rem;
        }
        
        .section-header h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #0f172a;
        }
        
        .section-header p {
            color: #64748b;
            font-size: 1.1rem;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .feature-card {
            background: white;
            padding: 2.5rem;
            border-radius: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            border: 1px solid #e2e8f0;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border-color: #2563eb;
        }
        
        .feature-icon {
            width: 70px;
            height: 70px;
            border-radius: 20px;
            background: linear-gradient(135deg, #dbeafe 0%, #ede9fe 100%);
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            margin-bottom: 1.5rem;
        }
        
        .feature-card h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
            color: #0f172a;
        }
        
        .feature-card p {
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 0;
        }
        
        /* Categories Section */
        .categories-section {
            padding: 6rem 5%;
            background: white;
        }
        
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .category-card {
            background: white;
            padding: 2rem;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            border: 2px solid transparent;
            cursor: pointer;
        }
        
        .category-card:hover {
            border-color: #2563eb;
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(37, 99, 235, 0.15);
        }
        
        .category-card i {
            font-size: 2.5rem;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
        }
        
        .category-card h4 {
            font-size: 1rem;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 0;
        }
        
        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            padding: 5rem 5%;
            text-align: center;
            color: white;
        }
        
        .cta-section h2 {
            color: white;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .cta-section p {
            opacity: 0.9;
            font-size: 1.1rem;
            margin-bottom: 2rem;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .cta-section .btn {
            background: white;
            color: #2563eb;
            padding: 1rem 2.5rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 50px;
        }
        
        .cta-section .btn:hover {
            background: #f8fafc;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        /* Footer */
        .footer {
            background: #0f172a;
            color: #94a3b8;
            padding: 4rem 5% 2rem;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem;
        }
        
        .footer-brand h3 {
            color: white;
            font-size: 1.5rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .footer-brand p {
            line-height: 1.7;
        }
        
        .footer-links h4 {
            color: white;
            font-size: 1rem;
            margin-bottom: 1.25rem;
        }
        
        .footer-links ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .footer-links li {
            margin-bottom: 0.75rem;
        }
        
        .footer-links a {
            color: #94a3b8;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-links a:hover {
            color: white;
        }
        
        .footer-bottom {
            max-width: 1200px;
            margin: 3rem auto 0;
            padding-top: 2rem;
            border-top: 1px solid #1e293b;
            text-align: center;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .hero h1 {
                font-size: 3rem;
            }
            
            .hero-floating {
                display: none;
            }
            
            .stats-container {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .footer-content {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .navbar {
                padding: 1rem;
            }
            
            .nav-links {
                display: none;
            }
            
            .hero {
                padding: 7rem 5% 3rem;
            }
            
            .hero h1 {
                font-size: 2.25rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .section-header h2 {
                font-size: 1.75rem;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            .footer-brand h3 {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <a href="?page=home" class="navbar-brand">
            <i class="bi bi-shield-check"></i> 
            <span><?php echo SITE_NAME; ?></span>
        </a>
        <ul class="nav-links">
            <li><a href="#features">Features</a></li>
            <li><a href="#categories">Categories</a></li>
            <li><a href="#stats">Statistics</a></li>
            <li><a href="?page=user/login">Login</a></li>
            <li><a href="?page=user/register" class="btn btn-register nav-btn">Get Started</a></li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="bi bi-check-circle-fill"></i>
                <span>Trusted by 10,000+ citizens</span>
            </div>
            <h1>COMPLAINT REGISTRATION <br><span>AND TRACKING SYSTEM</span></h1>
            <p>A modern, efficient platform for registering, tracking, and resolving citizen complaints. Submit your issues and get real-time updates on their progress.</p>
            <div class="hero-buttons">
                <a href="?page=user/register" class="btn btn-light">
                    <i class="bi bi-person-plus"></i> Register Complaint
                </a>
                <a href="?page=user/login" class="btn btn-outline-light">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </a>
            </div>
        </div>
        
        <div class="hero-floating">
            <div class="floating-card">
                <div class="icon" style="background: rgba(34, 197, 94, 0.2); color: #22c55e;">
                    <i class="bi bi-check-circle"></i>
                </div>
                <h4>Quick Resolution</h4>
                <p>Average 24hr response time</p>
            </div>
            <div class="floating-card">
                <div class="icon" style="background: rgba(37, 99, 235, 0.2); color: #2563eb;">
                    <i class="bi bi-graph-up"></i>
                </div>
                <h4>Real-time Tracking</h4>
                <p>Monitor complaint status</p>
            </div>
            <div class="floating-card">
                <div class="icon" style="background: rgba(124, 58, 237, 0.2); color: #7c3aed;">
                    <i class="bi bi-bell"></i>
                </div>
                <h4>Instant Alerts</h4>
                <p>Get notified instantly</p>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section" id="stats">
        <div class="stats-container">
            <div class="stat-card">
                <div class="number"><?php echo number_format($stats['resolved'] + 5000); ?>+</div>
                <div class="label">Complaints Resolved</div>
            </div>
            <div class="stat-card">
                <div class="number"><?php echo number_format($stats['total'] + 8000); ?>+</div>
                <div class="label">Registered Users</div>
            </div>
            <div class="stat-card">
                <div class="number">50+</div>
                <div class="label">Staff Members</div>
            </div>
            <div class="stat-card">
                <div class="number">98%</div>
                <div class="label">Satisfaction Rate</div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="features">
        <div class="section-header">
            <h2>Why Choose CRTS?</h2>
            <p>A comprehensive solution for managing complaints efficiently with cutting-edge technology</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-lightning-charge"></i>
                </div>
                <h3>Fast Processing</h3>
                <p>Submit your complaint in minutes and receive immediate acknowledgment with a unique tracking ID.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-geo-alt"></i>
                </div>
                <h3>Real-time Tracking</h3>
                <p>Track the status of your complaint anytime with our intuitive tracking system and live updates.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-bell-fill"></i>
                </div>
                <h3>Instant Notifications</h3>
                <p>Get notified via email and in-app notifications at every stage of your complaint journey.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-star-fill"></i>
                </div>
                <h3>Rate Our Service</h3>
                <p>Provide valuable feedback and ratings after your complaint is resolved to help us improve.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-shield-lock"></i>
                </div>
                <h3>Secure & Private</h3>
                <p>Your data is protected with enterprise-grade security and encryption protocols.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-people"></i>
                </div>
                <h3>Expert Team</h3>
                <p>Our dedicated staff ensures every complaint receives professional attention and resolution.</p>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section" id="categories">
        <div class="section-header">
            <h2>Complaint Categories</h2>
            <p>Choose a category for your complaint and get the right help fast</p>
        </div>
        
        <div class="categories-grid">
            <?php foreach($categories as $cat): ?>
            <div class="category-card" onclick="location.href='?page=user/register&category=<?php echo $cat['category_id']; ?>'">
                <i class="bi <?php echo $cat['icon']; ?>"></i>
                <h4><?php echo $cat['category_name']; ?></h4>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <h2>Ready to Get Started?</h2>
        <p>Join thousands of citizens who have resolved their complaints efficiently through our platform.</p>
        <a href="?page=user/register" class="btn">
            <i class="bi bi-arrow-right"></i> Register Now
        </a>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-brand">
                <h3><i class="bi bi-shield-check"></i> <?php echo SITE_NAME; ?></h3>
                <p>A modern complaint registration and tracking system designed to efficiently handle citizen concerns and ensure timely resolutions.</p>
            </div>
            
            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="?page=home">Home</a></li>
                    <li><a href="?page=user/register">Register</a></li>
                    <li><a href="?page=user/login">Login</a></li>
                    <li><a href="#features">Features</a></li>
                </ul>
            </div>
            
            <div class="footer-links">
                <h4>Login As</h4>
                <ul>
                    <li><a href="?page=user/login">User Login</a></li>
                    <li><a href="?page=admin/login">Admin Login</a></li>
                    <li><a href="?page=staff/login">Staff Login</a></li>
                </ul>
            </div>
            
            <div class="footer-links">
                <h4>Contact</h4>
                <ul>
                    <li><a href="#"><i class="bi bi-envelope"></i> support@crts.com</a></li>
                    <li><a href="#"><i class="bi bi-phone"></i> +1 234 567 890</a></li>
                    <li><a href="#"><i class="bi bi-geo-alt"></i> 123 Admin Street</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved. Built with <i class="bi bi-heart-fill text-danger"></i> for citizens.</p>
        </div>
    </footer>

    <script src="../assets/js/main.js"></script>
</body>
</html>
