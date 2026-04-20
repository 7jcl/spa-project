<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>صالون رويق الجمال</title>
   <style>
    body {
    font-family: "Cairo", sans-serif;
    margin: 0;
    padding: 0;
    background-color: #fddde6; 
    direction: rtl;
    text-align: center;
}
header {
    background-color: #ffccd5;
    padding: 20px;
    border-bottom: 2px solid #e9a7b1;
 }
 header img {
    width: 60px;
 }
header h1 {
    margin: 10px 0 0 0;
    color: #a64455;
 }

.logo {
    width: 80px;
    display: block;
    margin: 0 auto;
}

main {
    padding: 20px;
}

.about {
    background-color: #ffffff;
    margin: 20px auto;
    padding: 20px;
    width: 80%;
    border-radius: 15px;
    box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
}

.about h2 {
    margin-bottom: 10px;
    color: #d65070;
    font-size: 22px;
}


.team ul {
    list-style: none;
    padding: 0;
}

.team ul li {
    background-color: #f2c5d8;  
    margin: 10px;
    padding: 10px;
    border-radius: 10px;
    color: #333;
    font-size: 18px;
}


.menu ul {
    list-style: none;
    padding: 0;
}

.menu ul li {
    background-color: #f2c5d8;
    margin: 10px;
    padding: 10px;
    border-radius: 10px;
}

.menu ul li a {
    text-decoration: none;
    color: #333;
    font-size: 18px;
}
   </style>
</head>
<body>

<header>
    <img src="logo-removebg-preview.png" alt=" ﺷﻌﺎر ">
    <h1> ﺻﺎﻟون رونق الجمال </h1>
 </header>
<?php
$team = [
    "اخصائية التجميل: نور زيني",
    "اخصائيه الشعر: جودي القثامي",
    "اخصائية البشرة: رتاج منديلي",
    "للحجوزات: غندورة القرشي"
];
?>

<main>

<section class="team about">
    <h2>فريق العمل:</h2>
   <ul>
    <?php
    foreach ($team as $member) {
        echo "<li>$member</li>";
    }
    ?>
</ul>
</section>

<section class="about">
    <h2>خدمة مميزة لكل عميلة</h2>
    <p>نحن نهتم بجمالك ونقدم لك أفضل الخدمات وأجودها لتكوني في أبهى حال دائماً.</p>
</section>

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
    </ul>
</nav>
</main>
</body>
</html>