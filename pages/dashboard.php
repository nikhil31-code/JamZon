<?php
/**
 * JAMZON Audio Store - User Dashboard
 * 
 * Personalized dashboard for authenticated users showing:
 * - Welcome message with user's name
 * - User profile information
 * - Logout button
 * - Order history placeholder (for future implementation)
 * 
 * Requires active PHP session (redirects to login if not authenticated)
 */

session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user information from session
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | JamZon</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #0c0c0e; color: #ede9e0; font-family: 'Outfit', sans-serif; min-height: 100vh; display: flex; flex-direction: column; }
        a { text-decoration: none; color: inherit; }
        ul { list-style: none; }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #0c0c0e; }
        ::-webkit-scrollbar-thumb { background: #ff4500; border-radius: 3px; }
        
        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ff4500;
            color: #fff;
            padding: 13px 30px;
            border-radius: 40px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            box-shadow: 0 0 24px rgba(255, 69, 0, 0.3);
            font-family: 'Outfit', sans-serif;
            font-size: 0.92rem;
        }
        
        .btn:hover { background: #ff7a1a; transform: translateY(-2px); }
        
        .btn-outline {
            background: transparent;
            color: #ede9e0;
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: none;
        }
        
        .btn-outline:hover {
            background: rgba(255, 69, 0, 0.1);
            border-color: #ff4500;
            color: #ff4500;
        }
        
        #header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 44px;
            height: 66px;
            background: rgba(12, 12, 14, 0.9);
            backdrop-filter: blur(16px);
            box-shadow: 0 1px 0 rgba(255, 255, 255, 0.07);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .logo { display: flex; align-items: center; gap: 10px; }
        .logo-mark { width: 34px; height: 34px; background: #ff4500; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 1rem; box-shadow: 0 0 18px rgba(255, 69, 0, 0.4); }
        .logo-text { font-family: 'Bebas Neue', sans-serif; font-size: 1.7rem; letter-spacing: 3px; }
        .logo-text span { color: #ff4500; }
        
        #navbar { display: flex; align-items: center; gap: 2px; }
        #navbar li a { display: block; padding: 7px 13px; border-radius: 8px; font-size: 0.88rem; font-weight: 500; color: #6b6b75; transition: 0.2s; }
        #navbar li a:hover, #navbar li a.active { color: #fff; background: rgba(255, 255, 255, 0.05); }
        
        .header-right { display: flex; align-items: center; gap: 10px; }
        
        #footer {
            background: #111113;
            border-top: 1px solid rgba(255, 255, 255, 0.07);
            padding: 64px 0 0;
            margin-top: auto;
        }
        
        .footer-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 40px; padding-bottom: 48px; border-bottom: 1px solid rgba(255, 255, 255, 0.07); }
        .footer-brand p { color: #6b6b75; font-size: 0.86rem; line-height: 1.75; margin: 14px 0 18px; max-width: 240px; }
        .social-icons { display: flex; gap: 9px; }
        .social-icons a { width: 34px; height: 34px; background: #18181c; border: 1px solid rgba(255, 255, 255, 0.07); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; transition: 0.2s; }
        .social-icons a:hover { background: #ff4500; border-color: #ff4500; color: #fff; }
        
        .footer-col h3 { font-size: 0.78rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 16px; color: #fff; }
        .footer-col ul li { margin-bottom: 9px; }
        .footer-col ul li a { color: #6b6b75; font-size: 0.86rem; transition: 0.2s; }
        .footer-col ul li a:hover { color: #ff4500; }
        
        .copyright { display: flex; justify-content: space-between; align-items: center; padding: 20px 0; flex-wrap: wrap; gap: 10px; }
        .copyright p { color: #6b6b75; font-size: 0.8rem; }
        
        /* Dashboard Specific Styles */
        .dashboard-section { padding: 60px 0 80px; }
        
        .dashboard-header {
            background: linear-gradient(135deg, #0c0c0e, #1a0500);
            padding: 40px;
            border-radius: 20px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .dashboard-header h1 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.5rem;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }
        
        .dashboard-header p {
            color: #6b6b75;
            font-size: 1rem;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 30px;
        }
        
        .card {
            background: #18181c;
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 20px;
            padding: 30px;
            transition: 0.3s;
        }
        
        .card:hover {
            border-color: rgba(255, 69, 0, 0.3);
        }
        
        .card h3 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.5rem;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .card-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 69, 0, 0.1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ff4500;
            font-size: 1.2rem;
        }
        
        .profile-info {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            color: #6b6b75;
            font-size: 0.9rem;
        }
        
        .info-value {
            color: #fff;
            font-weight: 600;
            font-size: 0.95rem;
        }
        
        .orders-placeholder {
            text-align: center;
            padding: 40px;
            background: rgba(255, 69, 0, 0.05);
            border: 2px dashed rgba(255, 69, 0, 0.2);
            border-radius: 14px;
            color: #6b6b75;
        }
        
        .orders-placeholder i {
            font-size: 3rem;
            color: #ff4500;
            margin-bottom: 15px;
            display: block;
            opacity: 0.5;
        }
        
        .orders-placeholder p {
            font-size: 0.95rem;
            margin: 10px 0;
        }
        
        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }
        
        .button-group .btn {
            flex: 1;
            justify-content: center;
        }
        
        .section-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem;
            letter-spacing: 1px;
            margin-bottom: 24px;
        }
        
        @media (max-width: 1024px) {
            #header { padding: 0 22px; }
            #navbar { display: none; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
            .dashboard-grid { grid-template-columns: 1fr; }
        }
        
        @media (max-width: 600px) {
            .footer-grid { grid-template-columns: 1fr; }
            .dashboard-header { padding: 25px; }
            .dashboard-header h1 { font-size: 2rem; }
            .button-group { flex-direction: column; }
        }
    </style>
</head>
<body>
    <header id="header">
        <a href="../pages/home.html" class="logo">
            <div class="logo-mark">🎧</div>
            <div class="logo-text">Jam<span>Zon</span></div>
        </a>
        <nav>
            <ul id="navbar">
                <li><a href="../pages/home.html">Home</a></li>
                <li><a href="../pages/shop.html">Shop</a></li>
                <li><a href="../pages/about.html">About</a></li>
                <li><a href="../pages/contact.html">Contact</a></li>
            </ul>
        </nav>
        <div class="header-right">
            <a href="logout.php" class="btn" style="padding: 10px 20px; font-size: 0.85rem;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </header>

    <div class="container">
        <div class="dashboard-section">
            <!-- Welcome Header -->
            <div class="dashboard-header">
                <h1>Welcome, <?php echo htmlspecialchars($user_name); ?>! 🎧</h1>
                <p>Manage your account and explore premium audio products</p>
            </div>

            <!-- Dashboard Grid -->
            <div class="dashboard-grid">
                <!-- Profile Card -->
                <div class="card">
                    <h3>
                        <div class="card-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        Profile Information
                    </h3>
                    <div class="profile-info">
                        <div class="info-row">
                            <span class="info-label">Full Name</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_name); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Email Address</span>
                            <span class="info-value"><?php echo htmlspecialchars($user_email); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Member Since</span>
                            <span class="info-value">2025</span>
                        </div>
                    </div>
                </div>

                <!-- Account Actions Card -->
                <div class="card">
                    <h3>
                        <div class="card-icon">
                            <i class="fas fa-cogs"></i>
                        </div>
                        Quick Actions
                    </h3>
                    <div class="profile-info">
                        <p style="color: #6b6b75; font-size: 0.9rem; margin-bottom: 15px;">
                            Access your account settings and preferences:
                        </p>
                        <div class="button-group" style="margin: 0; flex-direction: column;">
                            <a href="../pages/shop.html" class="btn" style="justify-content: center;">
                                <i class="fas fa-shopping-bag"></i> Continue Shopping
                            </a>
                        </div>
                        <p style="color: #6b6b75; font-size: 0.85rem; margin-top: 15px; text-align: center;">
                            <a href="logout.php" style="color: #ff4500;">Sign out from all devices</a>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Orders Section -->
            <div class="section-title">Order History</div>
            <div class="card">
                <div class="orders-placeholder">
                    <i class="fas fa-box"></i>
                    <p><strong>No Orders Yet</strong></p>
                    <p>You haven't placed any orders yet. Start shopping to see your orders here!</p>
                    <a href="../pages/shop.html" class="btn" style="margin-top: 20px; display: inline-flex;">
                        <i class="fas fa-shopping-cart"></i> Browse Products
                    </a>
                </div>
            </div>
        </div>
    </div>

    <footer id="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <div class="logo">
                        <div class="logo-mark">🎧</div>
                        <div class="logo-text">Jam<span>Zon</span></div>
                    </div>
                    <p>Premium audio gear engineered for gamers, creators, and everyday listeners.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h3>Shop</h3>
                    <ul>
                        <li><a href="../pages/shop.html">Gaming Headsets</a></li>
                        <li><a href="../pages/shop.html">Wireless</a></li>
                        <li><a href="../pages/shop.html">Studio</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Support</h3>
                    <ul>
                        <li><a href="#">Track Order</a></li>
                        <li><a href="#">Returns</a></li>
                        <li><a href="../pages/contact.html">Contact Us</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Company</h3>
                    <ul>
                        <li><a href="../pages/about.html">About Us</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>© 2025 JamZon. All rights reserved. Made with ❤️ in Bangalore.</p>
            </div>
        </div>
    </footer>
</body>
</html>
