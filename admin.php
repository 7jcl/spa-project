<?php
include "db.php";

// Fetch all bookings
$sql = "SELECT * FROM bookings";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>لوحة التحكم - الحجوزات</title>
<style>
table {
    width: 90%;
    border-collapse: collapse;
    margin: 20px auto;
}
th, td {
    border: 1px solid #999;
    padding: 10px;
    text-align: center;
}
th {
    background-color: #f8d7e2;
}
a.delete-btn {
    color: white;
    background: #d9534f;
    padding: 5px 10px;
    border-radius: 5px;
    text-decoration: none;
}
a.delete-btn:hover {
    background: #c9302c;
}
</style>
</head>

<body>

<h2 style="text-align:center;">جميع الحجوزات</h2>

<table>
    <tr>
        <th>#</th>
        <th>الاسم</th>
        <th>الوقت </th>
        <th>الخدمة</th>
        <th>الأيام المختارة</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['fullName']; ?></td>
        <td><?php echo $row['time']; ?></td>
        <td><?php echo $row['service']; ?></td>
        <td><?php echo $row['day_selected']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
