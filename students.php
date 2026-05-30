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

// Check if "Add Student" button was clicked
if (isset($_POST['add_student'])) {
    // Get all form values
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    
    // Check if required fields are not empty
    if ($student_id != '' && $name != '') {
        // Create SQL query to insert new student
        $sql = "INSERT INTO students (student_id, name, email, phone, course) 
                VALUES ('$student_id', '$name', '$email', '$phone', '$course')";
        
        // Execute the query
        mysqli_query($conn, $sql);
        
        // Show success message
        $message = 'Student added successfully!';
    } else {
        // Show error message
        $message = 'Student ID and Name are required!';
    }
}

// Check if "Update Student" button was clicked
if (isset($_POST['update_student'])) {
    // Get all form values
    $id = $_POST['id'];
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    
    // Create SQL query to update student
    $sql = "UPDATE students 
            SET student_id='$student_id', name='$name', email='$email', phone='$phone', course='$course' 
            WHERE id=$id";
    
    // Execute the query
    mysqli_query($conn, $sql);
    
    // Show success message
    $message = 'Student updated successfully!';
}

// Check if "Delete" link was clicked
if (isset($_GET['delete'])) {
    // Get student ID from URL
    $id = $_GET['delete'];
    
    // Create SQL query to delete student
    $sql = "DELETE FROM students WHERE id=$id";
    
    // Execute the query
    mysqli_query($conn, $sql);
    
    // Show success message
    $message = 'Student deleted successfully!';
}

// ============================================
// STEP 4: GET DATA FROM DATABASE
// ============================================

// Get all students from database
$sql_all = "SELECT * FROM students ORDER BY id DESC";
$result_all = mysqli_query($conn, $sql_all);

// Check if we are editing a student
$edit_data = null;
if (isset($_GET['edit'])) {
    // Get student ID from URL
    $id = $_GET['edit'];
    
    // Get student data from database
    $sql_edit = "SELECT * FROM students WHERE id=$id";
    $result_edit = mysqli_query($conn, $sql_edit);
    $edit_data = mysqli_fetch_assoc($result_edit);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Students</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <h1>Manage Students</h1>
        <button class="btn btn-primary" onclick="showForm()">+ Add New Student</button>
        
        <!-- Show message if any -->
        <?php if ($message != ''): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <!-- Add/Edit Form -->
        <div class="card" id="student_form" style="display: <?php echo $edit_data ? 'block' : 'none'; ?>;">
            <h2><?php echo $edit_data ? 'Edit Student' : 'Add New Student'; ?></h2>
            
            <form method="POST">
                <?php if ($edit_data): ?>
                    <!-- When editing, we need to send the student ID -->
                    <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
                    <input type="hidden" name="update_student" value="1">
                <?php else: ?>
                    <!-- When adding, we use this hidden field -->
                    <input type="hidden" name="add_student" value="1">
                <?php endif; ?>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Student ID *</label>
                        <input type="text" name="student_id" 
                               value="<?php echo $edit_data ? $edit_data['student_id'] : ''; ?>" 
                               required>
                    </div>
                    <div class="form-group">
                        <label>Name *</label>
                        <input type="text" name="name" 
                               value="<?php echo $edit_data ? $edit_data['name'] : ''; ?>" 
                               required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" 
                               value="<?php echo $edit_data ? $edit_data['email'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone" 
                               value="<?php echo $edit_data ? $edit_data['phone'] : ''; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Course</label>
                    <input type="text" name="course" 
                           value="<?php echo $edit_data ? $edit_data['course'] : ''; ?>">
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <?php echo $edit_data ? 'Update Student' : 'Add Student'; ?>
                </button>
            </form>
        </div>
        
        <!-- Students List Table -->
        <div class="card">
            <h2>All Students</h2>
            
            <?php 
            // Count how many students we have
            $num_students = mysqli_num_rows($result_all);
            
            if ($num_students == 0) {
                // No students found
                echo "<p>No students found. Add your first student above.</p>";
            } else {
                // We have students, show them in a table
            ?>
                <table class="table">
                    <!-- Table Header -->
                    <tr>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Course</th>
                        <th>Actions</th>
                    </tr>
                    
                    <?php 
                    // Loop through each student
                    while ($student = mysqli_fetch_assoc($result_all)) {
                    ?>
                        <tr>
                            <td><?php echo $student['student_id']; ?></td>
                            <td><?php echo $student['name']; ?></td>
                            <td><?php echo $student['email'] ? $student['email'] : '-'; ?></td>
                            <td><?php echo $student['phone'] ? $student['phone'] : '-'; ?></td>
                            <td><?php echo $student['course'] ? $student['course'] : '-'; ?></td>
                            <td>
                                <a href="?edit=<?php echo $student['id']; ?>" class="btn btn-sm btn-edit">Edit</a>
                                <a href="?delete=<?php echo $student['id']; ?>" 
                                   class="btn btn-sm btn-delete" 
                                   onclick="return confirm('Are you sure you want to delete this student?')">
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
    
    <script>
        // JavaScript function to show/hide the form
        function showForm() {
            var form = document.getElementById('student_form');
            if (form.style.display === 'none') {
                form.style.display = 'block';
            } else {
                form.style.display = 'none';
            }
        }
    </script>
</body>
</html>
