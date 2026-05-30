<?php
// Step 1: Start session
session_start();

// Step 2: Connect to database
require_once 'config/database.php';

// Step 3: If user is already logged in, go to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

// Variables to store messages
$error_message = '';
$success_message = '';

// ============================================
// STEP 4: CHECK IF REGISTER FORM WAS SUBMITTED
// ============================================

if (isset($_POST['register_button'])) {
    // Get all form data
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Check if all fields are filled
    if ($username != '' && $email != '' && $password != '' && $confirm_password != '') {
        // Check if passwords match
        if ($password == $confirm_password) {
            // Check password length (must be at least 6 characters)
            $password_length = strlen($password);
            if ($password_length >= 6) {
                // Check if username or email already exists in database
                $sql_check = "SELECT * FROM users WHERE username='$username' OR email='$email'";
                $result_check = mysqli_query($conn, $sql_check);
                $num_rows = mysqli_num_rows($result_check);
                
                if ($num_rows == 0) {
                    // Username and email are available
                    // Hash password for security (convert to encrypted format)
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    
                    // Insert new user into database
                    $sql_insert = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed_password')";
                    mysqli_query($conn, $sql_insert);
                    
                    // Show success message
                    $success_message = 'Registration successful! You can login now.';
                } else {
                    // Username or email already exists
                    $error_message = 'Username or email already exists!';
                }
            } else {
                // Password is too short
                $error_message = 'Password must be at least 6 characters!';
            }
        } else {
            // Passwords don't match
            $error_message = 'Passwords do not match!';
        }
    } else {
        // Some fields are empty
        $error_message = 'Please fill all fields!';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register Page</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-body">
    <div class="auth-box">
        <h1>Student Attendance System</h1>
        <h2>Register</h2>
        
        <!-- Show error message if any -->
        <?php if ($error_message != ''): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <!-- Show success message if any -->
        <?php if ($success_message != ''): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        
        <!-- Register Form -->
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required>
            </div>
            
            <button type="submit" name="register_button" class="btn btn-primary">Register</button>
        </form>
        
        <p class="auth-link">Already have account? <a href="login.php">Login Here</a></p>
    </div>
</body>
</html>
