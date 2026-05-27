<?php session_start(); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Select Services</title>
    <link rel="stylesheet" href="stylesheet2.1.css">
</head>
<body>

    <header class="header">
        <div class="logo">
             <svg width="45" height="45" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
            <rect width="100" height="100" rx="20" fill="#3b82f6" />
            <text x="50%" y="68%" text-anchor="middle" fill="white" font-family="Verdana" font-weight="bold" font-size="35">TVK</text>
        </svg>
        <h2 style="margin:0; font-family: 'Segoe UI', sans-serif;">EVENT MANAGMENT</h2>
        </div>
        <nav>
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="services.php">Services</a>
            <a href="packages.php">Packages</a>
            <a href="gallery.php">Gallery</a>
             <?php if (isset($_SESSION['username'])): ?>
            <a href="booking.php">Booking</a>
             <?php endif; ?>
            <a href="contact1.php">Contact</a>
          
            
        </nav>
    </header>

    <section class="servicse-page">
        <h1>Select Your Event Services</h1>

        <form>

            <div class="servicse-container">
                <div class="servicse-card">
                    <h3>decoration</h3>
                    
                    <p>Includes:</p>
                    <ul>
                        <li>stage decoration</li>
                        <li>hall decoration</li>
                        <li>gate decoration</li>
                    </ul>
                    <a href="decoration.php" class="btn">select your choise</a>
                </div>
                <div class="servicse-card">
                    <h3>catering</h3>
                    
                    <p>Includes:</p>
                    <ul>
                        <li>drinks</li>
                        <li>sweet</li>
                        <li>food</li>
                    </ul>
                    <a href="catering.php" class="btn">Select your choise</a>
                </div>
                <div class="servicse-card">
                    <h3>cake</h3>
                    
                    <p>Includes:</p>
                    <ul>
                        <li>grand cake</li>
                        <li>chocolate</li>
                        <li>cup cake</li>
                    </ul>
                    <a href="cake.php" class="btn">Select your choise</a>
                </div>
                <div class="servicse-card">
                    <h3>DJ & sound</h3>
                    
                    <p>Includes:</p>
                    <ul>
                        <li>songs program</li>
                        <li>dance program</li>
                        <li>dj songs</li>
                    </ul>
                    <a href="sound.php" class="btn">Select your choise</a>
                </div>
                <div class="servicse-card">
                    <h3>Photography</h3>
                    
                    <p>Includes:</p>
                    <ul>
                        <li>photos and vedio</li>
                        <li>album</li>
                        <li>specal vedio </li>
                    </ul>
                    <a href="photography.php" class="btn">Select your choise</a>
                </div>
                <div class="servicse-card">
                    <h3>Invitation</h3>
                    
                    <p>Includes:</p>
                    <ul>
                        <li>invitation</li>
                        <li>gifts & scerprice</li>
                        
                    </ul>
                    <a href="invitation.php" class="btn">Select your choise</a>
                </div>
                <div class="servicse-card">
                    <h3>Makeup</h3>
                    
                    <p>Includes:</p>
                    <ul>
                        <li>makeup</li>
                        <li>mekenthi</li>
                        <li>jewellery&sari pletting</li>
                    </ul>
                    <a href="makeup.php" class="btn">Select your choise</a>
                </div>
                <div class="servicse-card">
                    <h3>Tent,Table & Chairs</h3>
                    
                    <p>Includes:</p>
                    <ul>
                        <li>table&chairs</li>
                        <li>wedding chair</li>
                        <li>stage&tent</li>
                    </ul>
                    <a href="tent.php" class="btn">Select your choise</a>
                </div>
            </div>
            <br>
            <br>
            <br>
            <br>
            

            <?php
if (isset($_SESSION['editing_booking'])) {
    $buy_link = "editbooking.php?id=" .
                $_SESSION['edit_booking_id'];
} else {
    $buy_link = "booking.php";
}
?>

<a href="<?php echo $buy_link; ?>"
   class="btn"
   style="background-color:#e9ab0e;
          color:white;
          padding:10px 20px;
          text-decoration:none;
          border-radius:5px;
          display:inline-block;">

   Buy

</a>
             
        </form>
    </section>
    <br />
    <br />
    <br />
    <br />
    <footer>
        <p>© 2026 TVK</p>
    </footer>

</body>
</html>