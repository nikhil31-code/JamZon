# JAMZON Audio Store - Full-Stack Integration Setup Guide

## 📋 Overview

This guide helps you convert the existing JAMZON frontend eCommerce website into a full-stack application with PHP backend and MySQL database. The dark theme, orange accent color, and existing design are fully preserved.

---

## 🚀 Quick Start (5 Steps)

### Step 1: Database Setup

1. Open phpMyAdmin or your MySQL client
2. Create a new database:
   ```sql
   CREATE DATABASE jamzon_db;
   USE jamzon_db;
   ```
3. Copy-paste the entire content from `DATABASE_SCHEMA.sql` into your MySQL client
4. Execute to create all tables and insert sample products

### Step 2: Update Database Credentials

1. Open `pages/db.php`
2. Update these lines if needed:
   ```php
   define('DB_HOST', 'localhost');    // Your database host
   define('DB_USER', 'root');         // Your database username
   define('DB_PASS', '');             // Your database password
   define('DB_NAME', 'jamzon_db');    // Database name
   ```

### Step 3: Access the Application

1. Start your local server (XAMPP, WAMP, or LAMP)
2. Navigate to: `http://localhost/JamZon/pages/home.html`
3. Or start from shop: `http://localhost/JamZon/pages/shop.php`

### Step 4: Test Features

- **Register**: Click "Register" in navigation → Create account
- **Login**: Use registered email and password
- **Dashboard**: After login, you'll see your profile
- **Shop**: Browse products dynamically loaded from database
- **Contact**: Submit contact form → Check database
- **Cart**: Add items (uses localStorage)

### Step 5: Verify Installation

Run these checks:
- [ ] Can see 10 sample products on shop page
- [ ] Can register new user account
- [ ] Can login with registered account
- [ ] Contact form saves to database
- [ ] Cart works with add-to-cart button
- [ ] All navigation links work

---

## 📁 File Structure

```
JAMZON/
├── config/
│   └── db.php                    # Database connection (place in config/ directory)
│
├── pages/
│   ├── home.html                 # Home page (unchanged)
│   ├── shop.php                  # 🆕 Dynamic shop (was shop.html)
│   ├── product.html              # Product detail (unchanged)
│   ├── cart.html                 # Shopping cart (improved)
│   ├── about.html                # About page (unchanged)
│   ├── contact.php               # 🆕 Contact form with DB (was contact.html)
│   ├── blog.html                 # Blog page (unchanged)
│   ├── register.php              # 🆕 User registration
│   ├── login.php                 # 🆕 User login
│   ├── logout.php                # 🆕 Session logout
│   ├── dashboard.php             # 🆕 User dashboard
│   ├── download.html             # Download page (unchanged)
│   └── db.php                    # Database connection (also here as fallback)
│
├── css/                          # Stylesheets (unchanged)
├── js/                           # JavaScript files (unchanged)
├── assets/                       # Images & videos (unchanged)
├── index.html                    # Main index (redirects to home.html)
│
├── DATABASE_SCHEMA.sql           # 🆕 SQL schema for all tables
├── README.md                     # 🆕 This file
└── SETUP_NOTES.md               # 🆕 Detailed setup notes
```

---

## 🗄️ Database Schema

