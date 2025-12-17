<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.html");
}
$name = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="top-bar">
    <h3>Welcome, <?php echo $name; ?>! / أهلاً</h3>
</header>

<section class="container">
    <div class="schedule">
        <h4>Today's Schedule</h4>
        <table>
            <tr>
                <th>Day</th><th>Time</th><th>Subject</th><th>Location</th>
            </tr>
            <tr>
                <td>Monday</td><td>09:00 - 10:30</td><td>Mathematics</td><td>Room 201</td>
            </tr>
            <tr>
                <td>Monday</td><td>10:45 - 12:15</td><td>Physics</td><td>Lab 3B</td>
            </tr>
        </table>
    </div>
</section>

</body>
</html>
