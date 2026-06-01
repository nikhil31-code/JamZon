<?php
/**
 * JAMZON Audio Store - Dynamic Shop Page
 * 
 * Displays products loaded dynamically from MySQL database.
 * 
 * Features:
 * - Product loading from database
 * - Category filtering
 * - Product search functionality
 * - Dynamic product cards with add-to-cart button
 * - LocalStorage cart integration
 * - Preserved shop.html design and styling
 */

// Include database connection
require_once 'db.php';

// Initialize filter variables
$selected_category = isset($_GET['category']) ? trim($_GET['category']) : 'All Products';
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

// Get all unique categories for filter
$categories_result = $conn->query("SELECT DISTINCT category FROM products ORDER BY category");
$categories = array('All Products');
if ($categories_result) {
    while ($row = $categories_result->fetch_assoc()) {
        $categories[] = $row['category'];
    }
}

// Build query to get products
$query = "SELECT * FROM products WHERE 1=1";
$params = array();
$types = '';

// Filter by category
if ($selected_category !== 'All Products') {
    $query .= " AND category = ?";
    $params[] = $selected_category;
    $types .= 's';
}

// Filter by search query
if (!empty($search_query)) {
    $query .= " AND (name LIKE ? OR description LIKE ? OR brand LIKE ?)";
    $search_term = '%' . $search_query . '%';
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
    $types .= 'sss';
}

$query .= " ORDER BY id";

// Prepare and execute query
$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products_result = $stmt->get_result();
$products = array();
while ($row = $products_result->fetch_assoc()) {
    $products[] = $row;
}

