<?php
// Include database connection and session check
require_once 'config/database.php';
require_once 'config/session.php';

// Variable to store success/error message
$message = '';

// ========== DELETE ATTENDANCE ==========
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // Delete attendance record from database
    $delete_sql = "DELETE FROM attendance WHERE id=$id";
    mysqli_query($conn, $delete_sql);
    $message = 'Attendance record deleted successfully!';
}

// ========== GET FILTER VALUES FROM URL ==========
$filter_date = isset($_GET['date']) ? $_GET['date'] : '';
$filter_student = isset($_GET['student']) ? $_GET['student'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

// ========== BUILD QUERY WITH FILTERS ==========
$query = "SELECT a.*, s.name, s.student_id as student_code 
          FROM attendance a 
          JOIN students s ON a.student_id = s.id 
          WHERE 1=1";

// Add filters to query if they are set
if ($filter_date) {
    $query .= " AND a.date = '$filter_date'";
}
if ($filter_student) {
    $query .= " AND s.id = $filter_student";
}
if ($filter_status) {
    $query .= " AND a.status = '$filter_status'";
}

// Order by date (newest first)
$query .= " ORDER BY a.date DESC";

// Execute query
$attendance_records = mysqli_query($conn, $query);

// ========== GET ALL STUDENTS FOR FILTER DROPDOWN ==========
$all_students_query = "SELECT * FROM students ORDER BY name";
$all_students_result = mysqli_query($conn, $all_students_query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Attendance Records</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <h1>Attendance Records</h1>
        
        <!-- Show message if any -->
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <!-- Filter Form -->
        <div class="card">
            <h2>Filter Records</h2>
            <form method="GET" class="filter-form">
                <div class="form-row">
                    <div class="form-group">
                        <label>Filter by Date</label>
                        <input type="date" name="date" value="<?php echo $filter_date; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Filter by Student</label>
                        <select name="student">
                            <option value="">-- All Students --</option>
                            <?php 
                            // Loop through students and create dropdown options
                            while ($student = mysqli_fetch_assoc($all_students_result)) {
                                $selected = ($filter_student == $student['id']) ? 'selected' : '';
                                echo "<option value='" . $student['id'] . "' $selected>";
                                echo $student['name'];
                                echo "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Filter by Status</label>
                        <select name="status">
                            <option value="">-- All Status --</option>
                            <option value="Present" <?php echo ($filter_status == 'Present') ? 'selected' : ''; ?>>Present</option>
                            <option value="Absent" <?php echo ($filter_status == 'Absent') ? 'selected' : ''; ?>>Absent</option>
                            <option value="Late" <?php echo ($filter_status == 'Late') ? 'selected' : ''; ?>>Late</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">Apply Filter</button>
                <a href="view_attendance.php" class="btn btn-secondary">Clear Filters</a>
            </form>
        </div>
        
        <!-- Attendance Records Table -->
        <div class="card">
            <h2>All Attendance Records</h2>
            
            <?php 
            // Check if there are any records
            if (mysqli_num_rows($attendance_records) == 0) {
                echo "<p>No attendance records found.</p>";
            } else {
            ?>
                <table class="table">
                    <tr>
                        <th>Date</th>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Remarks</th>
                        <th>Actions</th>
                    </tr>
                    
                    <?php 
                    // Loop through each record and display
                    while ($record = mysqli_fetch_assoc($attendance_records)) {
                        $status_class = strtolower($record['status']);
                    ?>
                        <tr>
                            <td><?php echo $record['date']; ?></td>
                            <td><?php echo $record['student_code']; ?></td>
                            <td><?php echo $record['name']; ?></td>
                            <td>
                                <span class="badge badge-<?php echo $status_class; ?>">
                                    <?php echo $record['status']; ?>
                                </span>
                            </td>
                            <td><?php echo $record['remarks'] ? $record['remarks'] : '-'; ?></td>
                            <td>
                                <a href="attendance.php?edit=<?php echo $record['id']; ?>" class="btn btn-sm btn-edit">Edit</a>
                                <a href="?delete=<?php echo $record['id']; ?>" 
                                   class="btn btn-sm btn-delete" 
                                   onclick="return confirm('Are you sure you want to delete this record?')">
                                    Delete
                                </a>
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
