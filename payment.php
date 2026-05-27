
<?php

$conn = new mysqli("localhost","root","","skvsn_db");

$id = $_GET['id'];

$sql = "SELECT * FROM bookings WHERE id='$id'";

$result = $conn->query($sql);

$row = $result->fetch_assoc();

$merchant_id = "122XXXX"; // your merchant id

$merchant_secret = "YOUR_SECRET";

$order_id = $row['id'];

$amount = $row['total_amount'];

$currency = "LKR";

$hash = strtoupper(
    md5(
        $merchant_id .
        $order_id .
        number_format($amount, 2, '.', '') .
        $currency .
        strtoupper(md5($merchant_secret))
    )
);

?>

<!DOCTYPE html>
<html>
<head>
<title>PayHere Payment</title>
</head>

<body>

<h1>Online Payment</h1>

<h3>Total Amount:
Rs. <?php echo $amount; ?>
</h3>

<form method="post"
action="https://sandbox.payhere.lk/pay/checkout">

<input type="hidden"
name="merchant_id"
value="<?php echo $merchant_id; ?>">

<input type="hidden"
name="return_url"
value="http://localhost/semester%202/payment_success.php">

<input type="hidden"
name="cancel_url"
value="http://localhost/semester%202/payment_cancel.php">

<input type="hidden"
name="notify_url"
value="http://localhost/semester%202/payment_notify.php">

<input type="hidden"
name="order_id"
value="<?php echo $order_id; ?>">

<input type="hidden"
name="items"
value="TVK Event Booking">

<input type="hidden"
name="currency"
value="LKR">

<input type="hidden"
name="amount"
value="<?php echo $amount; ?>">

<input type="hidden"
name="first_name"
value="<?php echo $row['username']; ?>">

<input type="hidden"
name="email"
value="<?php echo $row['email']; ?>">

<input type="hidden"
name="phone"
value="<?php echo $row['phoneno']; ?>">

<input type="hidden"
name="address"
value="Sri Lanka">

<input type="hidden"
name="city"
value="Colombo">

<input type="hidden"
name="country"
value="Sri Lanka">

<input type="hidden"
name="hash"
value="<?php echo $hash; ?>">

<button type="submit">
Pay Now
</button>

</form>

</body>
</html>