<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Event Organization | VTK</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet"href="stylesheet1.5.css">
    <script>
function toggleMenu() {
    document.getElementById("dropdownMenu").classList.toggle("show");
}

// close when clicking outside
window.onclick = function(e) {
    if (!e.target.closest('.user-menu')) {
        document.getElementById("dropdownMenu").classList.remove("show");
    }
}
</script>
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
        <a href="contact1.php">Contact</a>
        
        
<?php if (isset($_SESSION['username'])): ?>

    <a href="booking.php">Booking</a>

    <div class="user-menu" onclick="toggleMenu()">
        <i class="fa-solid fa-user"></i>

        <span class="username">
            <?php echo $_SESSION['username']; ?>
        </span>

        <div class="dropdown" id="dropdownMenu">
            <a href="profile.php">
                <i class="fa-solid fa-user"></i> My Profile
            </a>
            <a href="my_bookings.php">
                 <i class="fa-solid fa-calendar-check"></i>My Bookings
            </a>

            <?php if ($_SESSION['username'] == 'admin'): ?>
                <a href="admindashboard.php">
                    <i class="fa-solid fa-user-shield"></i>Admin Dashboard
                </a>
            <?php endif; ?>

            <a href="logout.php">
                <i class="fa-solid fa-right-from-bracket"></i>Logout
            </a>
        </div>
    </div>

<?php else: ?>
    <a href="login.html" class="btn">Login</a>
<?php endif; ?>
        
    </nav>
</header>

<section class="hero" style="text-align: center; padding: 80px 20px;">
    <h1>All Event Services in One Place</h1>
    <p>We plan weddings, birthdays, and corporate events professionally</p>
    <br>
    <a href="services.php" class="btn">Select your services</a>
</section>

<section class="services">
    <h2>Our Services</h2>
    <div class="service-box">
        
        <div class="service-item">
            <img src="https://img.icons8.com/color/96/party-baloons.png" alt="Decoration">
            <span>Decoration</span>
        </div>
        
        <div class="service-item">
            <img src="https://img.icons8.com/color/96/restaurant.png" alt="Catering">
            <span>Catering</span>
        </div>

        <div class="service-item">
            <img src="https://img.icons8.com/color/96/birthday-cake.png" alt="Cake">
            <span>Cake</span>
        </div>

        <div class="service-item">
            <img src="https://img.icons8.com/color/96/musical-notes.png" alt="DJ">
            <span>DJ & Sound</span>
        </div>

        <div class="service-item">
            <img src="https://img.icons8.com/color/96/slr-camera.png" alt="Photography">
            <span>Photography</span>
        </div>

        <div class="service-item">
            <svg width="60" height="60" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-bottom: 15px;">
            <path d="M4 10C4 8.89543 4.89543 8 6 8H42C43.1046 8 44 8.89543 44 10V38C44 39.1046 43.1046 40 42 40H6C4.89543 40 4 39.1046 4 38V10Z" fill="#4A90E2"/>
            <path d="M44 10L24 28L4 10" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M42 8H6C4.89543 8 4 8.89543 4 10V12L24 30L44 12V10C44 8.89543 43.1046 8 42 8Z" fill="#357ABD"/>
            </svg>
            <span>Invitation</span>
        </div>

        <div class="service-item">
            <img src="https://img.icons8.com/fluency/96/lipstick.png" alt="Makeup">
            <span>Makeup</span>
        </div>

        <div class="service-item">
            <img src="https://img.icons8.com/color/96/tent.png" alt="Tent">
            <span>Tent</span>
        </div>

    </div>
</section>

<section class="why-us">
    <h2>Why Choose Us</h2>
    <p>All facilities in one place</p>
    <p>Affordable packages</p>
    <p>Professional team</p>
    <p>On-time service</p>
    <p>low cost</p>
</section>
<section class="packages">
    <h2>Event Packages</h2>
    <div class="package-box">
        <div class="package">Basic Package</div>
        <div class="package">Standard Package</div>
        <div class="package">Premium Package</div>
    </div>
</section>
<section class="how-it-works">
    <h2>How It Works</h2>
        <p>Select Services</p>
        <p>Book Online</p>
        <p>Get Confirmation Email</p>
        <p>Enjoy Your Event</p>
</section>
<section class="cta">
    <h2>Plan Your Event With Us Today</h2>
    <?php if (isset($_SESSION['username'])): ?>
    <a href="booking.php" class="btn">Start Booking</a>
     <?php endif; ?>
</section>
<footer>
    <p>+94 76 032 2308 | vithushavithu332@gmail.com</p>
    <p>2026 TVK. All Rights Reserved.</p>
</footer>

</body>
</html>

</body>
</html>