<?php
session_start();

$conn = new mysqli("localhost", "root", "", "skvsn_db");

if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}

$id = $_GET['id'];

$sql = "SELECT * FROM bookings WHERE id='$id'";
$result = $conn->query($sql);

$row = $result->fetch_assoc();
$_SESSION['edit_booking_id'] = $row['id'];
$_SESSION['editing_booking'] = true;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Booking</title>
    <link rel="stylesheet" href="stylesheet3.2.css">
</head>
<body>

<div class="booking-container">

<h1 class="booking-title">Edit Booking</h1>

<form action="update_booking.php" method="POST">

    <!-- Hidden ID -->
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    <div class="booking-input">

        User Name:
        <input type="text"
               name="name"
               value="<?php echo $row['username']; ?>"
               readonly>

        <br><br>

        Phone No:
        <input type="text"
               name="phoneno"
               value="<?php echo $row['phoneno']; ?>"
               required>

        <br><br>

        Number of Guests:
        <input type="text"
               name="guests"
               value="<?php echo $row['guests']; ?>"
               required>

    </div>

    <div class="booking-select">

        <label>Event Type</label><br>

        <select name="event_type" required>

            <option value="Birthday"
            <?php if($row['event_type']=="Birthday") echo "selected"; ?>>
            Birthday
            </option>

            <option value="Wedding"
            <?php if($row['event_type']=="Wedding") echo "selected"; ?>>
            Wedding
            </option>

            <option value="Corporate"
            <?php if($row['event_type']=="Corporate") echo "selected"; ?>>
            Corporate
            </option>

            <option value="Others"
            <?php if($row['event_type']=="Others") echo "selected"; ?>>
            Others
            </option>

        </select>

    </div>

    <br>

    <div class="booking-input">

        <label>Event Date</label><br>

        <input type="date"
               name="event_date"
               value="<?php echo $row['event_date']; ?>"
               required>

    </div>

    <br>

    <div class="booking-input">

        <label>Services</label><br>

<textarea name="selected_items"
rows="6"
class="booking-textarea"><?php

if (!empty($_SESSION['cart'])) {

    $itemsText = "";
    $total = 0;

    foreach ($_SESSION['cart'] as $name => $data) {

        $itemsText .= $name . " - " .
                      $data['price'] . " LKR\n";

        $total += $data['price'];
    }

    $itemsText .= "\nTotal: " . $total . " LKR";

    echo trim($itemsText);

} else {

    echo htmlspecialchars($row['services']);
}
?></textarea>

    </div>
    <br>
    <br>

    <a href="services.php"class="btn">Reselect the services</a>
    <br>
    <br>
    <br>

    <center>
        <button type="submit" class="btn">
            Update Booking
        </button>
    </center>

</form>

</div>

</body>
</html>