<?php
session_start();

$error = "";
$fixed_username = "admin";
$fixed_password = "123";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // التحقق المباشر من البيانات المحددة
    if ($username === $fixed_username && $password === $fixed_password) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php"); // سينقلك لصفحة الإدارة الملونة
        exit();
    } else {
        $error = "اسم المستخدم أو كلمة المرور غير صحيحة";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تسجيل دخول الإدارة</title>
<style>
    /* تنسيق لون الخلفية العام والمحاذاة */
body {
    background-color: #ffe6f0; /* وردي فاتح جداً */
    direction: rtl; /* محاذاة النص من اليمين لليسار */
    text-align: center;
}

/* تلوين ترويسة الجدول (العناوين) */
th {
    background-color: #ff69b4; /* وردي غامق */
    color: white;
    text-align: center;
}

/* تلوين محتوى الجدول ومحاذاته */
td {
    background-color: #ffffff; /* أبيض للمحتوى */
    color: #333;
    text-align: center;
    border: 1px solid #ffc0cb; /* حدود وردية فاتحة */
}

/* تلوين العناوين الرئيسية */
h2 {
    color: #d63384; /* وردي غامق مائل للأحمر */
    margin-top: 20px;
}
</style>
</head>

<body>

<div>
    <a href="noor_home.php">الصفحة الرئيسية</a>
    <a href="noor_pics.php">معرض الصور</a>
    <a href="noor_team.php">فريق العمل</a>
</div>

<h2>دخول الإدارة</h2>

<?php if (!empty($error)) echo $error; ?>

<form method="POST">
    <input type="text" name="username" placeholder="اسم المستخدم" required><br>
    <input type="password" name="password" placeholder="كلمة المرور" required><br>
    <button type="submit">تسجيل الدخول</button>
</form>

</body>
</html>
  <nav class="menu about">
    <h2>روابط الصفحات:</h2>
    <ul>
        <li> <a href="noor_home.php"> الصفحة الرئيسية </a></li>
        <li><a href="noor_pics.php"> معرض اﻟﺼور </a></li>
        <li><a href="noor_team.php"> فريق العمل </a></li>
        <li> <a href="joudy_Price_Time.php">  المواعيد و الاسعار </a></li>
        <li><a href="qhandora_booking.php"> حجز موعد </a></li>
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
</div>

</body>
</html>