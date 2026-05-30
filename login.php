<?php
// Step 1: Start session to store user login info
session_start();

// Step 2: Connect to database
require_once 'config/database.php';

// Step 3: If user is already logged in, go to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

// Variable to store error message
$error_message = '';

// ============================================
// STEP 4: CHECK IF LOGIN FORM WAS SUBMITTED
// ============================================

if (isset($_POST['login_button'])) {
    // Get username and password from form
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Check if both fields are filled
    if ($username != '' && $password != '') {
        // Search for user in database
        $sql = "SELECT * FROM users WHERE username='$username'";
        $result = mysqli_query($conn, $sql);
        
        // Check if user exists
        if ($row = mysqli_fetch_assoc($result)) {
            // User found! Now check password
            $stored_password = $row['password'];
            
            // Verify if entered password matches stored password
            if (password_verify($password, $stored_password)) {
                // Password is correct! Login successful
                // Save user info in session
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                
                // Redirect to dashboard
                header('Location: dashboard.php');
                exit();
            } else {
                // Password is wrong
                $error_message = 'Wrong password!';
            }
        } else {
            // User not found
            $error_message = 'User not found!';
        }
    } else {
        // Fields are empty
        $error_message = 'Please fill all fields!';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-body">
    <div class="auth-box">
        <h1>Student Attendance System</h1>
        <h2>Login</h2>
        
        <!-- Show error message if any -->
        <?php if ($error_message != ''): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <!-- Login Form -->
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            
            <button type="submit" name="login_button" class="btn btn-primary">Login</button>
        </form>
        
        <p class="auth-link">Don't have account? <a href="register.php">Register Here</a></p>
    </div>
</body>
</html>
