<?php
$conn = new mysqli("localhost", "root", "", "salon_db");

if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
