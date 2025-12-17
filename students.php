<?php
session_start();
if ($_SESSION['role'] !== 'teacher') { header("Location: dashboard.php"); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Students</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="sidebar">
    <div class="logo-area">RG Portal</div>
    <a href="dashboard.php" class="nav-item">🏠 Dashboard</a>
    
    <?php if ($_SESSION['role'] == 'teacher'): ?>
        <a href="students.php" class="nav-item">👥 Students</a>
    <?php endif; ?>

    <a href="attendance.php" class="nav-item">📅 Attendance</a>
    <a href="grades.php" class="nav-item">⭐ All Grades</a>
    
    <a href="logout.php" class="nav-item" style="margin-top: auto; color: red;">🚪 Logout</a>
</div>

    <div class="main-content">
        <h2>Student Management / إدارة الطلاب</h2>
        <div class="card">
            <button style="background: #1e88e5; color: white; border: none; padding: 10px 20px; border-radius: 6px; float: right;">+ Add Student</button>
            <input type="text" placeholder="Search students..." style="padding: 10px; width: 300px; border-radius: 6px; border: 1px solid #ddd;">
            
            <table>
                <thead>
                    <tr>
                        <th>Name</th><th>Email</th><th>Grade</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Fatima Al-Fahim</td>
                        <td>fatima@example.com</td>
                        <td>Grade 10</td>
                        <td><span class="status-badge active">Active</span></td>
                    </tr>
                    <tr>
                        <td>Youssef El-Masri</td>
                        <td>youssef@example.com</td>
                        <td>Grade 12</td>
                        <td><span class="status-badge active">Active</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>