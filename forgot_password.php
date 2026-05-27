<?php
$conn = new mysqli("localhost", "root", "", "skvsn_db");

include 'mail_config.php';

$message = "";

if(isset($_POST['submit'])){

    $email = $_POST['email'];

    // check email exists
    $sql = "SELECT * FROM user WHERE email='$email'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){

        // create token
        $token = md5(rand());

        // expire time (1 hour)
        $expire = date("Y-m-d H:i:s", strtotime("+5 hour"));

        // save token

$update = "UPDATE user
SET reset_token='$token',
token_expire='$expire'
WHERE email='$email'";

if($conn->query($update)){

    echo "Token Saved Successfully";

}else{

    echo $conn->error;
}
        // reset link
       $link = "http://localhost/semester%202/reset_password.php?token=$token";

        // email body
        $body = "
        <h2>Password Reset</h2>
        <p>Click below link to reset password:</p>
        <a href='$link'>$link</a>
        ";

        // send email
        if(sendMail($email, "Reset Password", $body)){

            $message = "Reset link sent to your email";

        } else {

            $message = "Email sending failed";
        }

    } else {

        $message = "Email not found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    
<link rel="stylesheet"href="stylesheet10.1.css"/>
</head>
<body>
<div class="login-box">
<h2>Forgot Password</h2>

<form method="POST">

    <input type="email" name="email" placeholder="Enter Email" required>

    <button type="submit" name="submit">
        Send Reset Link
    </button>

</form>

<p><?php echo $message; ?></p>

</body>
</html>