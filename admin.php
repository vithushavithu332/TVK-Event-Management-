<?php
session_start();

// Simple admin check (you can improve later)
if (!isset($_SESSION['username']) || $_SESSION['username'] != 'admin') {
    header("Location: login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "skvsn_db");
?>
<!DOCTYPE html>
<html>
<head>
    <title>USERS DETAIL</title>

    <style>
      body {
    font-family: Arial, sans-serif;
    background: #f4f7fc;
    margin: 0;
    padding: 20px;
}

/* Headings */
h2 {
    text-align: center;
    color: #333;
    margin-top: 30px;
}

/* Table Styling */
table {
    width: 90%;
    margin: 20px auto;
    border-collapse: collapse;
    background: #ffffff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    border-radius: 10px;
    overflow: hidden;
}

/* Table Header */
table th {
    background: #4CAF50;
    color: white;
    padding: 12px;
    text-transform: uppercase;
    font-size: 14px;
}

/* Table Cells */
table td {
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

/* Zebra Striping */
table tr:nth-child(even) {
    background: #f9f9f9;
}

/* Hover Effect */
table tr:hover {
    background: #f1f1f1;
    transition: 0.3s;
}

/* Container look */
.container {
    width: 100%;
    max-width: 1200px;
    margin: auto;
}

/* Optional Button Style */
.btn {
    padding: 8px 15px;
    background: #4CAF50;
    color: white;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    cursor: pointer;
}

.btn:hover {
    background: #45a049;
}
    </style>
</head>
<body> 
    <div class="container">   
<h2>All Users</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Username</th>
    <th>Email</th>
</tr>

<?php
$users = $conn->query("SELECT * FROM user");

while ($row = $users->fetch_assoc()) {
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['username']; ?></td>
    <td><?php echo $row['email']; ?></td>
</tr>
<?php } ?>

</table>


</div>
</body>
</html>