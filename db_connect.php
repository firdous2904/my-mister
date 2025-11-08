<?php
$host = "localhost";
$user = "root";       // user MySQL
$pass = "";           // password MySQL
$dbname = "attendance_db";

// สร้าง connection
$conn = new mysqli($host, $user, $pass, $dbname);

// ตรวจสอบ connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
