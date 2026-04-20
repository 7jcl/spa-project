
<!DOCTYPE html> 
<html lang="ar">
  <head>
    <meta charset="UTF-8">
    <title>المواعيد و الأسعار</title>
    <style>
      body {
        background-color: #fff0f5;
        direction: rtl;
        font-family: "Tahoma", sans-serif;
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
      h1 {
        font-size: 2em;
        color: #d63384;
        text-align: center;
        margin-top: 20px;
      }

      .t {
        width: 90%;
        margin: 20px auto;
        border-collapse: collapse;
        border-radius: 12px;
        overflow: hidden;
        text-align: center;
      }

      .t th, .t td {
        border: 2px solid #ff99cc;
        padding: 10px;
      }

      .t th {
        background-color: #ffb6c1;
        color: white;
      }


      .t tr {
        background-color: #ffe6f2;
      }

      .close {
        background-color: #f8d7da;
        color: #b30059;
        font-weight: bold;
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
 .main-btn {
    background-color: #f8c8dc;  /* وردي فاتح */
    color: #000;               /* أسود */
    padding: 12px 20px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

.main-btn:hover {
    background-color: #f4a6c0;  /* وردي أغمق */
    color: #000;               /* يظل أسود */
}
    </style>
  </head>
  <body>
    <header>
    <img src="logo-removebg-preview.png" alt=" ﺷﻌﺎر ">
    <h1> ﺻﺎﻟون رونق الجمال </h1>
 </header>
    <h1>  مواعيد الدوام </h1>
    <table class="t">
      <tr>
        <th>اليوم</th>
        <th>من</th>
        <th>إلى</th>
      </tr>
      <tr>
        <td>الأحد</td>
        <td>10:00 صباحا</td>
        <td>08:00 مساءا</td>
      </tr>
      <tr>
        <td>الاثنين</td>
        <td>10:00 صباحا</td>
        <td>08:00 مساءا</td>
      </tr>
      <tr>
        <td>الثلاثاء</td>
        <td>10:00 صباحا</td>
        <td>08:00 مساءا</td>
      </tr>
      <tr>
        <td>الأربعاء</td>
        <td>10:00 صباحا</td>
        <td>08:00 مساءا</td>
      </tr>
      <tr>
        <td>الخميس</td>
        <td>10:00 صباحا</td>
        <td>06:30 مساءا</td>
      </tr>
      <tr>
        <td colspan="3" class="close">الجمعة و السبت مغلق</td>
      </tr>
    </table>

    <h1>الأسعار</h1>
    <?php
$services = [
    ["name" => "استشوار شعر", "price" => 40 ],
    ["name" => "بروتين شعر", "price" => 700],
    ["name" => "قص شعر", "price" => 150],
    ["name" => "صبغة شعر", "price" => 350],
    ["name" => "تسريحة شعر", "price" => 200],
    ["name" => " مكياج بسيط ", "price" => 30],
    ["name" => " مكياج ثقيل", "price" => 200]
];



function applyDiscount($price) {
    return $price - ($price * 0.10); // 10% discount
}


?>



    <table class="t">
      <tr>
        <th>الخدمة</th>
        <th>السعر</th>
        <th> السعر بعد العرض</th>
      </tr>
      <?php foreach ($services as $item): ?>
        <?php
           $discounted = applyDiscount($item["price"]); ?>
        
        <tr>
            <td><?php echo $item["name"]; ?></td>
            <td><?php echo $item["price"]; ?></td>
            <td><?php if ($item["price"] < 50) {
              echo $item["price"];;
              continue; 
        } 
        echo $discounted; ?></td>
        </tr>
    <?php endforeach; ?>
      
    </table>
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
