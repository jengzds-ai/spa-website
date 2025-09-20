<?php
// db.php

$servername = "localhost"; // หรือ 127.0.0.1
$username = "root";       // ชื่อผู้ใช้ของฐานข้อมูล (ปกติของ XAMPP คือ root)
$password = "";           // รหัสผ่านของฐานข้อมูล (ปกติของ XAMPP คือ เว้นว่างไว้)
$dbname = "my_app_db";    // ชื่อฐานข้อมูลที่เราสร้าง

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ตั้งค่า charset เป็น utf8mb4 เพื่อรองรับภาษาไทย
$conn->set_charset("utf8mb4");
?>