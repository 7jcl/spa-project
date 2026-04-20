<!DOCTYPE html>
 <html lang="ar" dir="rtl">
 <head>
    <meta charset="UTF-8">
    <title> ﺻﺎﻟون رونق الجمال </title>
    <link rel="stylesheet" href="style.css">
    <style>
         body {
 font-family: "Tahoma";
    background-color: #ffe6eb;
    margin: 0;
    padding: 0;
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
 .box, .video-box {
    background-color: #fff;
    width: 70%;
    margin: 25px auto;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0px 0px 10px #ddc2c6;
 }
 h2 {
    color: #a64455;
 }
 ul {
 list-style: none;
    padding: 0;
 }
 li {
    margin: 12px 0;
 }
 a {
    color: #d14d6d;
    text-decoration: none;
    font-weight: bold;
 }
 a:hover {
    text-decoration: underline;
}
 .video-box video {
    width: 80%;
    border-radius: 10px;
    margin-top: 15px;
 }
 footer {
    background-color: #ffccd5;
    padding: 15px;
    margin-top: 25px;
    color: #a64455;
    font-size: 14px;
}
    </style>
 </head>
 <body>
   <?php
function welcomeMessage() {
    return "نرحب بكن في صالون رونق الجمال 💕";
}
?>
 <header>
    <img src="logo-removebg-preview.png" alt=" ﺷﻌﺎر ">
    <h1> ﺻﺎﻟون رونق الجمال </h1>
     <p><?php echo welcomeMessage(); ?></p>
 </header>
 <main>
    <section class="box">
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
        <a href="signUp.php">تسجيل جديد</a>
        <a href="adminlogin.php">دخول الإدارة</a>
    </div>
</div>
    </ul>
    </section>
    <section class="video-box">
        <h2> فيديو ﻋﻦ العناية بالشعر </h2>
        <video controls poster="https://cdn.pixabay.com/photo/2016/11/29/09/08/hairdresser-1866580_1280.jpg">
            <source src="hair.mp4" type="video/mp4">
            المتصفح  ﻻ يدعم ﻋﺮض الفيديو
        </video>
    </section>
</main>
 <footer>
    <p>
       اعداد الطالبات: نور زيني - جودي القثامي - رتاج منديلي - لجين عقل - لولوة الدوسري - غندورةالقرشي  
 </footer>
 </body>
 </html>