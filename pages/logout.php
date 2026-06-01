<?php
/**
 * JAMZON Audio Store - Logout Handler
 * 
 * This page handles user logout by:
 * - Destroying the PHP session
 * - Clearing all session variables
 * - Redirecting to home page
 * 
 * Should be called as a simple redirect link
 */

session_start();

// Destroy the session completely
session_destroy();

// Redirect to home page
header("Location: ../pages/home.html");
exit();
?>
