<?php
// booking.php

session_start();

// 1. ตรวจสอบว่าล็อกอินหรือยัง ถ้ายัง ให้ส่งไปหน้า login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html?error=pleaselogin");
    exit();
}

// 2. ตรวจสอบว่ามีข้อมูลบริการส่งมาหรือไม่
if (!isset($_GET['service_name']) || !isset($_GET['duration_price'])) {
    header("Location: index.html"); // ถ้าไม่มีข้อมูล ให้กลับหน้าแรก
    exit();
}

// 3. รับข้อมูลจาก URL และแยกค่า
$service_name = htmlspecialchars($_GET['service_name']);
$duration_price = $_GET['duration_price'];
$parts = explode('|', $duration_price);
$duration = isset($parts[0]) ? intval($parts[0]) : 0;
$price = isset($parts[1]) ? floatval($parts[1]) : 0.0;

// 4. ถ้าข้อมูลไม่ถูกต้อง ให้กลับหน้าแรก
if ($duration <= 0 || $price <= 0) {
    header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ยืนยันการจอง</title>
    <style>
        body { margin: 0; font-family: sans-serif; background-color: #e9ecef; }
        .navbar { display: flex; justify-content: space-between; align-items: center; background-color: #ffffff; padding: 10px 20px; border-bottom: 1px solid #dee2e6; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .navbar-left .logo-placeholder img { height: 50px; }
        .navbar-right { display: flex; align-items: center; gap: 10px; }
        .btn { display: inline-block; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; color: white; text-decoration: none; text-align: center; }
        .btn-home { background-color: #6c757d; }
        .btn-feature { background-color: #17a2b8; }
        .btn-login { background-color: #007bff; }
        .btn-signup { background-color: #28a745; }
        .btn:hover { opacity: 0.9; }
        .btn-logout { background-color: #dc3545; }
        #welcome-message { padding: 10px 15px; font-size: 16px; color: #333; font-weight: bold; align-self: center; }
        main { padding: 40px 20px; }
        .booking-container { max-width: 600px; margin: 40px auto; padding: 30px; background-color: #ffffff; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); text-align: center; }
        .booking-container h2 { margin-top: 0; color: #333; font-size: 28px; margin-bottom: 25px; }
        .booking-details p { font-size: 18px; color: #555; line-height: 1.8; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 15px; }
        .booking-details p strong { color: #333; }
        .booking-details p:last-child { border-bottom: none; }
        .btn-confirm { background-color: #28a745; font-size: 18px; padding: 12px 30px; margin-top: 20px; }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="navbar-left"><a href="index.html" class="logo-placeholder"><img src="รูป/f874c784-cdba-4a2c-8941-5e3048b08beb.jpg" alt="โลโก้"></a></div>
        <div class="navbar-right">
            <a href="index.html" class="btn btn-home">หน้าหลัก</a><a href="massage.html" class="btn btn-feature">นวด</a><a href="spa.html" class="btn btn-feature">สปา</a><a href="rehab.html" class="btn btn-feature">ฟื้นฟูร่างกาย</a><a href="login.html" class="btn btn-login" id="login-btn">เข้าสู่ระบบ</a><a href="register.html" class="btn btn-signup" id="register-btn">สมัครสมาชิก</a><span id="welcome-message" style="display:none;"></span><a href="#" id="logout-btn" class="btn btn-logout" style="display:none;">ออกจากระบบ</a>
        </div>
    </header>
    <main>
        <div class="booking-container">
            <h2>ตรวจสอบและยืนยันการจอง</h2>
            <div class="booking-details">
                <p><strong>คุณ:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
                <p><strong>บริการ:</strong> <?php echo $service_name; ?></p>
                <p><strong>ระยะเวลา:</strong> <?php echo $duration; ?> นาที</p>
                <p><strong>ราคา:</strong> <?php echo number_format($price, 2); ?> บาท</p>
            </div>
            
            <!-- ฟอร์มนี้จะส่งข้อมูลไปที่ booking_process.php เพื่อบันทึก -->
        <!-- เปลี่ยน action ให้ชี้ไปที่ booking-form.php -->
<form action="booking-form.php" method="POST">
    <input type="hidden" name="service_name" value="<?php echo $service_name; ?>">
    <input type="hidden" name="duration" value="<?php echo $duration; ?>">
    <input type="hidden" name="price" value="<?php echo $price; ?>">
    <!-- เปลี่ยนข้อความในปุ่ม -->
    <button type="submit" class="btn btn-confirm">ดำเนินการต่อ</button>
</form>
        </div>
    </main>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loginBtn = document.getElementById('login-btn'); const registerBtn = document.getElementById('register-btn'); const welcomeMessage = document.getElementById('welcome-message'); const logoutBtn = document.getElementById('logout-btn');
            function updateUserStatus() { if (localStorage.getItem('isLoggedIn') === 'true') { const username = localStorage.getItem('username'); loginBtn.style.display = 'none'; registerBtn.style.display = 'none'; welcomeMessage.textContent = 'สวัสดี, ' + username; welcomeMessage.style.display = 'inline'; logoutBtn.style.display = 'inline-block'; } else { loginBtn.style.display = 'inline-block'; registerBtn.style.display = 'inline-block'; welcomeMessage.style.display = 'none'; logoutBtn.style.display = 'none'; } }
            logoutBtn.addEventListener('click', function(event) { event.preventDefault(); localStorage.removeItem('isLoggedIn'); localStorage.removeItem('username'); window.location.href = 'logout.php'; });
            updateUserStatus();
        });
    </script>
</body>
</html>