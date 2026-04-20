<!DOCTYPE html>
 <html lang="ar" dir="rtl">
 <head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title> معرض  اﻟﺼور </title>
<style>
     body {
 font-family: "Cairo", sans-serif;
  margin: 0;
    padding: 0;
    text-align: center;
    background-color: #f9dce7; 
    direction: rtl;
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
 .card {
    background-color: #ffffff;
    width: 80%;
    margin: 20px auto;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
    text-align: center;
 }
 img.fixed {
    width: 250px;
    border-radius: 12px;
 }
 img.responsive {
    width: 100%;
    border-radius: 12px;
 }
 .caption {
    color: #666;
    margin-top: 10px;
 }
.bg-box {
    background-image: url("https://images.unsplash.com/photo-1525909002-1b05e0c869d7?auto=format&fit=crop&w=800&q=60");
    background-size: cover;
    background-position: center;
    padding: 60px 10px;
    border-radius: 15px;
    color: #444;
 }
 figure {
    margin: 0;
    text-align: center;
 }
 figure img {
 width: 130px;
 height: 130px;
    border-radius: 50%;
 }
 figcaption {
    margin-top: 10px;
    font-size: 18px;
    color: #444;
 }
 .links {
    margin-top: 15px;
 }
 .links a {
 display: block;
    background-color: #f2c5d8;
    margin: 10px;
    padding: 12px;
    border-radius: 10px;
 color: #333;
color: #333;
    text-decoration: none;
    font-size: 18px;
 }
 .links a:hover {
    background-color: #f1b5cf;
 }
</style>
</head>
 <body>
 <header>
    <img src="logo-removebg-preview.png" alt=" ﺷﻌﺎر ">
    <h1> ﺻﺎﻟون رونق الجمال </h1>
 </header>
 <?php
$showImages = true;

$extraImages = [
    "https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=900&q=80",
    "",
    "https://images.unsplash.com/photo-1525609002-1b05e0c869d7?w=900&q=80"
];
?>
 <main>
 <section class="card intro">
    <?php if ($showImages): ?>
        <h2>عرض طرق إدراج الصور</h2>
        <p>المعرض متاح حالياً</p>
    <?php else: ?>
        <h2>المعرض غير متاح حالياً</h2>
    <?php endif; ?>
</section>
 <section class="card">
    <h3>1. تسريحاتنا   </h3>
    <img class="fixed" src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=900&q=80">
    <p class="caption"> ﻫﺬه ﺻورة بحجم ثابت </p>
 </section>
 <section class="card">
    <h3>2. ﺻورة Responsive</h3>
    <img class="responsive" src="data:image/webp;base64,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">
    <p class="caption"> ﻫﺬه ﺻورة تتناسب ﻣﻊ حجم اﻟﺸﺎﺷﺔ (width:100%)</p>
 </section>
<section class="card">
    <h3>3. استخدام ( ﺻور بأحجام مختلفة )</h3>
    <picture>
        <source srcset="https://images.unsplash.com/photo-1526045478516-99145907023c?w=400&q=60"
         media="(max-width:500px)">
        <img class="responsive" src="https://images.unsplash.com/photo-1526045478516-99145907023c?w=800&q=80">
    </picture>
 </section>
 <section class="card">
    <h3>صور إضافية باستخدام Loop</h3>
    <?php
    $count = 0;
    foreach ($extraImages as $img) {
        if ($img == "") {
            continue;
        }
        echo "<img class='responsive' src='$img'>";
        $count++;
        if ($count == 2) {
            break;
        }
    }
    ?>
</section>
 <section class="card">
    <h3>4. ﺻورة دائرية + تسمية </h3>
    <figure>
        <img src="https://randomuser.me/api/portraits/women/44.jpg">
        <figcaption> أخصائية التجميل - نور زيني </figcaption>
    </figure>
 </section>
 <section class="card">
    <h3>5. شبكة ﺻور </h3>
    <div class="grid">
        <img src="https://images.unsplash.com/photo-1503023345310-bd7c1de61c7d?w=400&q=80">
        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&q=80">
        <img src="https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e?w=400&q=80">
    </div>
 </section>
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
 </main>
 </body>
 </html>