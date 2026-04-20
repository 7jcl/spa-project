<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>لوحة التحكم</title>
</head>
<body style="text-align:center; background:#ffe6f0; padding-top:100px;">

<h2 style="color:#d63384;">مرحباً <?php echo $_SESSION["user"]; ?></h2>
<p>أهلاً بك في صالون رونق الجمال</p>

<a href="logout.php">تسجيل الخروج</a>
<div class="card">
    <h3> روابط تنقل </h3>
    <div class="links">
        <a href="noor_home.php"> الصفحة الرئيسية </a>
        <a href="noor_pics.php"> معرض اﻟﺼور </a>
        <a href="noor_team.php"> فريق العمل </a>
        <a href="joudy_Price_Time.php">  المواعيد و الاسعار </a>
        <a href="qhandora_booking.php"> حجز موعد </a>
<div class="menu">
    <button class="main-btn">الدخول / التسجيل</button>

    <div class="menu-content">
        <a href="login.php">تسجيل الدخول</a>
        <span class="divider">|</span>
        <a href="signUp.php">تسجيل جديد</a>
        <span class="divider">|</span>
        <a href="adminlogin.php">دخول الإدارة</a>
    </div>
 </div>
</body>
</html>