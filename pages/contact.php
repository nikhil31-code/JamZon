<?php
/**
 * JAMZON Audio Store - Contact Form Page
 * 
 * Allows visitors to submit contact form messages which are stored in the database.
 * 
 * Features:
 * - Form validation (name, email, message required)
 * - Email format validation
 * - Database storage of submissions
 * - Success/Error messages
 * - Preserved design from original contact.html
 */

// Include database connection
require_once 'db.php';

$success = false;
$error = '';
$form_data = array();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get and sanitize input
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $topic = trim($_POST['topic'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Combine first and last name
    $full_name = $first_name . ' ' . $last_name;
    
    // Validate inputs
    if (empty($first_name) || empty($email) || empty($message)) {
        $error = 'Please fill in all required fields (First Name, Email, Message).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Prepare message with additional details
        $full_message = "Topic: " . $topic . "\n\n" . $message;
        if (!empty($phone)) {
            $full_message = "Phone: " . $phone . "\n" . $full_message;
        }
        
        // Insert contact submission into database
        $insert_contact = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
        $insert_contact->bind_param("sss", $full_name, $email, $full_message);
        
        if ($insert_contact->execute()) {
            $success = true;
            // Clear form fields after successful submission
            $form_data = array();
        } else {
            $error = 'Failed to send message. Please try again later.';
        }
    }
    
    // Store form data for potential re-display
    if (!$success) {
        $form_data = array(
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'phone' => $phone,
            'topic' => $topic,
            'message' => $message
        );
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | JamZon</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{background:#0c0c0e;color:#ede9e0;font-family:'Outfit',sans-serif;overflow-x:hidden;}
        a{text-decoration:none;color:inherit;}
        ul{list-style:none;}
        ::-webkit-scrollbar{width:5px;}
        ::-webkit-scrollbar-track{background:#0c0c0e;}
        ::-webkit-scrollbar-thumb{background:#ff4500;border-radius:3px;}
        
        .container{max-width:1200px;margin:0 auto;padding:0 24px;}
        
        .btn{display:inline-flex;align-items:center;gap:8px;background:#ff4500;color:#fff;padding:13px 30px;border-radius:40px;font-weight:600;cursor:pointer;transition:all .3s;border:none;box-shadow:0 0 24px rgba(255,69,0,.3);font-family:'Outfit',sans-serif;font-size:.92rem;}
        .btn:hover{background:#ff7a1a;transform:translateY(-2px);}
        
        .btn-outline{display:inline-flex;align-items:center;gap:8px;background:transparent;color:#ede9e0;padding:12px 28px;border-radius:40px;font-weight:500;cursor:pointer;border:1px solid rgba(255,255,255,.12);transition:all .3s;font-family:'Outfit',sans-serif;font-size:.92rem;}
        
        .section-label{display:inline-flex;align-items:center;gap:8px;font-size:.7rem;letter-spacing:3px;text-transform:uppercase;color:#ff4500;margin-bottom:10px;}
        .section-label::before{content:'';width:18px;height:1.5px;background:#ff4500;}
        
        .section-title{font-family:'Bebas Neue',sans-serif;font-size:clamp(2rem,5vw,3.2rem);letter-spacing:1px;color:#fff;}
        
        #header{display:flex;align-items:center;justify-content:space-between;padding:0 44px;height:66px;background:rgba(12,12,14,.9);backdrop-filter:blur(16px);box-shadow:0 1px 0 rgba(255,255,255,.07);position:sticky;top:0;z-index:1000;}
        
        .logo{display:flex;align-items:center;gap:10px;}
        .logo-mark{width:34px;height:34px;background:#ff4500;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:1rem;box-shadow:0 0 18px rgba(255,69,0,.4);}
        .logo-text{font-family:'Bebas Neue',sans-serif;font-size:1.7rem;letter-spacing:3px;}
        .logo-text span{color:#ff4500;}
        
        #navbar{display:flex;align-items:center;gap:2px;}
        #navbar li a{display:block;padding:7px 13px;border-radius:8px;font-size:.88rem;font-weight:500;color:#6b6b75;transition:.2s;}
        #navbar li a:hover,#navbar li a.active{color:#fff;background:rgba(255,255,255,.05);}
        
        .header-right{display:flex;align-items:center;gap:10px;}
        .search-bar{display:flex;align-items:center;gap:8px;background:#18181c;border:1px solid rgba(255,255,255,.07);border-radius:30px;padding:8px 15px;transition:.3s;}
        .search-bar:focus-within{border-color:#ff4500;}
        .search-bar i{color:#6b6b75;font-size:.8rem;}
        .search-bar input{background:transparent;border:none;color:#ede9e0;outline:none;width:170px;font-family:'Outfit',sans-serif;font-size:.85rem;}
        .search-bar input::placeholder{color:#6b6b75;}
        
        .cart-icon{position:relative;width:38px;height:38px;background:#18181c;border:1px solid rgba(255,255,255,.07);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#6b6b75;font-size:.88rem;cursor:pointer;}
        .cart-count{position:absolute;top:-5px;right:-5px;background:#ff4500;color:#fff;font-size:.56rem;font-weight:700;width:16px;height:16px;border-radius:50%;display:flex;align-items:center;justify-content:center;}
        
        .ham{display:none;flex-direction:column;gap:5px;cursor:pointer;}
        .ham span{display:block;width:22px;height:2px;background:#ede9e0;border-radius:2px;}
        
        .mob-menu{display:none;position:fixed;inset:0;background:rgba(12,12,14,.97);backdrop-filter:blur(24px);z-index:2000;flex-direction:column;align-items:center;justify-content:center;gap:20px;}
        .mob-menu.open{display:flex;}
        .mob-menu a{font-family:'Bebas Neue',sans-serif;font-size:3rem;letter-spacing:3px;color:#ede9e0;transition:.2s;}
        .mob-menu a:hover{color:#ff4500;}
        
        .mob-close{position:absolute;top:20px;right:20px;background:#18181c;border:1px solid rgba(255,255,255,.07);color:#ede9e0;width:42px;height:42px;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;}
        
        .page-hero{padding:80px 0;background:linear-gradient(135deg,#0c0c0e,#1a0500);text-align:center;position:relative;overflow:hidden;}
        .page-hero::before{content:'';position:absolute;width:400px;height:400px;background:radial-gradient(circle,rgba(255,69,0,.1),transparent 70%);top:50%;left:50%;transform:translate(-50%,-50%);border-radius:50%;pointer-events:none;}
        .page-hero h1{font-family:'Bebas Neue',sans-serif;font-size:clamp(2.5rem,5vw,4.5rem);letter-spacing:2px;position:relative;z-index:1;}
        .page-hero p{color:#6b6b75;font-size:1rem;margin-top:10px;position:relative;z-index:1;max-width:600px;margin-left:auto;margin-right:auto;}
        
        #footer{background:#111113;border-top:1px solid rgba(255,255,255,.07);padding:64px 0 0;}
        .footer-grid{display:grid;grid-template-columns:1.5fr 1fr 1fr 1fr;gap:40px;padding-bottom:48px;border-bottom:1px solid rgba(255,255,255,.07);}
        .footer-brand p{color:#6b6b75;font-size:.86rem;line-height:1.75;margin:14px 0 18px;max-width:240px;}
        .social-icons{display:flex;gap:9px;}
        .social-icons a{width:34px;height:34px;background:#18181c;border:1px solid rgba(255,255,255,.07);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.8rem;transition:.2s;}
        .social-icons a:hover{background:#ff4500;border-color:#ff4500;color:#fff;}
        
        .footer-col h3{font-size:.78rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;margin-bottom:16px;color:#fff;}
        .footer-col ul li{margin-bottom:9px;}
        .footer-col ul li a{color:#6b6b75;font-size:.86rem;transition:.2s;}
        .footer-col ul li a:hover{color:#ff4500;}
        
        .copyright{display:flex;justify-content:space-between;align-items:center;padding:20px 0;flex-wrap:wrap;gap:10px;}
        .copyright p{color:#6b6b75;font-size:.8rem;}
        .copyright a{color:#ff4500;}
        
        .toast-wrap{position:fixed;bottom:22px;right:22px;display:flex;flex-direction:column;gap:9px;z-index:9990;}
        .toast{background:#18181c;border:1px solid rgba(255,255,255,.07);border-left:3px solid #ff4500;border-radius:11px;padding:12px 17px;display:flex;align-items:center;gap:10px;font-size:.85rem;box-shadow:0 10px 28px rgba(0,0,0,.5);animation:tIn .3s ease,tOut .4s ease 2.6s forwards;max-width:280px;}
        @keyframes tIn{from{transform:translateX(110%);opacity:0}to{transform:translateX(0);opacity:1}}
        @keyframes tOut{to{opacity:0;transform:translateX(110%)}}
        .toast i{color:#ff4500;}
        .toast.success{border-left-color:#00b06e;}
        .toast.success i{color:#00b06e;}
        
        .reveal{opacity:0;transform:translateY(24px);transition:.6s ease;}
        .reveal.in{opacity:1;transform:translateY(0);}
        
        @media(max-width:1024px){#header{padding:0 22px;}#navbar,.search-bar{display:none;}.ham{display:flex;}.footer-grid{grid-template-columns:1fr 1fr;}}
        @media(max-width:600px){.footer-grid{grid-template-columns:1fr;}}
        
        .contact-section{padding:80px 0;}
        .contact-grid{display:grid;grid-template-columns:1fr 1.5fr;gap:48px;}
        
        .contact-info{display:flex;flex-direction:column;gap:16px;}
        .info-card{background:#18181c;border:1px solid rgba(255,255,255,.07);border-radius:16px;padding:24px;display:flex;align-items:flex-start;gap:16px;transition:.2s;}
        .info-card:hover{border-color:rgba(255,69,0,.3);}
        
        .ic-icon{width:48px;height:48px;background:rgba(255,69,0,.1);border:1px solid rgba(255,69,0,.2);border-radius:12px;display:flex;align-items:center;justify-content:center;color:#ff4500;font-size:1.1rem;flex-shrink:0;}
        
        .ic-text h4{font-weight:700;font-size:.95rem;margin-bottom:5px;}
        .ic-text p{color:#6b6b75;font-size:.87rem;line-height:1.6;}
        .ic-text a{color:#ff4500;}
        
        .social-row{display:flex;gap:10px;margin-top:8px;}
        .social-row a{width:38px;height:38px;background:#18181c;border:1px solid rgba(255,255,255,.07);border-radius:10px;display:flex;align-items:center;justify-content:center;transition:.2s;}
        .social-row a:hover{background:#ff4500;border-color:#ff4500;color:#fff;}
        
        .hours-card{background:#18181c;border:1px solid rgba(255,255,255,.07);border-radius:16px;padding:24px;}
        .hours-card h4{font-weight:700;font-size:.95rem;margin-bottom:14px;}
        .hours-row{display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid rgba(255,255,255,.05);font-size:.87rem;}
        .hours-row:last-child{border-bottom:none;}
        .hours-row span:first-child{color:#6b6b75;}
        
        .form-card{background:#18181c;border:1px solid rgba(255,255,255,.07);border-radius:20px;padding:36px;}
        .form-card h3{font-family:'Bebas Neue',sans-serif;font-size:1.8rem;letter-spacing:1px;margin-bottom:24px;}
        
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;}
        .form-group{margin-bottom:16px;}
        .form-group label{display:block;font-size:.78rem;font-weight:600;text-transform:uppercase;letter-spacing:1px;color:#6b6b75;margin-bottom:7px;}
        .form-group input,.form-group select,.form-group textarea{width:100%;background:#111;border:1px solid rgba(255,255,255,.07);border-radius:12px;padding:12px 16px;color:#ede9e0;font-family:'Outfit',sans-serif;font-size:.9rem;outline:none;transition:.2s;resize:none;}
        .form-group input:focus,.form-group select:focus,.form-group textarea:focus{border-color:#ff4500;box-shadow:0 0 0 3px rgba(255,69,0,.1);}
        .form-group input::placeholder,.form-group textarea::placeholder{color:#6b6b75;}
        .form-group select option{background:#18181c;}
        
        .submit-btn{width:100%;justify-content:center;border-radius:14px;padding:15px;}
        
        .alert{padding:14px 16px;border-radius:12px;margin-bottom:20px;font-size:.9rem;display:flex;align-items:center;gap:10px;}
        .alert-error{background:rgba(255,69,0,.1);border:1px solid rgba(255,69,0,.3);color:#ff7a1a;}
        .alert-success{background:rgba(0,176,110,.1);border:1px solid rgba(0,176,110,.3);color:#00b06e;}
        .alert i{font-size:1.1rem;}
        
        .map-section{padding:0 0 80px;}
        .map-box{background:#18181c;border:1px solid rgba(255,255,255,.07);border-radius:20px;height:280px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px;}
        .map-box .map-pin{font-size:4rem;}
        .map-box h4{font-size:1rem;font-weight:700;}
        .map-box p{font-size:.88rem;color:#6b6b75;}
        
        @media(max-width:1024px){.contact-grid{grid-template-columns:1fr;}}
        @media(max-width:600px){.form-row{grid-template-columns:1fr;}}
    </style>
</head>
<body>
    <header id="header">
        <a href="home.html" class="logo">
            <div class="logo-mark">🎧</div>
            <div class="logo-text">Jam<span>Zon</span></div>
        </a>
        <nav>
            <ul id="navbar">
                <li><a href="home.html">Home</a></li>
                <li><a href="shop.html">Shop</a></li>
                <li><a href="download.html">Download</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="blog.html">Blog</a></li>
                <li><a href="contact.php" class='active'>Contact</a></li>
            </ul>
        </nav>
        <div class="header-right">
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search audio gear…"/>
            </div>
            <a href="cart.html" class="cart-icon">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-count" id="cartCount">0</span>
            </a>
            <div class="ham" id="ham">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </header>
    
    <div class="mob-menu" id="mobMenu">
        <button class="mob-close" id="mobClose">
            <i class="fas fa-times"></i>
        </button>
        <a href="home.html">Home</a>
        <a href="shop.html">Shop</a>
        <a href="download.html">Download</a>
        <a href="about.html">About</a>
        <a href="blog.html">Blog</a>
        <a href="contact.php">Contact</a>
        <a href="cart.html">Cart</a>
    </div>
    
    <div class="page-hero">
        <div class="container">
            <div class="section-label" style="justify-content:center">Get In Touch</div>
            <h1>Contact Us</h1>
            <p>We'd love to hear from you — support, partnerships, or just to say hi!</p>
        </div>
    </div>

    <div class="container">
        <div class="contact-section">
            <div class="contact-grid">
                <!-- Contact Information -->
                <div class="contact-info reveal">
                    <div class="info-card">
                        <div class="ic-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="ic-text">
                            <h4>Our Office</h4>
                            <p>42, 5th Cross, Koramangala 4th Block<br>Bangalore, Karnataka 560034</p>
                        </div>
                    </div>
                    <div class="info-card">
                        <div class="ic-icon"><i class="fas fa-phone"></i></div>
                        <div class="ic-text">
                            <h4>Phone</h4>
                            <p><a href="tel:+918001234567">+91 800 123 4567</a><br>Mon–Sat, 9am–7pm</p>
                        </div>
                    </div>
                    <div class="info-card">
                        <div class="ic-icon"><i class="fas fa-envelope"></i></div>
                        <div class="ic-text">
                            <h4>Email</h4>
                            <p><a href="mailto:support@jamzon.in">support@jamzon.in</a><br>We reply within 24 hours</p>
                        </div>
                    </div>
                    <div class="info-card">
                        <div class="ic-icon"><i class="fas fa-hashtag"></i></div>
                        <div class="ic-text">
                            <h4>Follow Us</h4>
                            <div class="social-row">
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-youtube"></i></a>
                                <a href="#"><i class="fab fa-discord"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="hours-card">
                        <h4>Support Hours</h4>
                        <div class="hours-row">
                            <span>Monday – Friday</span>
                            <span>9am – 7pm</span>
                        </div>
                        <div class="hours-row">
                            <span>Saturday</span>
                            <span>10am – 5pm</span>
                        </div>
                        <div class="hours-row">
                            <span>Sunday</span>
                            <span>Closed</span>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="form-card reveal">
                    <h3>Send Us a Message</h3>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-circle"></i>
                            <span><?php echo htmlspecialchars($error); ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            <span>✓ Message sent successfully! We'll reply within 24 hours.</span>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="form-row">
                            <div class="form-group">
                                <label>First Name *</label>
                                <input type="text" name="first_name" placeholder="Rahul" value="<?php echo htmlspecialchars($form_data['first_name'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Last Name</label>
                                <input type="text" name="last_name" placeholder="Sharma" value="<?php echo htmlspecialchars($form_data['last_name'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="email" name="email" placeholder="rahul@example.com" value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" name="phone" placeholder="+91 99999 00000" value="<?php echo htmlspecialchars($form_data['phone'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Topic</label>
                            <select name="topic">
                                <option value="General Enquiry" <?php echo (($form_data['topic'] ?? '') == 'General Enquiry') ? 'selected' : ''; ?>>Select a topic</option>
                                <option value="Order / Shipping" <?php echo (($form_data['topic'] ?? '') == 'Order / Shipping') ? 'selected' : ''; ?>>Order / Shipping</option>
                                <option value="Product Support" <?php echo (($form_data['topic'] ?? '') == 'Product Support') ? 'selected' : ''; ?>>Product Support</option>
                                <option value="Returns / Warranty" <?php echo (($form_data['topic'] ?? '') == 'Returns / Warranty') ? 'selected' : ''; ?>>Returns / Warranty</option>
                                <option value="General Enquiry" <?php echo (($form_data['topic'] ?? '') == 'General Enquiry') ? 'selected' : ''; ?>>General Enquiry</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Message *</label>
                            <textarea rows="5" name="message" placeholder="Tell us how we can help…" required><?php echo htmlspecialchars($form_data['message'] ?? ''); ?></textarea>
                        </div>
                        <button type="submit" class="btn submit-btn">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Map Section -->
        <div class="map-section">
            <div class="map-box reveal">
                <div class="map-pin">📍</div>
                <h4>JamZon HQ — Koramangala, Bangalore</h4>
                <p>42, 5th Cross, Koramangala 4th Block, Karnataka 560034</p>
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
                        <a href="#"><i class="fab fa-discord"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h3>Shop</h3>
                    <ul>
                        <li><a href="shop.html">Gaming Headsets</a></li>
                        <li><a href="shop.html">Wireless</a></li>
                        <li><a href="shop.html">Studio</a></li>
                        <li><a href="shop.html">Earbuds</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Support</h3>
                    <ul>
                        <li><a href="#">Track Order</a></li>
                        <li><a href="#">Returns</a></li>
                        <li><a href="download.html">Downloads</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Company</h3>
                    <ul>
                        <li><a href="about.html">About Us</a></li>
                        <li><a href="blog.html">Blog</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>© 2025 JamZon. All rights reserved. Made with ❤️ in Bangalore.</p>
                <p><a href="#">Privacy</a> &nbsp;·&nbsp; <a href="#">Terms</a></p>
            </div>
        </div>
    </footer>

    <div class="toast-wrap" id="toastWrap"></div>

    <script>
        // Get cart count from localStorage
        function getCart(){
            try{
                return JSON.parse(localStorage.getItem('jamzon_cart'))||[];
            }catch{
                return [];
            }
        }

        // Update cart badge
        function updateBadge(){
            document.getElementById('cartCount').textContent=getCart().reduce((s,i)=>s+(i.qty||1),0);
        }

        updateBadge();

        // Mobile menu toggle
        document.getElementById('ham').addEventListener('click',()=>document.getElementById('mobMenu').classList.add('open'));
        document.getElementById('mobClose').addEventListener('click',()=>document.getElementById('mobMenu').classList.remove('open'));

        // Scroll reveal animation
        const obs=new IntersectionObserver(entries=>{
            entries.forEach(e=>{
                if(e.isIntersecting){
                    e.target.classList.add('in');
                    obs.unobserve(e.target);
                }
            });
        },{threshold:0.1});
        document.querySelectorAll('.reveal').forEach(el=>obs.observe(el));
    </script>
</body>
</html>
