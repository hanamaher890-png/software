<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: index.php"); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance</title>
    <link rel="stylesheet" href="css/style.css">
</head>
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
<body>
    <div class="main-content">
        <h2>Student Attendance / إدارة حضور الطلاب</h2>
        <div class="card">
            <div style="display: flex; gap: 10px; margin-bottom: 20px;">
                <select style="padding: 10px; border-radius: 6px;"><option>Grade 10-A</option></select>
                <input type="date" value="2023-10-26" style="padding: 10px; border-radius: 6px;">
                <button class="primary" style="padding: 10px 20px; background: #1e88e5; color: white; border: none; border-radius: 6px;">Apply Filters</button>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>STUDENT NAME</th><th>CLASS</th><th>DATE</th><th>ATTENDANCE</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Ahmed Hassan / أحمد حسن</td>
                        <td>Grade 10-A</td>
                        <td>2023-10-26</td>
                        <td><input type="checkbox" checked></td>
                    </tr>
                    <tr>
                        <td>Fatima Al-Fahim / فاطمة الفهيم</td>
                        <td>Grade 10-A</td>
                        <td>2023-10-26</td>
                        <td><input type="checkbox"></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>