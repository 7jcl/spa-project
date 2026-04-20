<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: adminlogin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم - صالون رونق الجمال</title>
    <style>
        body { font-family: Arial; background: #ffe6f0; text-align: center; padding: 50px; }
        .container { background: white; padding: 30px; border-radius: 15px; display: inline-block; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h1 { color: #d63384; }
        .menu-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px; }
        .card { background: #ff69b4; color: white; padding: 20px; border-radius: 10px; text-decoration: none; font-weight: bold; }
        .card:hover { background: #d63384; }
        .logout { color: #666; text-decoration: none; display: block; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>مرحباً بك في لوحة الإدارة</h1>
        <div class="menu-grid">
            <a href="admin.php" class="card">عرض الحجوزات</a>
            <a href="noor_home.php" class="card">معاينة الموقع</a>
        </div>
        <a href="logout_db.php" class="logout">تسجيل الخروج</a>
    </div>
</body>
</html>