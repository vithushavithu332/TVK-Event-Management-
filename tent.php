<?php
session_start();

// create cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
$items = [
    "Tent1" => [
        "image" =>"https://images.openai.com/static-rsc-4/adQu7o6JG7B3uiiCp5QfWMsmFr_O5ct9JSyutWZ0fH0aNoSATnGvPz3V9rIYjkVoBx2vY3JZNeOWF1ZZwz4CJS3_pBkYWYyzwH1vtU8q6pPIOk6HvMex_aLHbPt4838G65dIgZlC2LHC7hC7JJlpK385vh8HkvyHV02pyeIm5eFCoGIsY2VB7Bb41VGtQ3sm?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Tent2" => [
        "image" =>"https://images.openai.com/static-rsc-4/Eq_1v_jifVXdpzJyChgxl019RGMsSnbP90hDIedeNL8fSC4pb3LvIYjb4pg2HNafFpjCs5kH47jOlQ_BwxuqO1QgJ4hfwvNLx8whB5MnqsPJ8b3EjV_m0oz-S31a8S5MEMKhlq8XWlir3JfNAf3X0Vaw2XD09cpZ9my1V3cBWnuJWfSia5DK5dS9ziRgWlXx?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Tent3" => [
        "image" =>"https://images.openai.com/static-rsc-4/HHo_FLTOJsfZI2qLY0JJ8sn02P8IqL_VUFduT-7A_N1xx-puShQSvOppIhn1bx27oF9IOLH-nG8adQfMPyCATnBi6WrTqcNDN4MDD_kvIP_-nBxjYbCDXVQsmutBI8rcOCkbDb0jBSj2Jxbz_dkfwz9SZOebLrdzeCaHcSsb4biFEt5KnXVhOHL_3y2X9dsL?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Tent4" => [
        "image" =>"https://images.openai.com/static-rsc-4/-S-mazUR90qGYL1j1QOqlPnCXJxQ08owY3S3srQi379WxYFVdjSmVyJEWyWxP2MT7s1MCalLDiaw7vvCH5WE_Xut19lLQlnSKjm3NnoE19EF2gHm8IQOjsXH3Mv9ySWXeaVU_OFzyv1cfnHCMolnxJmD0EAS5VawzB0H4TC70NKfGSuOJem10081LMg5AsKI?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Tent5" => [
        "image" =>"https://images.openai.com/static-rsc-4/W3R_DAuQIQ_pRX1Rt6isDxi3KYitNswFWCIJQfemTMO_SmQg4-gV5mu-Zuj6qTbdaxLJeuUSFsaqRNCH2xkzvhTksa4CZ98m1OefHayfR_7bvVQsnwekyCd-U0B-gQSSicMphUrvHB9H8RFXjC7GaA_KUMwvz-ai2uOEjbdywxKWqw6RhTHzOmgjwfz-TJn7?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Tent6" => [
        "image" =>"https://images.openai.com/static-rsc-4/B2bZBLPhr7f5SU_Wzws3hm3Ugq1M1aKnn1ZlaY1vJNuZK3tmMTSBgWHW8yVeZWx1MC8_9L-8dwW8lgpqIBpayXTmVC0SK_S7JSTBPi-uEta9Kv9AdA6XZUqEijmddTOB5r1QMBHdgcrAcCV7pKZAda6v0IMvQdU4V-5IXukzgThvjokOqCWJwzLIi_84DQpW?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Tent7" => [
        "image" =>"https://images.openai.com/static-rsc-4/Q6ow7bQBHg4rEegYDzAwnpiy9HrgBioVNK0SPPa0xFKKYKn3QYrMVgolQPSyVFAjP6AxOR5dgPCbV-qRqTuMX4qoTWEpciVFIz59Fdv0oe0aR9VYzqp0idr7kg34rEITq1-57GIkMx-UF2KubZY6Ugt4MCEWhS2uD3sITIzcEmF67IEcvmXN64nldJfT-m9b?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Tent8" => [
        "image" =>"https://images.openai.com/static-rsc-4/ImJ7HMd4eur8hAaKQ9nn0HXZ-AVbZRH8wAQeQwdgf914m_jDUh3ZbFPaJ8boSGfdKfX8rVLHnBgPc7BCYTtD3rx6eu_3uEPU5Q2QYUOzvX30yl24NPWNDqacxt7HyCrawMwo1Cmrg-w7RGe38q4Kk_5AIw8RElYnbkAI0LEj2y1e3OkQWf3vuQNlKWm798nl?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ]

];
if (isset($_GET['toggle'])) {

    $item = $_GET['toggle'];

    // Safety check
    if (!isset($items[$item])) {
        exit();
    }

    // Check if package already selected
    foreach ($_SESSION['cart'] as $cartItem) {

        if (isset($cartItem['type']) && $cartItem['type'] == 'package') {

            echo "<script>
                    alert('You already selected a package. Cannot add cake services.');
                    window.location='booking.php';
                  </script>";
            exit();
        }
    }

    // Toggle service
    if (isset($_SESSION['cart'][$item])) {

        unset($_SESSION['cart'][$item]);

    } else {

        $_SESSION['cart'][$item] = $items[$item];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>tent items </title>
    <link rel="stylesheet" href="stylesheet20.1.css">
</head>
<body>
    <header style="display:flex;justify-content: space-between;align-items: center;padding: 15px 60px;position: sticky;top: 0;z-index: 1000;background: rgba(255,255,255,0.05);backdrop-filter: blur(10px);text-align: center;">
        <a href="services.php"  style="background-color:#5322c5; color:white; padding:10px 20px; text-decoration:none; border-radius:5px; margin:5px; display:inline-block;">
       Add to Cart
    </a>
                <?php
if (isset($_SESSION['editing_booking'])) {
    $buy_link = "editbooking.php?id=" .
                $_SESSION['edit_booking_id'];
} else {
    $buy_link = "booking.php";
}
?>
<a href="<?php echo $buy_link; ?>"
        style="background-color:#5b22c5; color:white; padding:10px 20px; text-decoration:none; border-radius:5px; margin:5px; display:inline-block;">
       Buy
    </a>
    </header>
    <section class="tent-page">
        <h1>Select Your tent items</h1>

        <form>

            <div class="tent-container">
                <div class="tent-card">
                    <img src="https://images.openai.com/static-rsc-4/adQu7o6JG7B3uiiCp5QfWMsmFr_O5ct9JSyutWZ0fH0aNoSATnGvPz3V9rIYjkVoBx2vY3JZNeOWF1ZZwz4CJS3_pBkYWYyzwH1vtU8q6pPIOk6HvMex_aLHbPt4838G65dIgZlC2LHC7hC7JJlpK385vh8HkvyHV02pyeIm5eFCoGIsY2VB7Bb41VGtQ3sm?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Tent1'])): ?>
    <a href="tent.php?toggle=Tent1" class="btn selected">Selected</a>
<?php else: ?>
    <a href="tent.php?toggle=Tent1" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="tent-card">
                    <img src="https://images.openai.com/static-rsc-4/Eq_1v_jifVXdpzJyChgxl019RGMsSnbP90hDIedeNL8fSC4pb3LvIYjb4pg2HNafFpjCs5kH47jOlQ_BwxuqO1QgJ4hfwvNLx8whB5MnqsPJ8b3EjV_m0oz-S31a8S5MEMKhlq8XWlir3JfNAf3X0Vaw2XD09cpZ9my1V3cBWnuJWfSia5DK5dS9ziRgWlXx?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Tent2'])): ?>
    <a href="tent.php?toggle=Tent2" class="btn selected">Selected</a>
<?php else: ?>
    <a href="tent.php?toggle=Tent2" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="tent-card">
                    <img src="https://images.openai.com/static-rsc-4/HHo_FLTOJsfZI2qLY0JJ8sn02P8IqL_VUFduT-7A_N1xx-puShQSvOppIhn1bx27oF9IOLH-nG8adQfMPyCATnBi6WrTqcNDN4MDD_kvIP_-nBxjYbCDXVQsmutBI8rcOCkbDb0jBSj2Jxbz_dkfwz9SZOebLrdzeCaHcSsb4biFEt5KnXVhOHL_3y2X9dsL?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Tent3'])): ?>
    <a href="tent.php?toggle=Tent3" class="btn selected">Selected</a>
<?php else: ?>
    <a href="tent.php?toggle=Tent3" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="tent-card">
                    <img src="https://images.openai.com/static-rsc-4/-S-mazUR90qGYL1j1QOqlPnCXJxQ08owY3S3srQi379WxYFVdjSmVyJEWyWxP2MT7s1MCalLDiaw7vvCH5WE_Xut19lLQlnSKjm3NnoE19EF2gHm8IQOjsXH3Mv9ySWXeaVU_OFzyv1cfnHCMolnxJmD0EAS5VawzB0H4TC70NKfGSuOJem10081LMg5AsKI?purpose=fullsize">
                   <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Tent4'])): ?>
    <a href="tent.php?toggle=Tent4" class="btn selected">Selected</a>
<?php else: ?>
    <a href="tent.php?toggle=Tent4" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="tent-card">
                    <img src="https://images.openai.com/static-rsc-4/W3R_DAuQIQ_pRX1Rt6isDxi3KYitNswFWCIJQfemTMO_SmQg4-gV5mu-Zuj6qTbdaxLJeuUSFsaqRNCH2xkzvhTksa4CZ98m1OefHayfR_7bvVQsnwekyCd-U0B-gQSSicMphUrvHB9H8RFXjC7GaA_KUMwvz-ai2uOEjbdywxKWqw6RhTHzOmgjwfz-TJn7?purpose=fullsize">
                   <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Tent5'])): ?>
    <a href="tent.php?toggle=Tent5" class="btn selected">Selected</a>
<?php else: ?>
    <a href="tent.php?toggle=Tent5" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="tent-card">
                    <img src="https://images.openai.com/static-rsc-4/B2bZBLPhr7f5SU_Wzws3hm3Ugq1M1aKnn1ZlaY1vJNuZK3tmMTSBgWHW8yVeZWx1MC8_9L-8dwW8lgpqIBpayXTmVC0SK_S7JSTBPi-uEta9Kv9AdA6XZUqEijmddTOB5r1QMBHdgcrAcCV7pKZAda6v0IMvQdU4V-5IXukzgThvjokOqCWJwzLIi_84DQpW?purpose=fullsize">
                   <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Tent6'])): ?>
    <a href="tent.php?toggle=Tent6" class="btn selected">Selected</a>
<?php else: ?>
    <a href="tent.php?toggle=Tent6" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="tent-card">
                    <img src="https://images.openai.com/static-rsc-4/Q6ow7bQBHg4rEegYDzAwnpiy9HrgBioVNK0SPPa0xFKKYKn3QYrMVgolQPSyVFAjP6AxOR5dgPCbV-qRqTuMX4qoTWEpciVFIz59Fdv0oe0aR9VYzqp0idr7kg34rEITq1-57GIkMx-UF2KubZY6Ugt4MCEWhS2uD3sITIzcEmF67IEcvmXN64nldJfT-m9b?purpose=fullsize">
                   <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Tent7'])): ?>
    <a href="tent.php?toggle=Tent7" class="btn selected">Selected</a>
<?php else: ?>
    <a href="tent.php?toggle=Tent7" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="tent-card">
                    <img src="https://images.openai.com/static-rsc-4/ImJ7HMd4eur8hAaKQ9nn0HXZ-AVbZRH8wAQeQwdgf914m_jDUh3ZbFPaJ8boSGfdKfX8rVLHnBgPc7BCYTtD3rx6eu_3uEPU5Q2QYUOzvX30yl24NPWNDqacxt7HyCrawMwo1Cmrg-w7RGe38q4Kk_5AIw8RElYnbkAI0LEj2y1e3OkQWf3vuQNlKWm798nl?purpose=fullsize">
                   <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Tent8'])): ?>
    <a href="tent.php?toggle=Tent8" class="btn selected">Selected</a>
<?php else: ?>
    <a href="tent.php?toggle=Tent8" class="btn">Select</a>
<?php endif; ?>
                </div>
            </div>
        </form>
    </section>
</body>
</html>