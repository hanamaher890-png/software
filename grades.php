<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: index.php"); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Grades</title>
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
        <h2>Student Grades / درجات الطلاب</h2>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Subject</th><th>Student Name</th><th>Grade</th><th>Score</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Mathematics</td><td>Fatima Al-Fahim</td><td>Grade 10</td><td>A-</td></tr>
                    <tr><td>Physics</td><td>Youssef El-Masri</td><td>Grade 12</td><td>B+</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>