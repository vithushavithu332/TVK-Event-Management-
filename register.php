<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "skvsn_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

// Encrypt password (VERY IMPORTANT)
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if user already exists
$check = "SELECT * FROM user WHERE username='$username' OR email='$email'";
$result = $conn->query($check);

if ($result->num_rows > 0) {
    echo "User already exists!";
} else {

    // Insert data
    $sql = "INSERT INTO user (username, email, password) 
            VALUES ('$username', '$email', '$hashed_password')";

    if ($conn->query($sql) === TRUE) {
        session_start();
       $_SESSION['username'] = $username;

// Redirect to home page
        header("Location: index.php");
       exit();
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>