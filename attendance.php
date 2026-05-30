<?php
// Step 1: Connect to database
require_once 'config/database.php';

// Step 2: Check if user is logged in
require_once 'config/session.php';

// Variable to show messages to user
$message = '';

// ============================================
// STEP 3: HANDLE FORM SUBMISSIONS
// ============================================

// Check if "Add Attendance" button was clicked
if (isset($_POST['add_attendance'])) {
    // Get all form values
    $student_id = $_POST['student_id'];
    $date = $_POST['date'];
    $status = $_POST['status'];
    $remarks = $_POST['remarks'];
    
    // Check if required fields are not empty
    if ($student_id != '' && $date != '' && $status != '') {
        // Check if attendance already exists for this student and date
        $sql_check = "SELECT * FROM attendance WHERE student_id=$student_id AND date='$date'";
        $result_check = mysqli_query($conn, $sql_check);
        $num_rows = mysqli_num_rows($result_check);
        
        if ($num_rows > 0) {
            // Attendance already exists, so UPDATE it
            $sql_update = "UPDATE attendance SET status='$status', remarks='$remarks' 
                          WHERE student_id=$student_id AND date='$date'";
            mysqli_query($conn, $sql_update);
        } else {
            // Attendance doesn't exist, so INSERT new record
            $sql_insert = "INSERT INTO attendance (student_id, date, status, remarks) 
                          VALUES ($student_id, '$date', '$status', '$remarks')";
            mysqli_query($conn, $sql_insert);
        }
        
        // Show success message
        $message = 'Attendance recorded successfully!';
    }
}

// Check if "Update Attendance" button was clicked
if (isset($_POST['update_attendance'])) {
    // Get all form values
    $id = $_POST['id'];
    $date = $_POST['date'];
    $status = $_POST['status'];
    $remarks = $_POST['remarks'];
    
    // Create SQL query to update attendance
    $sql_update = "UPDATE attendance SET date='$date', status='$status', remarks='$remarks' WHERE id=$id";
    
    // Execute the query
    mysqli_query($conn, $sql_update);
    
    // Show success message
    $message = 'Attendance updated successfully!';
}

// ============================================
// STEP 4: GET DATA FROM DATABASE
// ============================================

// Get all students for the dropdown list
$sql_students = "SELECT * FROM students ORDER BY name";
$result_students = mysqli_query($conn, $sql_students);

// Check if we are editing an attendance record
$edit_data = null;
if (isset($_GET['edit'])) {
    // Get attendance ID from URL
    $id = $_GET['edit'];
    
    // Get attendance data from database (with student name)
    $sql_edit = "SELECT a.*, s.name, s.student_id as student_code 
                 FROM attendance a 
                 JOIN students s ON a.student_id = s.id 
                 WHERE a.id=$id";
    $result_edit = mysqli_query($conn, $sql_edit);
    $edit_data = mysqli_fetch_assoc($result_edit);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Take Attendance</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <h1>Take Attendance</h1>
        <button class="btn btn-primary" onclick="showForm()">+ Record Attendance</button>
        
        <!-- Show message if any -->
        <?php if ($message != ''): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <!-- Add/Edit Form -->
        <div class="card" id="attendance_form" style="display: <?php echo $edit_data ? 'block' : 'none'; ?>;">
            <h2><?php echo $edit_data ? 'Edit Attendance' : 'Record New Attendance'; ?></h2>
            
            <form method="POST">
                <?php if ($edit_data): ?>
                    <!-- When editing, we need to send the attendance ID -->
                    <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
                    <input type="hidden" name="update_attendance" value="1">
                    
                    <div class="form-group">
                        <label>Student</label>
                        <input type="text" 
                               value="<?php echo $edit_data['student_code'] . ' - ' . $edit_data['name']; ?>" 
                               disabled>
                    </div>
                <?php else: ?>
                    <!-- When adding, we use this hidden field -->
                    <input type="hidden" name="add_attendance" value="1">
                    
                    <div class="form-group">
                        <label>Select Student *</label>
                        <select name="student_id" required>
                            <option value="">-- Select Student --</option>
                            <?php 
                            // Loop through students and create dropdown options
                            while ($student = mysqli_fetch_assoc($result_students)) {
                                echo "<option value='" . $student['id'] . "'>";
                                echo $student['student_id'] . ' - ' . $student['name'];
                                echo "</option>";
                            }
                            ?>
                        </select>
                    </div>
                <?php endif; ?>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Date *</label>
                        <input type="date" name="date" 
                               value="<?php echo $edit_data ? $edit_data['date'] : date('Y-m-d'); ?>" 
                               required>
                    </div>
                    <div class="form-group">
                        <label>Status *</label>
                        <select name="status" required>
                            <option value="Present" <?php echo ($edit_data && $edit_data['status'] == 'Present') ? 'selected' : ''; ?>>Present</option>
                            <option value="Absent" <?php echo ($edit_data && $edit_data['status'] == 'Absent') ? 'selected' : ''; ?>>Absent</option>
                            <option value="Late" <?php echo ($edit_data && $edit_data['status'] == 'Late') ? 'selected' : ''; ?>>Late</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Remarks (Optional)</label>
                    <input type="text" name="remarks" 
                           value="<?php echo $edit_data ? $edit_data['remarks'] : ''; ?>" 
                           placeholder="Any additional notes">
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <?php echo $edit_data ? 'Update Attendance' : 'Record Attendance'; ?>
                </button>
            </form>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
        // JavaScript function to show/hide the form
        function showForm() {
            var form = document.getElementById('attendance_form');
            if (form.style.display === 'none') {
                form.style.display = 'block';
            } else {
                form.style.display = 'none';
            }
        }
    </script>
</body>
</html>
