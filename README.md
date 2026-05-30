# Student Attendance Management System
## Mini Project for College Students

A simple PHP project for learning web development basics. Perfect for college students!

## What You'll Learn
- Basic PHP programming
- MySQL database operations
- HTML forms
- CSS styling
- Session management
- CRUD operations (Create, Read, Update, Delete)

## Features
✅ User Registration & Login  
✅ Add, Edit, Delete Students  
✅ Record Attendance  
✅ View & Filter Attendance Records  
✅ Dashboard with Statistics  

## Setup Instructions

### Step 1: Start XAMPP
1. Open XAMPP Control Panel
2. Start **Apache** and **MySQL**

### Step 2: Create Database
1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Click on "Import" tab
3. Choose file: `database/schema.sql`
4. Click "Go" button
5. Database will be created automatically!

### Step 3: Configure Database (if needed)
If your MySQL has a password, edit `config/database.php`:
```php
$conn = mysqli_connect('localhost', 'root', 'YOUR_PASSWORD', 'student_attendance');
```

### Step 4: Run Project
1. Open browser
2. Go to: `http://localhost/Project/Student_Attendance/`
3. Register a new account
4. Start using!

## How to Use

### 1. Register Account
- Go to Register page
- Fill username, email, password
- Click Register

### 2. Login
- Enter username and password
- Click Login

### 3. Add Students
- Go to "Students" page
- Click "+ Add New Student"
- Fill student details
- Click "Add Student"

### 4. Record Attendance
- Go to "Attendance" page
- Click "+ Record Attendance"
- Select student, date, status
- Click "Record Attendance"

### 5. View Records
- Go to "View Records" page
- Use filters to search
- Edit or Delete records

## File Structure
```
Student_Attendance/
├── config/
│   ├── database.php      # Database connection
│   └── session.php       # Login check
├── includes/
│   ├── header.php        # Navigation menu
│   └── footer.php        # Footer
├── database/
│   └── schema.sql       # Database structure
├── assets/css/
│   └── style.css         # Styling
├── login.php             # Login page
├── register.php           # Register page
├── dashboard.php          # Main dashboard
├── students.php           # Manage students
├── attendance.php         # Record attendance
└── view_attendance.php   # View records
```

## Code Features
- **Easy to Understand**: Clear comments explaining each step
- **Simple Variables**: Easy variable names like `$message`, `$student_to_edit`
- **Basic PHP**: Only basic PHP concepts used
- **Step by Step**: Each section clearly marked
- **Beginner Friendly**: Perfect for learning!

## Technologies Used
- **PHP** - Server-side programming
- **MySQL** - Database
- **HTML** - Structure
- **CSS** - Styling

## Tips for Learning
1. Read the comments in each file
2. Try modifying the code
3. Add new features
4. Experiment with styling
5. Practice makes perfect!

## Need Help?
- Check the comments in code files
- Each section is explained
- Variables have clear names
- Code is simple and readable

**Happy Learning! 🎓**