<?php
session_start();
$conn = new mysqli("localhost", "root", "", "skvsn_db");

$id = $_GET['id'];
$username = $_SESSION['username'];

// Delete only own booking
$sql = "DELETE FROM bookings WHERE id='$id' AND username='$username'";
$conn->query($sql);

header("Location: my_bookings.php");
exit();
?>