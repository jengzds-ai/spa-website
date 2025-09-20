<?php
// login_process.php

// เริ่มต้น session เพื่อจดจำการล็อกอิน
session_start();

// เรียกใช้ไฟล์เชื่อมต่อฐานข้อมูล
require 'db.php';

// ตรวจสอบว่ามีการส่งข้อมูลมาแบบ POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // รับค่าจากฟอร์ม
    $username = $_POST['username'];
    $password_plain = $_POST['password'];

    // --- เตรียมคำสั่ง SQL เพื่อดึงข้อมูลผู้ใช้ ---
    // เลือกผู้ใช้จาก username ที่ตรงกัน
    $sql = "SELECT id, username, password FROM users WHERE username = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // --- ตรวจสอบผลลัพธ์ ---
    // ตรวจสอบว่าเจอผู้ใช้ในฐานข้อมูลหรือไม่ (ควรจะเจอแค่ 1 คน)
    if ($result->num_rows === 1) {
        
        // ดึงข้อมูลผู้ใช้ออกมา
        $user = $result->fetch_assoc();

        // ตรวจสอบรหัสผ่านที่ผู้ใช้กรอก (password_plain) กับรหัสผ่านที่เข้ารหัสไว้ในฐานข้อมูล (user['password'])
        if (password_verify($password_plain, $user['password'])) {
            // ถ้ารหัสผ่านถูกต้อง
            
            // สร้าง Session เพื่อเก็บข้อมูลผู้ใช้ที่ล็อกอินแล้ว
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            // ส่งผู้ใช้ไปยังหน้า dashboard
            header("Location: index.html");
            exit(); // ออกจากการทำงานของสคริปต์ทันทีหลังจาก redirect

        } else {
            // ถ้ารหัสผ่านไม่ถูกต้อง
            // ส่งกลับไปหน้า login พร้อมกับ error
            header("Location: login.html?error=1");
            exit();
        }

    } else {
        // ถ้าไม่พบชื่อผู้ใช้ในระบบ
        // ส่งกลับไปหน้า login พร้อมกับ error
        header("Location: login.html?error=1");
        exit();
    }

    $stmt->close();
    $conn->close();
}
?>