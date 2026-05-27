<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>About Us - VTK</title>
    <link rel="stylesheet" href="stylesheet7.1.css">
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

    <section class="about-page">
        <h1>About VTK EVENT MANAGEMENT</h1>

        <p class="intro">
            VTK is a professional event organization company providing
            complete event solutions including decoration, catering, sound,
            photography, and full event management.
        </p>

        <div class="about-content">

            <div class="about-box">
                <h3>🎯 Our Mission</h3>
                <p>
                    To deliver memorable and stress-free events by providing
                    high-quality services and creative solutions.
                </p>
            </div>

            <div class="about-box">
                <h3>🌟 Our Vision</h3>
                <p>
                    To become the most trusted event organization company by
                    offering all event facilities in one place.
                </p>
            </div>

            <div class="about-box">
                <h3>💼 Why Choose Us</h3>
                <ul>
                    <li>All services under one roof</li>
                    <li>Affordable packages</li>
                    <li>Experienced professional team</li>
                    <li>Customer satisfaction guaranteed</li>
                </ul>
            </div>

        </div>
    </section>
    <br />
    <br />
    <br />
    <br />
    <br />
    <br />
    <br />
    <br />
    <br />
    <br />
    <footer>
        <center><p>© 2026 TVK. All Rights Reserved.</p></center>
    </footer>

</body>
</html>