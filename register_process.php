<?php
require 'db.php';

function display_error_page($message) {
    echo <<<HTML
<!DOCTYPE html><html lang="th"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>เกิดข้อผิดพลาด</title><style>body{margin:0;font-family:sans-serif;background-color:#e9ecef;display:flex;justify-content:center;align-items:center;height:100vh;}.error-container{max-width:450px;padding:40px;background-color:#ffffff;border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,0.1);text-align:center;border-top:5px solid #dc3545;}.error-container h1{color:#dc3545;font-size:28px;margin-top:0;margin-bottom:15px;}.error-container p{color:#333;font-size:18px;line-height:1.6;margin-bottom:30px;}.btn-back{display:inline-block;padding:12px 25px;border:none;border-radius:5px;cursor:pointer;font-size:16px;color:white;text-decoration:none;background-color:#007bff;transition:background-color 0.2s ease;}.btn-back:hover{background-color:#0056b3;}</style></head><body><div class="error-container"><h1>เกิดข้อผิดพลาด!</h1><p>$message</p><a href="register.html" class="btn-back">กลับไปที่หน้าสมัครสมาชิก</a></div></body></html>
HTML;
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $phone = $_POST['phone'];
    $password_plain = $_POST['password'];

    // --- ตรวจสอบความยาวรหัสผ่าน (6 ตัวขึ้นไป) ---
    if (strlen($password_plain) < 6) {
        display_error_page("รหัสผ่านต้องมีความยาวอย่างน้อย 6 ตัวอักษร");
    }
    
    $password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username, phone, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("Error preparing statement: ". $conn->error);
    }

    $stmt->bind_param("sss", $username, $phone, $password_hashed);

    try {
        $stmt->execute();
        header("Location: login.html?register=success");
        exit();
    } catch (mysqli_sql_exception $e) {
        $errorMessage = "เกิดข้อผิดพลาดบางอย่างกับฐานข้อมูล";
        if ($e->getCode() == 1062) {
            if (strpos($e->getMessage(), 'username') !== false) {
                $errorMessage = "ขออภัย, ชื่อผู้ใช้นี้มีผู้ใช้งานแล้ว";
            } elseif (strpos($e->getMessage(), 'phone') !== false) {
                $errorMessage = "ขออภัย, เบอร์โทรศัพท์นี้มีผู้ใช้งานแล้ว";
            }
        }
        display_error_page($errorMessage);
    }

    $stmt->close();
    $conn->close();
}
?>