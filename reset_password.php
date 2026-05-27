<?php
date_default_timezone_set("Asia/Colombo");

$conn = new mysqli("localhost", "root", "", "skvsn_db");

$message = "";

/* CHECK TOKEN */
if(isset($_GET['token'])){

    $token = $_GET['token'];

    // Current time
    $current_time = date("Y-m-d H:i:s");

    echo "TOKEN = " . $token . "<br>";
    echo "CURRENT TIME = " . $current_time . "<br>";

    // Check token manually
    $sql = "SELECT * FROM user
            WHERE reset_token='$token'
            AND token_expire > '$current_time'";

    $result = $conn->query($sql);

    if($result->num_rows > 0){

        // TOKEN VALID

        if(isset($_POST['reset'])){

            $newpassword = $_POST['password'];

            // Encrypt password
            $hashed = password_hash($newpassword, PASSWORD_DEFAULT);

            // Update password
            $update = "UPDATE user
                       SET password='$hashed',
                           reset_token=NULL,
                           token_expire=NULL
                       WHERE reset_token='$token'";

            if($conn->query($update)){

                $message = "Password Reset Successful";

            } else {

                $message = "Error Updating Password";
            }
        }

    } else {

        die("Invalid or expired token");
    }

} else {

    die("No token found");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link rel="stylesheet" href="stylesheet10.1.css"/>
</head>
<body>

<div class="login-box">

<h2>Reset Password</h2>

<form method="POST">

    <input type="password"
           name="password"
           placeholder="New Password"
           required>

    <button type="submit" name="reset">
        Reset Password
    </button>

</form>

<p><?php echo $message; ?></p>

</div>

</body>
</html>

