<?php
/**
 * JAMZON Audio Store - Database Configuration File
 * 
 * This file handles the connection to the MySQL database
 * and defines constants for database credentials.
 * 
 * IMPORTANT: Before running this application:
 * 1. Create a MySQL database named: jamzon_db
 * 2. Update the credentials below to match your environment
 * 3. Run the SQL schema setup (see bottom of this file)
 * 
 * Update these credentials to match your local/production environment:
 * - localhost: your_database_host (usually localhost or 127.0.0.1)
 * - root: your_database_username
 * - (empty): your_database_password (leave empty for default XAMPP)
 * - jamzon_db: your_database_name
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'jamzon_db');

// Create connection to MySQL database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check if connection was successful
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8 for proper text encoding
$conn->set_charset("utf8mb4");

?>
