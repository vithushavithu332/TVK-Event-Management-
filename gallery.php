<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Gallery -SKVSN</title>
    <link rel="stylesheet" href="stylesheet6.2.css">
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

    <section class="gallery-page">
        <h1>Our Event Gallery</h1>
        <p>Take a look at some of our past events and decorations.</p>

        <div class="gallery-container">

            <div class="gallery-item">
                <img src="https://images.openai.com/static-rsc-4/D3t2IR-fMMSWsUEgJPFPH-qZ0zYDC_mS8cVJr3RfvUaUGu85f-sQE-8Na_Lj0pp2qsSN_PWmcmEVjl23HEughPc72IxcYffQtwGFrQzkzRyQu3aj_-7oc3eVOtTOAVYxJZwlnQfLtKfgQIYZoj1XRzPARE9k0bA22MsniWrECQSL-v8OT10ka47NTeJE6tCr?purpose=fullsize">
            </div>

            <div class="gallery-item">
                <img src="https://images.openai.com/static-rsc-4/lDab3sSU4YyjNf-KafxZWVVjwtb6VURhOZ0C50uJX9rm4DzUOpAJfsq4gBja4EOWX0hocejWu2Mm_RzKpCuDEzNBj_G7Dx4fwQIwmZlXTdYtuQ8QYo2EFb5OxVLNV10hlQPmLJCh-ad7z3vbZUv3MDNxHewNklPFe34HOSppvJ5CpcYXB1eB3wGqi8UFwKqA?purpose=fullsize">
            </div>

            <div class="gallery-item">
                <img src="https://images.openai.com/static-rsc-4/DLRz4m0zmoR1zschUni6IDRn6duPWLKlQoncoRN7SmbULeeaA8i1t89Ou-xUWd2VnBLHb57zn6L_JdM9dTRd8v7KREIlUtdtmldj5KOBat36LkNRT3aQQaB1xy1ULTNRjvwZg6GYVwRCl880-gxCo-FEo-vbPvLWev-F-gbuMkAcLdJIOLCxTp0bgCjBFRHz?purpose=fullsize">
            </div>

            <div class="gallery-item">
                <img src="https://images.openai.com/static-rsc-4/hQU0pvyuyz89LffO0EV7IgTC577H7ZjzSrzt9ihQ1ESNNSXWtuk3bARSA6qas9iY7WRDcwBneknrbUA-aTvByREmfX_RPQzONCbj2gP_NqJiJZrDKAvR6B8H7sU3Lue9zuVT0YmoFYBHVsBi9h9Mu_pByy2Lyvv4txmoL-K8pgJm4SyINO1aO9fTlERZ8YiT?purpose=fullsize">
            </div>

            <div class="gallery-item">
                <img src="https://images.openai.com/static-rsc-4/FXnHWKk8ecrJAHU2yvICl3mcrW5VkCM4Ix-s-ViHDJEfKeAaPZ_8OcNUD_ZC7sUgtGxEz1AofrUqjtmpeLsEaPEtALH5hibl7DL2PnPOT1N4F4UJtUjulN5XvJ4hI5tArUJ3i6Mt9SzKNmi-5o3MaLK34hQqxaB34rIkjJs_EUVWGuqaDNWFqdNEFX7iGhDL?purpose=fullsize">
            </div>
            <div class="gallery-item">
                <img src="https://images.openai.com/static-rsc-4/543rs9vo3TBDvA7gpBavBGbaTHbhP-gASb4nj7M-a1ryK-V5oMHdXuuwtxr2yASVogn0G9MjKN5ysc550vVkk8lsdmwq9lcf5iwdztS9np74hVNLnbMsF7LLQ5yZT244-n1I61tS0dpQVlOCTt1ecRkEL0jTuZos2h1l0nLdDh98dtDTco7bbZxly8hxmc4I?purpose=fullsize">
            </div>
             <div class="gallery-item">
                <img src="https://images.openai.com/static-rsc-4/KikDTdkSRKrdgrElPiF_QsuVsHIBmUyOPCXkargL8b6tTjv7nLxdvpPuaF1Uz_2Gfivp31W60LMqcjanTKBv2HS04Z6HHZrFWXDAXdVtgj8M65qrYLnH1kRwXnox39FurCAnLF2p9--lLmMMARVPjR9r7wM0Ta09P5nOkmDAEYgjSZwGl_bypfBAZfdx33VV?purpose=fullsize">
            </div>
             <div class="gallery-item">
                <img src="https://images.openai.com/static-rsc-4/iO-KIzqTdDeMHOJ3s3F06UxvhYZy0wyth5EhT6wPdrN7U6RVJ08gHOk_SXhGOXB-VEyQ4wXnAQv6pE9ygAvmT0gGDDpR8kh5-7QLk0KdP8dY01-lsT_dOJpeEg-Nl4o-yp2IIAOHVCGq-JXfweLSUk-OwrXny-ozsihXUnd8xq6PpFDBBEz5riqeMUIHRxE4?purpose=fullsize">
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
    <br />
    <br />
    <footer>
        <center> <p>© 2026 TVK. All Rights Reserved.</p></center>
    </footer>

</body>
</html>