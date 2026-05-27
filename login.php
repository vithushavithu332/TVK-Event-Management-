<?php
session_start();

$conn = new mysqli("localhost", "root", "", "skvsn_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM user WHERE username='$username'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    if (password_verify($password, $row['password'])) {
        $_SESSION['username'] = $username;
        header("Location: index.php");
    } else {
        echo "Wrong password!";
    }
} else {
    echo "User not found!";
}

$conn->close();
?>