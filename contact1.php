<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact Us</title>
    <link rel="stylesheet" href="stylesheet4.1.css">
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

    <div class="contact-container">

        <div class="contact-info">
            <h3>Get in Touch</h3>
            <p>📞 Phone: +94 76 032 2308</p>
            <p>📧 Email: vithushavithu332@gmail.com</p>
            <p>📍 Address: Chankanai East,Pandatharippu,Jaffna</p>
        </div>

        <div class="contact-form">
            <h3>Send Us a Message</h3>

            <form action="contact.php" method="POST">
               <input type="text" name="name" placeholder="Your Name" required>
               <input type="email" name="email" placeholder="Your Email" required>
               <input type="text" name="subject" placeholder="Subject">
               <textarea name="message" placeholder="Your Message" required></textarea>
               <button type="submit">Send Message</button>
           </form>
        </div>

    </div>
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
    <br />
    <br />
    <footer>
        <p><center>© 2026 TVK. All Rights Reserved. </center></p>
    </footer>

</body>
</html>