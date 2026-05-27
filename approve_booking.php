<?php

session_start();

$conn = new mysqli("localhost","root","","skvsn_db");

include 'mail_config.php';

$id = $_GET['id'];

/* Update status */
$conn->query("
UPDATE bookings
SET status='Approved'
WHERE id='$id'
");

/* Get booking details */
$result = $conn->query("
SELECT * FROM bookings
WHERE id='$id'
");

$row = $result->fetch_assoc();

$email = $row['email'];

$username = $row['username'];

$payment_link =
"http://localhost/semester 2/payment.php?id=".$id;

/* Email subject */
$subject = "Booking Approved - TVK Event Management";

/* Email body */
$body = "

<h2>Booking Approved</h2>

<p>Hello $username,</p>

<p>Your booking has been approved.</p>

<p><b>Event Type:</b> {$row['event_type']}</p>

<p><b>Event Date:</b> {$row['event_date']}</p>

<p><b>Total Amount:</b> {$row['total']} LKR</p>

<p>
<a href='$payment_link'
style='background:green;
color:white;
padding:10px 20px;
text-decoration:none;'>

Pay Now

</a>
</p>

<p>Thank you for choosing TVK Event Management.</p>

";

/* Send email */
sendMail($email, $subject, $body);

header("Location: admin_bookings.php");

?>