<?php
// ============================================
// SESSION CHECK FILE
// ============================================
// This file checks if user is logged in
// If not logged in, redirect to login page

// Start session to access session variables
session_start();

// Check if user is logged in
// $_SESSION['user_id'] is set when user logs in
if (!isset($_SESSION['user_id'])) {
    // User is not logged in, redirect to login page
    header('Location: login.php');
    exit();
}
?>
