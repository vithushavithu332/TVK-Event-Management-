<?php

session_start();

$conn = new mysqli("localhost","root","","skvsn_db");

include 'mail_config.php';

$id = $_GET['id'];

/* Update status */
$conn->query("
UPDATE bookings
SET status='Rejected'
WHERE id='$id'
");

/* Get booking */
$result = $conn->query("
SELECT * FROM bookings
WHERE id='$id'
");

$row = $result->fetch_assoc();

$email = $row['email'];

$username = $row['username'];

/* Email */
$subject = "Booking Rejected - TVK Event Management";

$body = "

<h2>Booking Rejected</h2>

<p>Hello $username,</p>

<p>

We are sorry.

Your booking request has been rejected.

</p>

<p>

Please contact support for more details.

</p>

<p>TVK Event Management</p>

";

/* Send mail */
sendMail($email, $subject, $body);

header("Location: admin_bookings.php");

?>