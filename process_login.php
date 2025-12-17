<?php
session_start();

$user = $_POST['username'];
$role = $_POST['role'];

// تخزين البيانات في السيشن
$_SESSION['username'] = $user;
$_SESSION['role'] = $role;

// توجيه المستخدم للداشبورد
header("Location: dashboard.php");
exit();
?>