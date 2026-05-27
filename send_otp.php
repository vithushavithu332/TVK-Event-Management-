<?php
$conn = new mysqli("localhost", "root", "", "skvsn_db");

$phone = $_POST['phone'] ?? '';

// Generate 6-digit OTP
$otp = rand(100000, 999999);

// Expiry time (5 minutes)
$expiry = date("Y-m-d H:i:s", strtotime("+5 minutes"));

// Save OTP in DB
$stmt = $conn->prepare("UPDATE user SET otp=?, otp_expiry=? WHERE phone=?");
$stmt->bind_param("sss", $otp, $expiry, $phone);
$stmt->execute();

// 👉 For now (testing), show OTP on screen
echo "Your OTP is: " . $otp;

// In real system → send SMS here
?>