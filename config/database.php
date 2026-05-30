<?php
// ============================================
// DATABASE CONNECTION FILE
// ============================================
// This file connects to MySQL database
// Change these values if your database is different

// Database connection settings
$db_host = 'localhost';      // Database server (usually localhost)
$db_user = 'root';            // Database username
$db_pass = '';                // Database password (empty for XAMPP default)
$db_name = 'student_attendance';  // Database name

// Connect to database
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Check if connection failed
if (!$conn) {
    die("Cannot connect to database! Check your settings.");
}
?>
