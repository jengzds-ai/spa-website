<?php
// logout.php

session_start(); // เริ่ม session

// ลบข้อมูล session ทั้งหมด
$_SESSION = array();

// ทำลาย session
session_destroy();

// ส่งผู้ใช้กลับไปยังหน้าแรก
header("Location: index.html");
exit();
?>