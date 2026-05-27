<?php

$conn = new mysqli("localhost","root","","skvsn_db");

$result = $conn->query("SELECT * FROM bookings ORDER BY id DESC");

?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Bookings</title>

<style>

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    border:1px solid black;
    padding:10px;
    text-align:center;
}

.approve{
    background:green;
    color:white;
    padding:8px 15px;
    text-decoration:none;
}

.reject{
    background:red;
    color:white;
    padding:8px 15px;
    text-decoration:none;
}

</style>

</head>
<body>

<h1>Booking Management</h1>

<table>

<tr>
    <th>ID</th>
    <th>User</th>
    <th>Email</th>
    <th>Event</th>
    <th>Date</th>
    <th>Services</th>
    <th>Total</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['username']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['event_type']; ?></td>

<td><?php echo $row['event_date']; ?></td>

<td><?php echo $row['services']; ?></td>

<td><?php echo $row['total_amount']; ?> LKR</td>

<td><?php echo $row['status']; ?></td>

<td>

<a class="approve"
href="approve_booking.php?id=<?php echo $row['id']; ?>">
Approve
</a>

<a class="reject"
href="reject_booking.php?id=<?php echo $row['id']; ?>">
Reject
</a>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>