// Count products in each category
$category_counts = array();
$category_counts['All Products'] = count($products);
if ($selected_category === 'All Products') {
    $all_categories_result = $conn->query("SELECT category, COUNT(*) as count FROM products GROUP BY category");
    if ($all_categories_result) {
        while ($row = $all_categories_result->fetch_assoc()) {
            $category_counts[$row['category']] = $row['count'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Shop | JamZon</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #0c0c0e; color: #ede9e0; font-family: 'Outfit', sans-serif; overflow-x: hidden; }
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
            transition: all .3s;
            border: none;
            box-shadow: 0 0 24px rgba(255, 69, 0, .3);
            font-family: 'Outfit', sans-serif;
            font-size: .92rem;
        }
        
        .btn:hover { background: #ff7a1a; transform: translateY(-2px); }
        
        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: .7rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #ff4500;
            margin-bottom: 10px;
        }
        
        .section-label::before { content: ''; width: 18px; height: 1.5px; background: #ff4500; }
        
        .section-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(2rem, 5vw, 3.2rem);
            letter-spacing: 1px;
            color: #fff;
        }
        
        #header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 44px;
            height: 66px;
            background: rgba(12, 12, 14, .9);
            backdrop-filter: blur(16px);
            box-shadow: 0 1px 0 rgba(255, 255, 255, .07);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .logo { display: flex; align-items: center; gap: 10px; }
        .logo-mark {
            width: 34px;
            height: 34px;
            background: #ff4500;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            box-shadow: 0 0 18px rgba(255, 69, 0, .4);
        }
        
        .logo-text {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.7rem;
            letter-spacing: 3px;
        }
        
        .logo-text span { color: #ff4500; }
        
        #navbar { display: flex; align-items: center; gap: 2px; }
        #navbar li a {
            display: block;
            padding: 7px 13px;
            border-radius: 8px;
            font-size: .88rem;
            font-weight: 500;
            color: #6b6b75;
            transition: .2s;
        }
        
        #navbar li a:hover,
        #navbar li a.active {
            color: #fff;
            background: rgba(255, 255, 255, .05);
        }
        
        .header-right { display: flex; align-items: center; gap: 10px; }
        
        .search-bar {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #18181c;
            border: 1px solid rgba(255, 255, 255, .07);
            border-radius: 30px;
            padding: 8px 15px;
        }
        
        .search-bar:focus-within { border-color: #ff4500; }
        .search-bar i { color: #6b6b75; font-size: .8rem; }
        .search-bar input {
            background: transparent;
            border: none;
            color: #ede9e0;
            outline: none;
            width: 170px;
            font-family: 'Outfit', sans-serif;
            font-size: .85rem;
        }
        
        .search-bar input::placeholder { color: #6b6b75; }
        
        .cart-icon {
            position: relative;
            width: 38px;
            height: 38px;
            background: #18181c;
            border: 1px solid rgba(255, 255, 255, .07);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b6b75;
            font-size: .88rem;
            cursor: pointer;
        }
        
        .cart-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ff4500;
            color: #fff;
            font-size: .56rem;
            font-weight: 700;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .ham { display: none; flex-direction: column; gap: 5px; cursor: pointer; }
        .ham span { display: block; width: 22px; height: 2px; background: #ede9e0; border-radius: 2px; }
        
        .mob-menu {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(12, 12, 14, .97);
            backdrop-filter: blur(24px);
            z-index: 2000;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 20px;
        }
        
        .mob-menu.open { display: flex; }
        .mob-menu a {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 3rem;
            letter-spacing: 3px;
            color: #ede9e0;
            transition: .2s;
        }
        
        .mob-menu a:hover { color: #ff4500; }
        
        .mob-close {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #18181c;
            border: 1px solid rgba(255, 255, 255, .07);
            color: #ede9e0;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        
        .page-hero {
            padding: 80px 0;
            background: linear-gradient(135deg, #0c0c0e, #1a0500);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .page-hero::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255, 69, 0, .1), transparent 70%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border-radius: 50%;
        }
        
        .page-hero h1 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(2.5rem, 5vw, 4.5rem);
            letter-spacing: 2px;
            position: relative;
            z-index: 1;
        }
        
        .page-hero p {
            color: #6b6b75;
            font-size: 1rem;
            margin-top: 10px;
            position: relative;
            z-index: 1;
        }
        
        #footer {
            background: #111113;
            border-top: 1px solid rgba(255, 255, 255, .07);
            padding: 64px 0 0;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1fr;
            gap: 40px;
            padding-bottom: 48px;
            border-bottom: 1px solid rgba(255, 255, 255, .07);
        }
        
        .footer-brand p {
            color: #6b6b75;
            font-size: .86rem;
            line-height: 1.75;
            margin: 14px 0 18px;
            max-width: 240px;
        }
        
        .social-icons { display: flex; gap: 9px; }
        .social-icons a {
            width: 34px;
            height: 34px;
            background: #18181c;
            border: 1px solid rgba(255, 255, 255, .07);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .8rem;
            transition: .2s;
        }
        
        .social-icons a:hover {
            background: #ff4500;
            border-color: #ff4500;
            color: #fff;
        }
        
        .footer-col h3 {
            font-size: .78rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 16px;
            color: #fff;
        }
        
        .footer-col ul li { margin-bottom: 9px; }
        .footer-col ul li a {
            color: #6b6b75;
            font-size: .86rem;
            transition: .2s;
        }
        
        .footer-col ul li a:hover { color: #ff4500; }
        
        .copyright {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .copyright p { color: #6b6b75; font-size: .8rem; }
        .copyright a { color: #ff4500; }
        
        .toast-wrap {
            position: fixed;
            bottom: 22px;
            right: 22px;
            display: flex;
            flex-direction: column;
            gap: 9px;
            z-index: 9990;
        }
        
        .toast {
            background: #18181c;
            border: 1px solid rgba(255, 255, 255, .07);
            border-left: 3px solid #ff4500;
            border-radius: 11px;
            padding: 12px 17px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: .85rem;
            box-shadow: 0 10px 28px rgba(0, 0, 0, .5);
            animation: tIn .3s ease, tOut .4s ease 2.6s forwards;
            max-width: 280px;
        }
        
        @keyframes tIn { from { transform: translateX(110%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @keyframes tOut { to { opacity: 0; transform: translateX(110%); } }
        
        .toast i { color: #ff4500; }
        
        .reveal { opacity: 0; transform: translateY(24px); transition: .6s ease; }
        .reveal.in { opacity: 1; transform: translateY(0); }
        
        @media(max-width: 1024px) {
            #header { padding: 0 22px; }
            #navbar, .search-bar { display: none; }
            .ham { display: flex; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
        
        @media(max-width: 600px) { .footer-grid { grid-template-columns: 1fr; } }
        
        /* Shop Page Specific Styles */
        .shop-layout {
            display: grid;
            grid-template-columns: 260px 1fr;
            gap: 32px;
            padding: 60px 0;
        }
        
        .sidebar { position: sticky; top: 86px; height: fit-content; }
        
        .filter-card {
            background: #18181c;
            border: 1px solid rgba(255, 255, 255, .07);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 16px;
        }
        
        .filter-card h4 {
            font-size: .78rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #fff;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, .07);
        }
        
        .filter-option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 0;
            cursor: pointer;
        }
        
        .filter-option input[type=checkbox] {
            accent-color: #ff4500;
            width: 15px;
            height: 15px;
        }
        
        .filter-option label {
            font-size: .87rem;
            color: #ede9e0;
            cursor: pointer;
        }
        
        .filter-option .count {
            margin-left: auto;
            font-size: .72rem;
            color: #6b6b75;
        }
        
        .filter-btn-row {
            display: flex;
            gap: 8px;
            margin-top: 12px;
        }
        
        .filter-btn-row button {
            flex: 1;
            padding: 8px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-family: 'Outfit', sans-serif;
            font-size: .82rem;
            font-weight: 600;
        }
        
        .apply-btn {
            background: #ff4500;
            color: #fff;
        }
        
        .clear-btn {
            background: #111;
            color: #6b6b75;
            border: 1px solid rgba(255, 255, 255, .07) !important;
        }
        
        .p-tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }
        
        .p-tab {
            padding: 6px 16px;
            border-radius: 30px;
            font-size: .82rem;
            font-weight: 500;
            border: 1px solid rgba(255, 255, 255, .07);
            background: transparent;
            color: #6b6b75;
            cursor: pointer;
            transition: .2s;
            font-family: 'Outfit', sans-serif;
        }
        
        .p-tab.active, .p-tab:hover {
            background: #ff4500;
            border-color: #ff4500;
            color: #fff;
        }
        
        .shop-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }
        
        .shop-count { font-size: .87rem; color: #6b6b75; }
        
        .sort-sel {
            background: #18181c;
            border: 1px solid rgba(255, 255, 255, .07);
            color: #ede9e0;
            padding: 8px 14px;
            border-radius: 10px;
            font-family: 'Outfit', sans-serif;
            font-size: .85rem;
            outline: none;
            cursor: pointer;
        }
        
        .pro-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
            gap: 18px;
        }
        
        .pro {
            background: #18181c;
            border: 1px solid rgba(255, 255, 255, .07);
            border-radius: 16px;
            overflow: hidden;
            cursor: pointer;
            transition: all .3s;
            position: relative;
        }
        
        .pro:hover {
            border-color: rgba(255, 69, 0, .3);
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, .5);
        }
        
        .product-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: #ff4500;
            color: #fff;
            font-size: .67rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            text-transform: uppercase;
            z-index: 2;
        }
        
        .wish-btn {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 2;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: rgba(12, 12, 14, .7);
            border: 1px solid rgba(255, 255, 255, .07);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b6b75;
            font-size: .76rem;
            cursor: pointer;
            transition: .2s;
        }
        
        .wish-btn:hover, .wish-btn.on {
            color: #e6006e;
            border-color: #e6006e;
        }
        
        .pro-img {
            background: #111113;
            height: 180px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 10px;
        }
        
        .pro-img img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform .4s;
            filter: drop-shadow(0 8px 16px rgba(0, 0, 0, .5));
        }
        
        .pro:hover .pro-img img { transform: scale(1.1) rotate(-3deg); }
        
        .pro .des { padding: 14px 14px 0; }
        .pro .des .brand {
            font-size: .68rem;
            color: #ff4500;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .pro .des h5 {
            font-size: .9rem;
            font-weight: 600;
            color: #fff;
            margin: 4px 0 5px;
        }
        
        .star {
            color: #ffb400;
            font-size: .74rem;
            margin-bottom: 4px;
        }
        
        .star span {
            color: #6b6b75;
            font-size: .7rem;
            margin-left: 3px;
        }
        
        .pro-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px 13px;
        }
        
        .pro .price {
            font-size: 1rem;
            font-weight: 700;
            color: #fff;
        }
        
        .pro .price-old {
            font-size: .74rem;
            color: #6b6b75;
            text-decoration: line-through;
            margin-left: 4px;
        }
        
        .cart-btn-round {
            width: 34px;
            height: 34px;
            background: #ff4500;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: .8rem;
            border: none;
            cursor: pointer;
            transition: all .25s;
        }
        
        .cart-btn-round:hover { background: #ff7a1a; transform: scale(1.1); }
        .cart-btn-round.added { background: #00b06e; }
        
        @media(max-width: 1024px) {
            .shop-layout { grid-template-columns: 1fr; }
            .sidebar { position: static; }
        }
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
                <li><a href="shop.php" class='active'>Shop</a></li>
                <li><a href="download.html">Download</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="blog.html">Blog</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
        <div class="header-right">
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search audio gear…" id="headerSearchInput"/>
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
        <a href="shop.php">Shop</a>
        <a href="download.html">Download</a>
        <a href="about.html">About</a>
        <a href="blog.html">Blog</a>
        <a href="contact.php">Contact</a>
        <a href="cart.html">Cart</a>
    </div>
    
    <div class="page-hero">
        <div class="container">
            <div class="section-label" style="justify-content:center">Our Store</div>
            <h1>Shop All Products</h1>
            <p>Explore our full range of premium audio gear</p>
        </div>
    </div>

    <div class="container">
        <div class="shop-layout">
            <!-- Sidebar with Filters -->
            <aside class="sidebar">
                <div class="filter-card">
                    <h4>Categories</h4>
                    <?php foreach ($categories as $cat): ?>
                        <div class="filter-option">
                            <input type="checkbox" id="cat_<?php echo htmlspecialchars(str_replace(' ', '_', $cat)); ?>" 
                                   class="category-filter" value="<?php echo htmlspecialchars($cat); ?>"
                                   <?php echo ($selected_category === $cat) ? 'checked' : ''; ?>>
                            <label for="cat_<?php echo htmlspecialchars(str_replace(' ', '_', $cat)); ?>">
                                <?php echo htmlspecialchars($cat); ?>
                            </label>
                            <span class="count">
                                <?php echo isset($category_counts[$cat]) ? $category_counts[$cat] : 0; ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="filter-card">
                    <h4>Search</h4>
                    <form method="GET" style="display: flex; flex-direction: column; gap: 10px;">
                        <input type="text" name="search" placeholder="Product name..." style="padding: 8px; background: #111; border: 1px solid rgba(255,255,255,.07); border-radius: 8px; color: #ede9e0; font-family: 'Outfit', sans-serif;" 
                               value="<?php echo htmlspecialchars($search_query); ?>">
                        <button type="submit" class="apply-btn" style="border: none; padding: 10px; border-radius: 8px; font-family: 'Outfit', sans-serif;">Search</button>
                    </form>
                </div>
            </aside>

            <!-- Products Grid -->
            <div>
                <!-- Shop Top Info -->
                <div class="shop-top">
                    <div class="shop-count">
                        Showing <strong><?php echo count($products); ?></strong> products
                        <?php if (!empty($search_query)): ?>
                            for "<strong><?php echo htmlspecialchars($search_query); ?></strong>"
                        <?php endif; ?>
                    </div>
                    <select class="sort-sel" id="sortSelect">
                        <option value="default">Sort By</option>
                        <option value="price-low">Price: Low to High</option>
                        <option value="price-high">Price: High to Low</option>
                        <option value="name">Product Name</option>
                    </select>
                </div>

                <!-- Products Container -->
                <div class="pro-container" id="productsContainer">
                    <?php if (count($products) > 0): ?>
                        <?php foreach ($products as $product): ?>
                            <div class="pro" data-price="<?php echo htmlspecialchars($product['price']); ?>" data-name="<?php echo htmlspecialchars($product['name']); ?>">
                                <div class="product-badge"><?php echo htmlspecialchars($product['category']); ?></div>
                                <button class="wish-btn"><i class="fas fa-heart"></i></button>
                                
                                <div class="pro-img">
                                    <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                </div>
                                
                                <div class="des">
                                    <div class="brand"><?php echo htmlspecialchars($product['brand'] ?? 'JamZon Audio'); ?></div>
                                    <h5><?php echo htmlspecialchars($product['name']); ?></h5>
                                    <div class="star">
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                                        <span>(124)</span>
                                    </div>
                                </div>
                                
                                <div class="pro-foot">
                                    <span class="price">₹<?php echo number_format($product['price'], 0, '.', ','); ?><span class="price-old">₹<?php echo number_format($product['price'] * 1.4, 0, '.', ','); ?></span></span>
                                    <button class="cart-btn-round add-to-cart-btn" data-product-id="<?php echo htmlspecialchars($product['id']); ?>" data-product-name="<?php echo htmlspecialchars($product['name']); ?>" data-product-price="<?php echo htmlspecialchars($product['price']); ?>" data-product-img="<?php echo htmlspecialchars($product['image']); ?>">
                                        <i class="fas fa-shopping-cart"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="grid-column: 1/-1; text-align: center; padding: 40px; color: #6b6b75;">
                            <p style="font-size: 1.1rem; margin-bottom: 10px;">No products found</p>
                            <p>Try adjusting your filters or search terms</p>
                        </div>
                    <?php endif; ?>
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
                        <a href="#"><i class="fab fa-discord"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h3>Shop</h3>
                    <ul>
                        <li><a href="shop.php">Gaming Headsets</a></li>
                        <li><a href="shop.php">Wireless</a></li>
                        <li><a href="shop.php">Studio</a></li>
                        <li><a href="shop.php">Earbuds</a></li>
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
        // ===== Cart Management Functions =====
        function getCart(){
            try {
                return JSON.parse(localStorage.getItem('jamzon_cart')) || [];
            } catch {
                return [];
            }
        }

        function saveCart(cart) {
            localStorage.setItem('jamzon_cart', JSON.stringify(cart));
        }

        function updateBadge(){
            document.getElementById('cartCount').textContent = getCart().reduce((sum, item) => sum + (item.qty || 1), 0);
        }

        function toast(msg) {
            const wrap = document.getElementById('toastWrap');
            const toast = document.createElement('div');
            toast.className = 'toast';
            toast.innerHTML = '<i class="fas fa-check-circle"></i> ' + msg;
            wrap.appendChild(toast);
            setTimeout(() => toast.remove(), 3100);
        }

        // ===== Event Listeners =====
        updateBadge();

        // Mobile menu toggle
        document.getElementById('ham').addEventListener('click', () => {
            document.getElementById('mobMenu').classList.add('open');
        });

        document.getElementById('mobClose').addEventListener('click', () => {
            document.getElementById('mobMenu').classList.remove('open');
        });

        // Add to cart functionality
        document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                
                const cart = getCart();
                const product = {
                    id: this.dataset.productId,
                    name: this.dataset.productName,
                    price: parseFloat(this.dataset.productPrice),
                    img: this.dataset.productImg,
                    qty: 1
                };

                // Check if product already exists in cart
                const existingProduct = cart.find(item => item.id == product.id);
                if (existingProduct) {
                    existingProduct.qty += 1;
                } else {
                    cart.push(product);
                }

                saveCart(cart);
                updateBadge();
                
                // Visual feedback
                this.classList.add('added');
                toast('✓ Added to cart!');
                setTimeout(() => this.classList.remove('added'), 2000);
            });
        });

        // Wishlist toggle
        document.querySelectorAll('.wish-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                this.classList.toggle('on');
                if (this.classList.contains('on')) {
                    toast('❤️ Added to wishlist!');
                }
            });
        });

        // Scroll reveal animation
        const obs = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if(e.isIntersecting){
                    e.target.classList.add('in');
                    obs.unobserve(e.target);
                }
            });
        }, {threshold: 0.1});
        
        document.querySelectorAll('.reveal').forEach(el => obs.observe(el));

        // Sort functionality
        document.getElementById('sortSelect').addEventListener('change', function() {
            const products = Array.from(document.querySelectorAll('.pro'));
            
            if (this.value === 'price-low') {
                products.sort((a, b) => parseFloat(a.dataset.price) - parseFloat(b.dataset.price));
            } else if (this.value === 'price-high') {
                products.sort((a, b) => parseFloat(b.dataset.price) - parseFloat(a.dataset.price));
            } else if (this.value === 'name') {
                products.sort((a, b) => a.dataset.name.localeCompare(b.dataset.name));
            }
            
            const container = document.getElementById('productsContainer');
            products.forEach(product => container.appendChild(product));
        });

        // Category filter
        document.querySelectorAll('.category-filter').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                if (this.checked) {
                    // Uncheck other checkboxes
                    document.querySelectorAll('.category-filter').forEach(cb => {
                        if (cb !== this) cb.checked = false;
                    });
                    // Redirect to filter
                    window.location.href = 'shop.php?category=' + encodeURIComponent(this.value);
                }
            });
        });

        // Header search functionality
        document.getElementById('headerSearchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                window.location.href = 'shop.php?search=' + encodeURIComponent(this.value);
            }
        });
    </script>
</body>
</html>
