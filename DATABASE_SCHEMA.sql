/**
 * JAMZON Audio Store - Database Schema
 * 
 * This SQL script creates all necessary tables for the JAMZON eCommerce application.
 * 
 * INSTRUCTIONS:
 * 1. Create a new database: CREATE DATABASE jamzon_db;
 * 2. Select it: USE jamzon_db;
 * 3. Copy and paste the entire script below into your MySQL client (PHPMyAdmin or MySQL Command Line)
 * 4. Execute to create all tables
 */

-- ========================================
-- USERS TABLE - Store customer information
-- ========================================
CREATE TABLE IF NOT EXISTS users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================
-- PRODUCTS TABLE - Store audio product catalog
-- ========================================
CREATE TABLE IF NOT EXISTS products (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(150) NOT NULL,
  price DECIMAL(10, 2) NOT NULL,
  category VARCHAR(50) NOT NULL,
  brand VARCHAR(100),
  image VARCHAR(255),
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================
-- CONTACTS TABLE - Store contact form submissions
-- ========================================
CREATE TABLE IF NOT EXISTS contacts (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================
-- SAMPLE PRODUCT DATA - Insert sample audio products
-- ========================================

INSERT INTO products (name, price, category, brand, image, description) VALUES
('Premium Gaming Headset Pro', 4999, 'Gaming Headsets', 'JamZon', '../assets/images/headset1.png', 'Professional gaming headset with 7.1 surround sound'),
('Wireless Studio Monitor', 8999, 'Studio', 'JamZon Audio', '../assets/images/headset2.png', 'High-fidelity wireless speakers for studio production'),
('Compact Earbuds Pro', 1999, 'Earbuds', 'JamZon', '../assets/images/headset3.png', 'Noise-cancelling earbuds with 24hr battery'),
('Over-Ear Bass Boost', 3499, 'Wireless', 'JamZon', '../assets/images/headset4.png', 'Deep bass wireless headphones for music lovers'),
('Studio Recording Headset', 6999, 'Studio', 'JamZon Pro', '../assets/images/headset5.png', 'Professional recording grade headphones'),
('Gaming RGB Headset', 5499, 'Gaming Headsets', 'JamZon', '../assets/images/headset6.png', 'LED RGB gaming headset with microphone'),
('Ultra Portable Earbuds', 1299, 'Earbuds', 'JamZon', '../assets/images/headset7.png', 'Lightweight earbuds perfect for travel'),
('Wireless DJ Headphones', 7999, 'Studio', 'JamZon Audio', '../assets/images/headset8.png', 'Professional DJ grade wireless headphones'),
('Gaming Chat Headset', 2499, 'Gaming Headsets', 'JamZon', '../assets/images/headset9.png', 'Clear microphone gaming headset'),
('Bass Wireless Earbuds', 2299, 'Wireless', 'JamZon', '../assets/images/headset10.png', 'Bass-heavy wireless earbuds with touch control');

-- ========================================
-- Verification Query - Run this to check if tables were created
-- SELECT * FROM users; 
-- SELECT * FROM products; 
-- SELECT * FROM contacts;
-- ========================================
