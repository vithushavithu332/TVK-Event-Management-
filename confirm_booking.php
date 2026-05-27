
<?php
session_start();

$conn = new mysqli("localhost", "root", "", "skvsn_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check login
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}

$username = $_SESSION['username'];
$event_type = $_POST['event_type'];
$event_date = $_POST['event_date'];
$guests = $_POST['guests'];
$phoneno = $_POST['phoneno'];

/* Get email from users table */
$getUser = "SELECT email FROM user WHERE username='$username'";

$result = $conn->query($getUser);

$userData = $result->fetch_assoc();

$email = $userData['email'];

/* ✅ FIX: convert cart into text */
$services = "";
$service_image = "";
$total = 0;

if (!empty($_SESSION['cart'])) {
    $names = [];

    foreach ($_SESSION['cart'] as $name => $item) {

    // use array key as service name
    $names[] = $name;
     if (isset($item['price'])) {
            $total += $item['price'];
     }
}

    $services = implode(", ", $names);
}

/* ✅ FIX: use correct variable ($services instead of $selected_items) */
$sql = "INSERT INTO bookings (username, email, event_type, event_date, guests, services, phoneno, total_amount)
VALUES ('$username', '$email', '$event_type', '$event_date', '$guests', '$services', '$phoneno','$total')";

if ($conn->query($sql) === TRUE) {
    // optional: clear cart after booking
    unset($_SESSION['cart']);

    header("Location: confirmation.html");
    exit();
} 
else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>