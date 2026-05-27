
<?php

$conn = new mysqli("localhost","root","","skvsn_db");

$order_id = $_POST['order_id'];

$sql = "UPDATE bookings
SET payment_status='Paid'
WHERE id='$order_id'";

$conn->query($sql);

?>

<h1>Payment Successful</h1>