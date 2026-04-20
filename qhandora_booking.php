<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>حجز موعد</title>
<style>
body {
direction: rtl;
font-family: 'Tahoma', sans-serif;
background-color: #fdf6f8;
margin: 0;
padding: 0;
display: flex;
justify-content: center;
align-items: center;
min-height: 100vh;
flex-direction: column;
text-align: center;
}
header {
background-color: #ffccd5;
padding: 20px;
border-bottom: 2px solid #e9a7b1;
width: 100%;
}
header img {
width: 60px;
}
header h1 {
margin: 10px 0 0 0;
color: #a64455;
}
.container {
width: 100%;
max-width: 500px;
padding: 20px;
text-align: center;
margin-top: 20px;
}
h1 {
text-align: center;
color: #c98ca7;
font-size: 24px;
margin-bottom: 20px;
}
.salon-form {
background-color: #fceef4;
border: 1px solid #f2d7e5;
border-radius: 8px;
padding: 30px;
}
.form-group {
margin-bottom: 20px;
}
.form-group > label {
display: block;
color: #c98ca7;
margin-bottom: 8px;
font-weight: bold;
}
input[type="text"], select {
width: 100%;
padding: 8px;
border: 1px solid #f2d7e5;
border-radius: 4px;
box-sizing: border-box;
}
.options-group {
display: flex;
gap: 20px;
flex-wrap: wrap;
}
.options-group label {
color: #c98ca7;
display: flex;
align-items: center;
gap: 5px;
}
.submit-group {
text-align: left;
}
input[type="submit"] {
background-color: #e6bdd0;
color: #5e2c41;
border: none;
padding: 8px 25px;
border-radius: 4px;
font-weight: bold;
cursor: pointer;
}
input[type="submit"]:hover {
background-color: #d9a6c0;
}
</style>
</head>
<body>

<header>
<img src="logo-removebg-preview.png">
<h1>صالون رونق الجمال</h1>
</header>
<?php
include "db.php";
$errors = [];
$success = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
if (empty($_POST["fullName"])) {
$errors[] = "الاسم الكامل مطلوب";
} else {
$fullName = $_POST["fullName"];
}

if (empty($_POST["service"])) {
$errors[] = "يرجى اختيار نوع الخدمة";
} else {
$service = $_POST["service"];
}

if (empty($_POST["day"])) {
$errors[] = "يرجى اختيار يوم واحد على الأقل";
} else {
$day_selected = implode(", ", $_POST["day"]);
}

if (empty($_POST["time"])) {
$errors[] = "يرجى اختيار الوقت";
} else {
$time = $_POST["time"];
}

if (empty($errors)) {
$sql = "INSERT INTO bookings (fullName, service, day_selected, time) 
        VALUES ('$fullName', '$service', '$day_selected', '$time')";
if (mysqli_query($conn, $sql)) {
$success = "تم إرسال النموذج بنجاح!";
} else {
$errors[] = mysqli_error($conn);
}
}
}
?>

<?php if (!empty($errors)): ?>
<div style="color:red;">
<ul>
<?php foreach ($errors as $e): ?>
<li><?php echo $e; ?></li>
<?php endforeach; ?>
</ul>
</div>
<?php endif; ?>

<?php if ($success): ?>
<div style="color:green;">
<?php echo $success; ?>
</div>
<?php endif; ?>

<div class="container">
<h1>حجز موعد</h1>

<form class="salon-form" method="POST">

<div class="form-group">
<label>الاسم الكامل</label>
<input type="text" name="fullName">
</div>

<div class="form-group">
<label>نوع الخدمة</label>
<div class="options-group">
<label>قص شعر <input type="radio" name="service" value="haircut"></label>
<label>تنظيف بشرة <input type="radio" name="service" value="skincare"></label>
<label>مناكير <input type="radio" name="service" value="makeup"></label>
</div>

<div class="form-group">
<label>الأيام</label>
<div class="options-group">
<label>الأحد <input type="checkbox" name="day[]" value="sunday"></label>
<label>الاثنين <input type="checkbox" name="day[]" value="monday"></label>
<label>الثلاثاء <input type="checkbox" name="day[]" value="tuesday"></label>
<label>الأربعاء <input type="checkbox" name="day[]" value="wednesday"></label>
<label>الخميس <input type="checkbox" name="day[]" value="thursday"></label>
</div>
</div>

<div class="form-group">
<label>الوقت</label>
<select name="time">
<option>الأحد 10:00 صباحًا</option>
<option>الأحد 11:00 صباحًا</option>
<option>الأحد 12:00 مساءً</option>
<option>الأحد 1:00 مساءً</option>
<option>الأحد 2:00 مساءً</option>
<option>الأحد 3:00 مساءً</option>
<option>الأحد 4:00 مساءً</option>
<option>الأحد 5:00 مساءً</option>
<option>الأحد 6:00 مساءً</option>
<option>الأحد 7:00 مساءً</option>
<option>الأحد 8:00 مساءً</option>

<option>الاثنين 10:00 صباحًا</option>
<option>الاثنين 11:00 صباحًا</option>
<option>الاثنين 12:00 مساءً</option>
<option>الاثنين 1:00 مساءً</option>
<option>الاثنين 2:00 مساءً</option>
<option>الاثنين 3:00 مساءً</option>
<option>الاثنين 4:00 مساءً</option>
<option>الاثنين 5:00 مساءً</option>
<option>الاثنين 6:00 مساءً</option>
<option>الاثنين 7:00 مساءً</option>
<option>الاثنين 8:00 مساءً</option>

<option>الثلاثاء 10:00 صباحًا</option>
<option>الثلاثاء 11:00 صباحًا</option>
<option>الثلاثاء 12:00 مساءً</option>
<option>الثلاثاء 1:00 مساءً</option>
<option>الثلاثاء 2:00 مساءً</option>
<option>الثلاثاء 3:00 مساءً</option>
<option>الثلاثاء 4:00 مساءً</option>
<option>الثلاثاء 5:00 مساءً</option>
<option>الثلاثاء 6:00 مساءً</option>
<option>الثلاثاء 7:00 مساءً</option>
<option>الثلاثاء 8:00 مساءً</option>

<option>الأربعاء 10:00 صباحًا</option>
<option>الأربعاء 11:00 صباحًا</option>
<option>الأربعاء 12:00 مساءً</option>
<option>الأربعاء 1:00 مساءً</option>
<option>الأربعاء 2:00 مساءً</option>
<option>الأربعاء 3:00 مساءً</option>
<option>الأربعاء 4:00 مساءً</option>
<option>الأربعاء 5:00 مساءً</option>
<option>الأربعاء 6:00 مساءً</option>
<option>الأربعاء 7:00 مساءً</option>
<option>الأربعاء 8:00 مساءً</option>

<option>الخميس 10:00 صباحًا</option>
<option>الخميس 11:00 صباحًا</option>
<option>الخميس 12:00 مساءً</option>
<option>الخميس 1:00 مساءً</option>
<option>الخميس 2:00 مساءً</option>
<option>الخميس 3:00 مساءً</option>
<option>الخميس 4:00 مساءً</option>
<option>الخميس 5:00 مساءً</option>
<option>الخميس 6:30 مساءً</option>
</select>
</div>

<div class="submit-group">
<input type="submit" value="إرسال">
</div>
</form>
</div>
</body>
</html>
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
 </div>
</body>
</html>