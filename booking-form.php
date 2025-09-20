<?php
session_start();
require 'db.php'; // เรียกใช้ db เพื่อดึงข้อมูลผู้ใช้

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html?error=pleaselogin");
    exit();
}

// ดึงข้อมูลผู้ใช้ที่ล็อกอินอยู่ เพื่อเอาชื่อกับเบอร์โทรมาใส่ให้เลย
$user_id = $_SESSION['user_id'];
$user_name = '';
$user_phone = '';

$stmt = $conn->prepare("SELECT username, phone FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if($user = $result->fetch_assoc()){
    $user_name = $user['username'];
    $user_phone = $user['phone'];
}
$stmt->close();

// รับข้อมูลบริการที่ส่งมาจากหน้า booking.php
$service_name = htmlspecialchars($_POST['service_name']);
$duration = intval($_POST['duration']);
$price = floatval($_POST['price']);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>กรอกข้อมูลการจอง</title>
    <style>
        /* (คัดลอก CSS จากไฟล์ booking.php มาได้เลย) */
        body { margin: 0; font-family: sans-serif; background-color: #e9ecef; }
        .navbar { display: flex; justify-content: space-between; align-items: center; background-color: #ffffff; padding: 10px 20px; border-bottom: 1px solid #dee2e6; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .navbar-left .logo-placeholder img { height: 50px; }
        .navbar-right { display: flex; align-items: center; gap: 10px; }
        .btn { display: inline-block; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; color: white; text-decoration: none; text-align: center; }
        .btn-logout { background-color: #dc3545; }
        main { padding: 40px 20px; }
        .booking-container { max-width: 600px; margin: 40px auto; padding: 30px; background-color: #ffffff; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .booking-container h2 { text-align: center; margin-top: 0; color: #333; }
        .summary { background-color: #f8f9fa; border: 1px solid #dee2e6; border-radius: 5px; padding: 15px; margin-bottom: 25px; text-align: left; }
        .form-group { margin-bottom: 15px; text-align: left; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-confirm { background-color: #28a745; width: 100%; font-size: 18px; padding: 12px; margin-top: 20px; }
    </style>
</head>
<body>
    <header class="navbar">
        <!-- (Navbar เหมือนหน้าอื่นๆ) -->
    </header>
    <main>
        <div class="booking-container">
            <h2>กรอกข้อมูลเพื่อทำการนัดหมาย</h2>

            <div class="summary">
                <p><strong>บริการ:</strong> <?php echo $service_name; ?> (<?php echo $duration; ?> นาที)</p>
                <p><strong>ราคา:</strong> <?php echo number_format($price, 2); ?> บาท</p>
            </div>

            <form action="booking_process.php" method="POST">
                <!-- ส่งข้อมูลบริการต่อไปอีกทอดแบบซ่อนๆ -->
                <input type="hidden" name="service_name" value="<?php echo $service_name; ?>">
                <input type="hidden" name="duration" value="<?php echo $duration; ?>">
                <input type="hidden" name="price" value="<?php echo $price; ?>">

                <div class="form-group">
                    <label for="customer_name">ชื่อผู้จอง:</label>
                    <input type="text" id="customer_name" name="customer_name" value="<?php echo htmlspecialchars($user_name); ?>" required>
                </div>
                <div class="form-group">
                <label for="booking_date">วันที่ต้องการนัดหมาย:</label>
                 <input type="date" id="booking_date" name="booking_date" required>
                </div>
                <div class="form-group">
                <label for="num_persons">จำนวนผู้เข้าใช้บริการ:</label>
            <select id="num_persons" name="num_persons" class="form-group input">
                <option value="1">1 คน</option>
                <option value="2">2 คน</option>
                <option value="3">3 คน</option>
                <option value="4">4 คน</option>
            </select>
</div>
                <div class="form-group">
                    <label for="customer_phone">เบอร์โทรศัพท์:</label>
                    <input type="tel" id="customer_phone" name="customer_phone" value="<?php echo htmlspecialchars($user_phone); ?>" required>
                </div>
                <div class="form-group">
                    <label for="booking_date">วันที่ต้องการนัดหมาย:</label>
                    <input type="date" id="booking_date" name="booking_date" required>
                </div>
                <div class="form-group">
                    <label for="booking_time">เวลาที่ต้องการนัดหมาย:</label>
                    <input type="time" id="booking_time" name="booking_time" required>
                </div>

                <button type="submit" class="btn btn-confirm">ยืนยันการนัดหมาย</button>
            </form>
        </div>
    </main>
</body>
</html>