<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: index.html"); }
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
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

    <div class="main-content">
        <header>
            <h2>Welcome, <?php echo $_SESSION['username']; ?>! / أهلاً</h2>
            <p>You are logged in as: <strong><?php echo ucfirst($role); ?></strong></p>
        </header>

        <div class="card">
            <h4>Today's Schedule / جدول اليوم</h4>
            <table>
                <tr><th>Time</th><th>Subject</th><th>Location</th></tr>
                <tr><td>09:00 - 10:30</td><td>Mathematics</td><td>Room 201</td></tr>
                <tr><td>10:45 - 12:15</td><td>Physics</td><td>Lab 3B</td></tr>
            </table>
        </div>
    </div>
</body>
</html>