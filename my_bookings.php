<?php
session_start();

$conn = new mysqli("localhost", "root", "", "skvsn_db");

// Check login
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Bookings</title>
    <style>
      body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #1e3a5f, #2a9cdd);
    margin: 0;
    padding: 20px;
}

/* Title */
h2 {
    text-align: center;
    color: #ffffff;
    margin-bottom: 25px;
}

/* Table */
table {
    width: 95%;
    margin: auto;
    border-collapse: collapse;
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

/* Header */
th {
    background: #0ea5e9;
    color: white;
    padding: 15px;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Cells */
td {
    padding: 15px;
    text-align: center;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}

/* Row style */
tr:nth-child(even) {
    background: #f8fafc;
}

tr:hover {
    background: #e0f2fe;
    transition: 0.3s;
}

/* Action buttons container */
td:last-child {
    display: flex;
    flex-direction: column;
    gap: 10px;
    align-items: center;
}

/* Base button */
.btn {
    background: linear-gradient(135deg, #9fc522, #9aa316);
    padding: 9px 18px;
    border-radius: 10px;
    text-decoration: none;
    color: white;
    font-size: 13px;
    font-weight: 600;
    width: 90px;
    text-align: center;
    display: inline-block;
    transition: all 0.25s ease;
    border: none;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* EDIT BUTTON */
.btn-edit {
    background: linear-gradient(135deg, #22c55e, #16a34a);
    padding: 9px 18px;
    border-radius: 10px;
    text-decoration: none;
    color: white;
    font-size: 13px;
    font-weight: 600;
    width: 90px;
    text-align: center;
    display: inline-block;
    transition: all 0.25s ease;
    border: none;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
/* CANCEL BUTTON */
.btn-cancel {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    padding: 9px 18px;
    border-radius: 10px;
    text-decoration: none;
    color: white;
    font-size: 13px;
    font-weight: 600;
    width: 90px;
    text-align: center;
    display: inline-block;
    transition: all 0.25s ease;
    border: none;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
    </style>
</head>
<body>

<h2>My Bookings</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Event Type</th>
    <th>Date</th>
    <th>Guests</th>
    <th>Services</th>
    <th>Booked On</th>
    <th>Action</th>
    
</tr>

<?php
$sql = "SELECT * FROM bookings WHERE username='$username'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['event_type']; ?></td>
    <td><?php echo $row['event_date']; ?></td>
    <td><?php echo $row['guests']; ?></td>
    <td><?php echo $row['services']; ?></td>
    <td><?php echo $row['created_at']; ?></td>
    <td>
    <a href="editbooking.php?id=<?php echo $row['id']; ?>"class="btn-edit">Edit</a>
    <a href="delete_booking.php?id=<?php echo $row['id']; ?>"
       onclick="return confirm('Cancel this booking?');"class="btn-cancel">
       Cancel
    </a>
</td>
</tr>
<?php
    }
} else {
    echo "<tr><td colspan='6'>No bookings found</td></tr>";
}
?>

</table>

<br>
<a href="index.php"class="btn">Back to Home</a>

</body>
</html>