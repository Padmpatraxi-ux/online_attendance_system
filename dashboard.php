<?php
// Step 1: Connect to database
require_once 'config/database.php';

// Step 2: Check if user is logged in
require_once 'config/session.php';

// ============================================
// STEP 3: GET STATISTICS FROM DATABASE
// ============================================

// Count total students
$sql_total = "SELECT COUNT(*) as total FROM students";
$result_total = mysqli_query($conn, $sql_total);
$row_total = mysqli_fetch_assoc($result_total);
$total_students = $row_total['total'];

// Count today's attendance
$sql_today = "SELECT COUNT(*) as total FROM attendance WHERE date = CURDATE()";
$result_today = mysqli_query($conn, $sql_today);
$row_today = mysqli_fetch_assoc($result_today);
$today_count = $row_today['total'];

// Count present students today
$sql_present = "SELECT COUNT(*) as total FROM attendance WHERE date = CURDATE() AND status = 'Present'";
$result_present = mysqli_query($conn, $sql_present);
$row_present = mysqli_fetch_assoc($result_present);
$present_count = $row_present['total'];

// Get recent 10 attendance records
$sql_recent = "SELECT a.*, s.name, s.student_id 
               FROM attendance a 
               JOIN students s ON a.student_id = s.id 
               ORDER BY a.date DESC 
               LIMIT 10";
$result_recent = mysqli_query($conn, $sql_recent);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <h1>Dashboard - Welcome <?php echo $_SESSION['username']; ?>!</h1>
        
        <!-- Display Statistics -->
        <div class="stats">
            <div class="stat-card">
                <h3><?php echo $total_students; ?></h3>
                <p>Total Students</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $today_count; ?></h3>
                <p>Today's Attendance</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $present_count; ?></h3>
                <p>Present Today</p>
            </div>
        </div>
        
        <!-- Display Recent Attendance Table -->
        <div class="card">
            <h2>Recent Attendance</h2>
            
            <?php 
            // Check if we have any records
            $num_rows = mysqli_num_rows($result_recent);
            
            if ($num_rows == 0) {
                // No records found
                echo "<p>No attendance records yet.</p>";
            } else {
                // We have records, show them in a table
            ?>
                <table class="table">
                    <!-- Table Header -->
                    <tr>
                        <th>Date</th>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Status</th>
                    </tr>
                    
                    <?php 
                    // Loop through each record
                    while ($row = mysqli_fetch_assoc($result_recent)) {
                        // Get status and convert to lowercase for CSS class
                        $status = $row['status'];
                        $status_class = strtolower($status);
                    ?>
                        <tr>
                            <td><?php echo $row['date']; ?></td>
                            <td><?php echo $row['student_id']; ?></td>
                            <td><?php echo $row['name']; ?></td>
                            <td>
                                <span class="badge badge-<?php echo $status_class; ?>">
                                    <?php echo $status; ?>
                                </span>
                            </td>
                        </tr>
                    <?php 
                    } // End of while loop
                    ?>
                </table>
            <?php 
            } // End of if-else
            ?>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
