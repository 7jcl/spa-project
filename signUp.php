<?php
$conn = new mysqli("localhost", "root", "", "spa_db");

if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $message = "كلمة المرور غير متطابقة";
    } else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $hashed_password);

        if ($stmt->execute()) {
            $message = "تم إنشاء الحساب بنجاح";
        } else {
            $message = "حدث خطأ: " . $stmt->error;
        }

        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تسجيل حساب - رونق الجمال</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(to right, #f8f0f5, #fce4ec);
    margin: 0;
    padding-top: 70px;
}

/* Navbar */
.navbar {
    position: fixed;
    top: 0;
    width: 100%;
    background-color: #d63384;
    padding: 12px;
    text-align: center;
    z-index: 1000;
}

.navbar a {
    color: white;
    margin: 0 12px;
    text-decoration: none;
    font-weight: bold;
}

.navbar a:hover {
    text-decoration: underline;
}

/* الفورم */
.container {
    display: flex;
    justify-content: center;
    align-items: center;
}

.register-box {
    background: white;
    padding: 30px;
    border-radius: 12px;
    width: 320px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    color: #d63384;
}

input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: 1px solid #ddd;
    border-radius: 6px;
}

button {
    width: 100%;
    padding: 12px;
    background-color: #d63384;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

button:hover {
    background-color: #b02a6b;
}

.message {
    text-align: center;
    margin-bottom: 10px;
    font-weight: bold;
    color: red;
}
</style>

</head>

<body>

<!-- روابط التنقل -->
<div class="navbar">
    <a href="noor_home.php">الصفحة الرئيسية</a>
    <a href="noor_pics.php">معرض الصور</a>
    <a href="noor_team.php">فريق العمل</a>
    <a href="joudy_Price_Time.php">المواعيد والأسعار</a>
    <a href="qhandora_booking.php">حجز موعد</a>
</div>

<div class="container">
<div class="register-box">

<h2>إنشاء حساب</h2>

<?php if ($message != ""): ?>
    <div class="message">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<form method="POST">

<input type="text" name="username" placeholder="اسم المستخدم" required>
<input type="email" name="email" placeholder="البريد الإلكتروني" required>
<input type="password" name="password" placeholder="كلمة المرور" required>
<input type="password" name="confirm_password" placeholder="تأكيد كلمة المرور" required>

<button type="submit">تسجيل</button>

</form>

<p style="text-align:center; margin-top:10px;">
عندك حساب؟ <a href="login.php">تسجيل الدخول</a>
</p>

</div>
</div>

</body>
</html>

<!-- <form method="POST" action="sigUp_db.php"> -->
        <!-- <input type="text" name="username" placeholder="اسم المستخدم" required>

        <input type="email" name="email" placeholder="البريد الإلكتروني" required>

        <input type="password" name="password" placeholder="كلمة المرور" required>

        <input type="password" name="confirm_password" placeholder="تأكيد كلمة المرور" required>

        <button type="submit">تسجيل</button>

    </form> -->
 
   <!-- <p style="text-align:center; margin-top:10px;">
    عندك حساب؟
    <a href="login.php">تسجيل الدخول</a>
</p> -->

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