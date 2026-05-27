<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Account created - VTK</title>
    <link rel="stylesheet" href="stylesheet12.1.css">
</head>
<body>

    <header class="header">
        <h2>VTK</h2>
    </header>

    <div class="account-container">

        <div class="account-box">
            <h1>Welcome <?php echo $_SESSION['username']; ?>!</h1>
            <h2>✅ Account created Successful!</h2>
            <p class="success-text">
                Thank you for choosing SKVSN.
            </p>

            <p>
                Your detail has been successfully submitted.
            </p>

            <p>
                📧 Welcome to our VTK Event organization.<br>
                
            </p>

            <div class="account-actions">
                <a href="index.html" class="btn">Go to Home</a>
                <a href="logout.php"class="btn">Logout</a>   
            </div>
        </div>

    </div>

    <footer>
        <p>© 2026 VTK. All Rights Reserved.</p>
    </footer>

</body>
</html>
