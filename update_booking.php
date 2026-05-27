<?php
session_start();

$conn = new mysqli("localhost", "root", "", "skvsn_db");

if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}

$id = $_POST['id'];
$phoneno = $_POST['phoneno'];
$event_type = $_POST['event_type'];
$event_date = $_POST['event_date'];
$guests = $_POST['guests'];

$services = $_POST['selected_items'];

$sql = "UPDATE bookings SET
        phoneno='$phoneno',
        event_type='$event_type',
        event_date='$event_date',
        guests='$guests',
        services='$services'
        WHERE id='$id'";
if ($conn->query($sql) === TRUE) {

    unset($_SESSION['editing_booking']);
    unset($_SESSION['edit_booking_id']);
    unset($_SESSION['cart']);

    header("Location: my_bookings.php");
}

 else {

    echo "Error updating booking";

}
?>