### users Table
```sql
CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### products Table
```sql
CREATE TABLE products (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(150) NOT NULL,
  price DECIMAL(10, 2) NOT NULL,
  category VARCHAR(50) NOT NULL,
  brand VARCHAR(100),
  image VARCHAR(255),
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### contacts Table
```sql
CREATE TABLE contacts (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## 🔐 Authentication System

### Registration (`pages/register.php`)
- Full name, email, password fields
- Email validation
- Password strength check (min 6 chars)
- Duplicate email prevention
- Secure password hashing with bcrypt
- Redirects to login after success

### Login (`pages/login.php`)
- Email and password validation
- Secure password verification
- PHP session creation
- Redirects to dashboard after login

### Logout (`pages/logout.php`)
- Destroys PHP session
- Clears all user data
- Redirects to home page

### Dashboard (`pages/dashboard.php`)
- Shows user welcome message
- Displays profile information
- Shows member since date
- Order history placeholder
- Quick action buttons
- Logout link

---

## 🛍️ Shop Features

### Dynamic Product Loading (`pages/shop.php`)
- Products load from MySQL database
- 10 sample products included
- Category filtering
- Product search by name/brand/description
- Sorting (price low-high, high-low, name)
- Add-to-cart functionality
- LocalStorage persistence

### Filters
- **Category Filter**: Select from 5 categories
- **Search**: Real-time product search
- **Sort**: By price or name

### Product Cards
- Product image
- Brand name
- Product name
- Star ratings (placeholder)
- Price display
- Add-to-cart button
- Wishlist button

---

## 📮 Contact Form (`pages/contact.php`)

### Features
- First name, last name, email (required)
- Phone number (optional)
- Topic selection
- Message field
- Stores all submissions in database
- Success/error feedback messages
- Form validation

### Stored Data
```sql
-- Saved in contacts table:
- Full name (first + last)
- Email address
- Phone number
- Topic and message combined
- Submission timestamp
```

---

## 🛒 Cart System

### LocalStorage Cart
- Products stored in browser's LocalStorage
- Persists even after page refresh
- Can add/remove items
- Update quantities
- Cart count badge in header

### Cart Features
- Add to cart from shop
- View cart at `pages/cart.html`
- Increase/decrease quantity
- Remove items
- Subtotal calculation
- Shipping cost (free over ₹1999)
- Coupon codes: `JAMZON10` (10%), `SAVE20` (20%)

---

## 🎨 Design & Styling

### Color Scheme Preserved
- Dark background: `#0c0c0e`
- Orange accent: `#ff4500` (buttons, highlights)
- Bright text: `#ede9e0`
- Subtitle text: `#6b6b75`

### Typography
- Headings: 'Bebas Neue' font (bold, uppercase style)
- Body: 'Outfit' font (modern, clean)

### Responsive Design
- Mobile-first approach
- Hamburger menu on mobile
- Responsive grid layouts
- Touch-friendly buttons

---

## 🔗 Navigation Updates

### Updated Links in All Pages

| Page | Changes |
|------|---------|
| Header | Added Login/Register/Logout in top-right |
| Footer | Links updated to .php where needed |
| Home | Links to shop.php and contact.php |
| Navigation | shop → shop.php, contact → contact.php |

### User Navigation Flow

**Not Logged In:**
```
Home → Shop → Register → Login → Dashboard
```

**Logged In:**
```
Home → Shop → Dashboard (profile) → Logout → Home
```

---

## 📝 Important Notes

### File Locations

1. **Database Config**: Place `db.php` in:
   - `config/db.php` (recommended, requires creating config folder)
   - `pages/db.php` (fallback location already created)

2. **Include Path**: All PHP files use:
   ```php
   require_once 'db.php';
   ```
   Adjust if you move db.php to config folder:
   ```php
   require_once '../config/db.php';
   ```

### Security Considerations

✅ **Good Practices Implemented:**
- Password hashing with `password_hash()`
- Password verification with `password_verify()`
- Prepared statements to prevent SQL injection
- Email validation
- Session-based authentication
- XSS protection with `htmlspecialchars()`

### Limitations & Future Enhancements

Current Version:
- ✓ Basic authentication
- ✓ Product listing
- ✓ Contact form storage
- ✓ Cart with localStorage

Future Enhancements:
- [ ] Order management system
- [ ] Payment gateway integration
- [ ] User profile edit
- [ ] Email notifications
- [ ] Admin dashboard
- [ ] Product reviews
- [ ] Wishlist database storage

---

## 🐛 Troubleshooting

### "Database connection failed"
- Check MySQL is running
- Verify credentials in `db.php`
- Ensure database `jamzon_db` exists

### "Table doesn't exist"
- Run the `DATABASE_SCHEMA.sql` script again
- Make sure you selected the correct database with `USE jamzon_db;`

### "Cannot find db.php"
- Move `pages/db.php` to a `config/` folder
- Update require path in PHP files accordingly

### "Session not working"
- Check session_start() is at top of PHP files
- Verify cookies are enabled in browser
- Check server logs for errors

### "Cart not persisting"
- Check browser's localStorage is enabled
- Try in incognito/private window
- Clear browser cache

### "Images not showing on products"
- Verify image paths in database
- Check assets/images/ folder exists
- Update image paths in DATABASE_SCHEMA.sql

---

## 📊 Sample Test Credentials

After running DATABASE_SCHEMA.sql:

**No pre-created users** - You must register first!

**Sample Products** - 10 products inserted:
- Premium Gaming Headset Pro (₹4,999)
- Wireless Studio Monitor (₹8,999)
- Compact Earbuds Pro (₹1,999)
- Over-Ear Bass Boost (₹3,499)
- Studio Recording Headset (₹6,999)
- Gaming RGB Headset (₹5,499)
- Ultra Portable Earbuds (₹1,299)
- Wireless DJ Headphones (₹7,999)
- Gaming Chat Headset (₹2,499)
- Bass Wireless Earbuds (₹2,299)

---

## 📞 Support & Help

### What Each PHP File Does

1. **db.php** - MySQL connection
2. **register.php** - New user registration
3. **login.php** - User login/authentication
4. **logout.php** - Session cleanup
5. **dashboard.php** - User profile/dashboard
6. **shop.php** - Dynamic product listing
7. **contact.php** - Contact form with DB storage

### Testing Checklist

- [ ] Database created and populated
- [ ] Can access shop.php (shows 10 products)
- [ ] Can register new user
- [ ] Can login with registered credentials
- [ ] Dashboard displays user info
- [ ] Contact form saves submissions
- [ ] Add-to-cart works
- [ ] Mobile menu works
- [ ] All links point to correct pages

---

## 🎓 Learning Resources

This setup teaches:
- PHP basics (sessions, includes, prepared statements)
- MySQL CRUD operations
- HTML form handling
- Security best practices
- Responsive web design

---

## 📄 License & Credits

JAMZON Audio Store - Full-Stack Integration
- Original Frontend: JAMZON team
- PHP/MySQL Backend: Added for internship project
- Design System: Preserved from original

---

## ✅ Verification Steps

After setup, verify everything works:

```bash
1. Open http://localhost/JamZon/pages/shop.php
   → Should show 10 audio products

2. Click "Register"
   → Fill form and create account
   → Should redirect to login

3. Login with created credentials
   → Should see dashboard with profile

4. Visit Contact page (contact.php)
   → Submit form
   → Should see success message

5. Go to Shop
   → Try search and filters
   → Add product to cart
   → Check cart count badge

6. Logout
   → Should redirect to home

✅ All working? Installation complete!
```

---

**Last Updated**: June 2025
**Version**: 1.0
**Status**: Ready for Internship Report
