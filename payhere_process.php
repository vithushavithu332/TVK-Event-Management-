<?php

session_start();

$conn = new mysqli("localhost","root","","skvsn_db");

$booking_id = $_POST['booking_id'];

$amount = $_POST['amount'];

$sql = "INSERT INTO payments
(booking_id, amount, payment_status)

VALUES

('$booking_id','$amount','Paid')";

$conn->query($sql);

$update = "UPDATE bookings
SET payment_status='Paid'
WHERE id='$booking_id'";

$conn->query($update);

echo "Payment Successful";
?>