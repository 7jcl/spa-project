<?php
session_start();
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = MD5($_POST["password"]);

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION["user"] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "بيانات غير صحيحة";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>رونق الجمال</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(to right, #ffc0cb, #ff69b4);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* الصندوق */
.container {
    background: #fff0f5;
    padding: 25px;
    border-radius: 15px;
    width: 320px;
    text-align: center;
    box-shadow: 0 5px 15px rgba(255, 105, 180, 0.4);
}

h2 {
    color: #d63384;
}

/* الحقول */
input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ffb6c1;
    border-radius: 8px;
}

/* الزر */
button {
    width: 100%;
    padding: 10px;
    background: #ff69b4;
    color: white;
    border: none;
    border-radius: 8px;
}

button:hover {
    background: #ff1493;
}

.message {
    color: red;
}
</style>

</head>
<body>

<div class="container">
    <h2>صالون رونق الجمال</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="اسم المستخدم" required>
        <input type="password" name="password" placeholder="كلمة المرور" required>
        <button type="submit">دخول</button>
    </form>

    <p class="message"><?php echo $message; ?></p>
</div>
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
        <a href="signUp.php">تسجيل جديد</a>
        <a href="adminlogin.php">دخول الإدارة</a>
    </div>
 </div>
 </div>

</body>
</html>