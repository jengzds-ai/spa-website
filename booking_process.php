<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html?error=pleaselogin");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. รับข้อมูลทั้งหมดจากฟอร์ม booking-form.php
    $user_id = $_SESSION['user_id'];
    $service_name = $_POST['service_name'];
    $duration = $_POST['duration']; 
    $price = $_POST['price'];
    $customer_name = $_POST['customer_name'];
    $customer_phone = $_POST['customer_phone'];
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];
    $num_persons = $_POST['num_persons'];

    // 2. รวมวันที่และเวลาเข้าด้วยกันให้เป็นรูปแบบ DATETIME ของ SQL
    $booking_datetime = $booking_date . ' ' . $booking_time . ':00';

    // 3. บันทึกลงฐานข้อมูล
    require 'db.php';

    // คำสั่ง SQL ใหม่ที่มี field ครบถ้วน
    $sql = "INSERT INTO bookings (user_id, service_name, duration, price, customer_name, customer_phone, booking_datetime) VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    // "isidsss" คือ Type ของข้อมูล: i=integer, s=string, d=double/decimal
    $stmt->bind_param("isidsss", $user_id, $service_name, $duration, $price, $customer_name, $customer_phone, $booking_datetime);

    if ($stmt->execute()) {
        header("Location: index.html?booking=success");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

} else {
    header("Location: index.html");
    exit();
}
?>