
<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Booking Details</title>
    <link rel="stylesheet" href="stylesheet3.2.css">
</head>
<body>
    <header class="header">
        <div class="logo">
            <svg width="45" height="45" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
            <rect width="100" height="100" rx="20" fill="#3b82f6" />
            <text x="50%" y="68%" text-anchor="middle" fill="white" font-family="Verdana" font-weight="bold" font-size="35">TVK</text>
        </svg>
        <h2 style="margin:0; font-family: 'Segoe UI', sans-serif;">EVENT MANAGMENT</h2>
        </div>
        <nav>
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="services.php">Services</a>
            <a href="packages.php">Packages</a>
            <a href="gallery.php">Gallery</a>
            <a href="booking.php">Booking</a>
            <a href="contact1.php">Contact</a>
            
        </nav>
    </header>
    <div class="booking-container">
        <h1 class="booking-title">Event Booking Form</h1>

        <form action="confirm_booking.php" method="POST">

            <div class="booking-input">
                User Name: <input type="text" name="name" placeholder="Customer Name" required><br><br>
                Phone NO:<input type="text"name="phoneno"placeholder="Phone No"required><br><br>
                Number of guests: <input type="text" name="guests" placeholder="number of guests" required><br><br>

            </div>
            <div class="booking-select">
                <label class="booking-label">Event Type</label><br>
                <select name="event_type"required>
                    <option>Birthday</option>
                    <option>Wedding</option>
                    <option>Corporate</option>
                    <option>others</option>
                </select><br><br>
            </div>
            <div class="booking-input">
                <label class="booking-label">Event Date</label><br>
                <input type="date" name="event_date" required><br><br>
            </div>
            <div class="booking-input">
            <label class="booking-label">Selected List</label>
            <?php
if (!empty($_SESSION['cart'])) {

    $itemsText = "";
    $total = 0;

    foreach ($_SESSION['cart'] as $name => $data) {

        // Safety check (VERY IMPORTANT)
        if (is_array($data) && isset($data['price'])) {

            $itemsText .= $name . " - " . $data['price'] . " LKR\n";
            $total += $data['price'];

        } else {
            // fallback if old data exists
            $itemsText .= $name . "\n";
        }
    }

    $itemsText .= "\nTotal: " . $total . " LKR";
?>
<textarea name="selected_items" rows="6" class="booking-textarea" readonly>
<?php echo trim($itemsText); ?>
</textarea>

<?php
} else {
    echo "<textarea rows='6' class='booking-textarea' readonly>No items selected</textarea>";
}
?>

           </div>
           <label class="booking-label">Selected Items</label>
<div class="selected-container">
<?php
$total = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $name => $data) {
        echo "<div class='selected-card'>";

echo "<h3>$name</h3>";

if (!empty($data['image'])) {
    echo "<img src='{$data['image']}'>";
}

echo "<p>Price: {$data['price']} LKR</p>";

echo "</div>";

        

        $total += $data['price'];
    }

    echo "</div>"; // close container
    echo "<h2>Total: $total LKR</h2>";
} else {
    echo "No items selected</div>";
}
?>
          <center><button type="submit" class="btn" >Confirm Booking</button></center>
        </form>
    </div>
    <footer>
        <center><p>© 2026 TVK Event Management</p></center>
    </footer>
</body>
</html>