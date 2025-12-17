<?php
session_start();
$role = $_GET['role'] ?? 'student';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="welcome-container">
    <div class="card" style="width: 350px;">
        <h3>Login as <?php echo ucfirst($role); ?></h3>
        <form action="process_login.php" method="POST">
            <input type="hidden" name="role" value="<?php echo $role; ?>">
            <p>Full Name</p>
            <input type="text" name="username" style="width: 90%; padding: 10px; margin-bottom: 15px;" required>
            <p>Access Code</p>
            <input type="password" name="password" style="width: 90%; padding: 10px; margin-bottom: 20px;" required>
            <button type="submit" style="width: 100%; background: #1e88e5; color: white; padding: 12px; border: none; border-radius: 8px; cursor: pointer;">Login</button>
        </form>
    </div>
</body>
</html>