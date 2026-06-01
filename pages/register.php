<?php
/**
 * JAMZON Audio Store - User Registration Page
 * 
 * Allows new users to create an account by providing:
 * - Full Name
 * - Email Address
 * - Password (with hashing using bcrypt)
 * 
 * Features:
 * - Email validation
 * - Password strength check
 * - Duplicate email prevention
 * - Secure password hashing with password_hash()
 * - Redirects to login after successful registration
 */

session_start();

// If user already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Include database connection
require_once 'db.php';

$error = '';
$success = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get and sanitize input
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validate inputs
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        // Check if email already exists
        $check_email = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check_email->bind_param("s", $email);
        $check_email->execute();
        $result = $check_email->get_result();
        
        if ($result->num_rows > 0) {
            $error = 'Email already registered. Please login or use a different email.';
        } else {
            // Hash password securely
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            
            // Insert user into database
            $insert_user = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $insert_user->bind_param("sss", $name, $email, $hashed_password);
            
            if ($insert_user->execute()) {
                $success = true;
                // Clear form fields
                $name = $email = $password = $confirm_password = '';
            } else {
                $error = 'Registration failed. Please try again later.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | JamZon</title>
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
        
        .page-hero { padding: 80px 0; background: linear-gradient(135deg, #0c0c0e, #1a0500); text-align: center; }
        .page-hero h1 { font-family: 'Bebas Neue', sans-serif; font-size: clamp(2.5rem, 5vw, 4.5rem); letter-spacing: 2px; }
        .page-hero p { color: #6b6b75; font-size: 1rem; margin-top: 10px; }
        
        /* Auth Specific Styles */
        .auth-section { padding: 60px 0 80px; }
        .auth-container { max-width: 500px; margin: 0 auto; }
        .auth-card {
            background: #18181c;
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 20px;
            padding: 40px;
        }
        
        .auth-card h2 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem;
            letter-spacing: 1px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 16px;
        }
        
        .form-group label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #6b6b75;
            margin-bottom: 7px;
        }
        
        .form-group input {
            width: 100%;
            background: #111;
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 12px;
            padding: 12px 16px;
            color: #ede9e0;
            font-family: 'Outfit', sans-serif;
            font-size: 0.9rem;
            outline: none;
            transition: 0.2s;
        }
        
        .form-group input:focus {
            border-color: #ff4500;
            box-shadow: 0 0 0 3px rgba(255, 69, 0, 0.1);
        }
        
        .form-group input::placeholder { color: #6b6b75; }
        
        .submit-btn {
            width: 100%;
            justify-content: center;
            border-radius: 14px;
            padding: 15px;
            margin-top: 10px;
            font-weight: 700;
        }
        
        .auth-link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9rem;
        }
        
        .auth-link a {
            color: #ff4500;
            font-weight: 600;
            transition: 0.2s;
        }
        
        .auth-link a:hover {
            color: #ff7a1a;
            text-decoration: underline;
        }
        
        .alert {
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-error {
            background: rgba(255, 69, 0, 0.1);
            border: 1px solid rgba(255, 69, 0, 0.3);
            color: #ff7a1a;
        }
        
        .alert-success {
            background: rgba(0, 176, 110, 0.1);
            border: 1px solid rgba(0, 176, 110, 0.3);
            color: #00b06e;
        }
        
        .alert i { font-size: 1.1rem; }
        
        @media (max-width: 1024px) {
            #header { padding: 0 22px; }
            #navbar { display: none; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
        
        @media (max-width: 600px) {
            .footer-grid { grid-template-columns: 1fr; }
            .auth-card { padding: 25px; }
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
            <a href="login.php" class="btn" style="padding: 10px 20px; font-size: 0.85rem;"><i class="fas fa-sign-in-alt"></i> Login</a>
        </div>
    </header>

    <div class="page-hero">
        <div class="container">
            <h1>Create Account</h1>
            <p>Join JamZon and explore premium audio gear</p>
        </div>
    </div>

    <div class="container">
        <div class="auth-section">
            <div class="auth-container">
                <div class="auth-card">
                    <h2>Register</h2>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-circle"></i>
                            <span><?php echo htmlspecialchars($error); ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            <span>Registration successful! Redirecting to login...</span>
                        </div>
                        <script>
                            setTimeout(function() {
                                window.location.href = 'login.php';
                            }, 2000);
                        </script>
                    <?php else: ?>
                        <form method="POST">
                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input type="text" id="name" name="name" placeholder="Rahul Sharma" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" placeholder="rahul@example.com" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" id="password" name="password" placeholder="At least 6 characters" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="confirm_password">Confirm Password</label>
                                <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password" required>
                            </div>
                            
                            <button type="submit" class="btn submit-btn">
                                <i class="fas fa-user-plus"></i> Create Account
                            </button>
                        </form>
                    <?php endif; ?>
                    
                    <div class="auth-link">
                        Already have an account? <a href="login.php">Login here</a>
                    </div>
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
