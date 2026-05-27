
<?php
session_start();

/* Create cart if not exists */
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* Check if services already selected */
foreach ($_SESSION['cart'] as $cartItem) {

    if (isset($cartItem['type']) && $cartItem['type'] == 'service') {

        echo "<script>
                alert('You already selected services. Cannot choose package.');
                window.location='services.php';
              </script>";

        exit();
    }
}

$items = [

    "Basic Package" => [
        "price" => 100000,
        "type" => "package",
        "image" => "",
        "name" => "Basic Package"
    ],

    "Standard Package" => [
        "price" => 150000,
        "type" => "package",
        "image" => "",
        "name" => "Standard Package"
    ],

    "Premium Package" => [
        "price" => 250000,
        "type" => "package",
        "image" => "",
        "name" => "Premium Package"
    ]
];

/* When customer selects package */
if (isset($_GET['toggle'])) {

    $item = $_GET['toggle'];

    /* Safety check */
    if (!isset($items[$item])) {
        exit();
    }

    /* Remove everything from cart */
    $_SESSION['cart'] = [];

    /* Add selected package */
    $_SESSION['cart'][$item] = $items[$item];

    /* Redirect automatically */
    header("Location: booking.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Event Packages</title>
    <link rel="stylesheet" href="stylesheet5.1.css">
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
        <section class="packages-page">
            
        <h1>Our Event Packages</h1>
        <div class="packages-container">
            <div class="package-card">
              <h3>Basic</h3>
              <p class="price">Rs. 100,000</p>
              <ul>
                 <li>Decoration</li>
                 <li>Sound</li>
             </ul>
  <a href="packages.php?toggle=Basic Package" class="btn">
    Choose Plan
</a>
             </div>

            <div class="package-card featured">
             <h3>Standard</h3>
             <p class="price">Rs. 150,000</p>
             <ul>
                 <li>Decoration</li>
                  <li>Catering</li>
                  <li>Photography</li>
             </ul>
<a href="packages.php?toggle=Standard Package" class="btn">
    Choose Plan
</a>
            </div>

            <div class="package-card">
             <h3>Premium</h3>
             <p class="price">Rs.250,000</p>
             <ul>
                 <li>All Services</li>
                 <li>Luxury Setup</li>
             </ul>
<a href="packages.php?toggle=Premium Package" class="btn">
    Choose Plan
</a>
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
    <footer>
      <center><p>© 2026 TVK. All Rights Reserved.</p></center>
    </footer>

</body>
</html>