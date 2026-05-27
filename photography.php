<?php
session_start();

// create cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
$items = [
    "Photography1" => [
        "image" =>"https://images.openai.com/static-rsc-4/DEA-scXy7RkNpgKLa7yhb4W9sJo7wkKBYiAV811lODaV9IKPxAU12DaS_Lwh2OjsB5B3un86xvpsKUWCcV1WdPSq3RFIt1mC4WlOTDS234J_PLKn2ERKGBOdotAwRCNVe-HgCM1aCEH_SsAiWdWIZlgjD2Xw6glUn1uBvyEdBBQ7vPkwLLtwuxXXYP2V83id?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Photography2" => [
        "image" =>"https://images.openai.com/static-rsc-4/w7yy19rybtB5SbCrTWUgiSFAUX4UG0MbRNieNfVsrBirpo_nOBHtCGO5W7cDgYVLuswSFMeygmgwZZh6ytKfzCDFg75LRhfeJQ0GyOI2YOZeNj_gWsG4TrMHfpBxzIXTtOp3o7O6s8JrqfoEeE_LGIul1UZ2GYyrutP5z4qbdM5yRX9fxaaYNgtyEOxa2QZp?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Photography3" => [
        "image" =>"https://images.openai.com/static-rsc-4/ucF_4sZPGBxY2qXblUBO4a9RxvmPikVLQGjDtUQ-V_ib5n95JHac5rKmGIzRNcXyw7tpNdCmZfkj9-JeqTRw7uHN9oPJ_Vc-6iuRQHm1cro1qyBB0ZDLY23IKauiKZEUiyJ-i4aDnsf2yKncYLmpMTQK7Qwb_VuAWRRq2ktR6nXTgfak-eYQxmlKSoGYu-JT?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Photography4" => [
        "image" =>"https://images.openai.com/static-rsc-4/Hl2NVwE5oXEe6nyAydewsu1NR8WYcj3ZpQc1oC7KnKKBZS9FoeWBBOVrj0ztUqEmc06sYLlDyHc1AOEDP2pHr-z_hrt7zEtcECm4HfpODouvUp_13SDbgG0KtmxXxr-zjA2xNIQOLnJeQUluFuYMbqvoV5cLXCaDXa_aJCMPYWxW899JKMQE2Jfn9PiuucRC?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Photography5" => [
        "image" =>"https://images.openai.com/static-rsc-4/Ma6cFo5aHtvbg3k1rsQimPZnwr0jUp3uLFa2kdWx9hzxbf0c8UWTGWV8zff7rWsrVyfRKuR_vKYO3QKDdRzm1_dG-XB_LKITf45yLsfIAoSraMU87_a-BRmtWMSpeFm6D4db4DpvUZ67a2lIlI1fd7zFLUg-CJv9BoFB-72U5DGK7JRlSz-LDEerrMUpcn23?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Photography6" => [
        "image" =>"https://images.openai.com/static-rsc-4/89B_3C7ZysEzDEpCxutfrhzdv4uHMhbvl4MC1_bJuwMCaxIHyKImeCYh9HC_7YYLGdcx2emqi1hfiqO0BvK4O-daas4Ct9QeHV3oZ4t3ayX2PMpqgdKg_tTLU7N7A8PMshSz6nMQUcVa0ceWaJXOVs8_ZL36189nf2xETeF5LaRp1_GPkXCQHhvOO6a1xCPn?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Photography7" => [
        "image" =>"https://images.openai.com/static-rsc-4/fxcaG_Ip9Vgc5U8X7hgv82mcaFfgtKnkio36wW9X9txTLccKx3jIZJZ7QMnVAa6RNik45TZxl6qs-oQcFSsTCuq878ClQeZnbXldICtQSRypvKmTWKLxh8KM4wja5oJPifJYGFib2HEaLoPxAWQSEOUpQB1grUt33PCigvQI3Bwdy02gcVZEukpM5af4_3cK?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Photography8" => [
        "image" =>"https://images.openai.com/static-rsc-4/0j-xMGa__R1wL73bubBhM7ogDTyvW0w3uS8hUSDI7riw0THrjJ2PvcSoH79bGSUzuuu-NaO3orrslWQEGFSG33YQcEDNMhxij1N9bFtWRgqC_V0Q2qkQg3DWsaEpAZ1sko_NbQ4Wh0GMu4JVmhuiSj1eyK_OamscOdS9neXHabOZrunhayxpabVvuAwcVN8e?purpose=fullsize",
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
    <title>photography items </title>
    <link rel="stylesheet" href="stylesheet17.1.css">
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
    <section class="photography-page">
        <h1>Select Your decoration items</h1>

        <form>

            <div class="photography-container">
                <div class="photography-card">
                    <img src="https://images.openai.com/static-rsc-4/DEA-scXy7RkNpgKLa7yhb4W9sJo7wkKBYiAV811lODaV9IKPxAU12DaS_Lwh2OjsB5B3un86xvpsKUWCcV1WdPSq3RFIt1mC4WlOTDS234J_PLKn2ERKGBOdotAwRCNVe-HgCM1aCEH_SsAiWdWIZlgjD2Xw6glUn1uBvyEdBBQ7vPkwLLtwuxXXYP2V83id?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Photography1'])): ?>
    <a href="photography.php?toggle=Photography1" class="btn selected">Selected</a>
<?php else: ?>
    <a href="photography.php?toggle=Photography1" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="photography-card">
                    <img src="https://images.openai.com/static-rsc-4/w7yy19rybtB5SbCrTWUgiSFAUX4UG0MbRNieNfVsrBirpo_nOBHtCGO5W7cDgYVLuswSFMeygmgwZZh6ytKfzCDFg75LRhfeJQ0GyOI2YOZeNj_gWsG4TrMHfpBxzIXTtOp3o7O6s8JrqfoEeE_LGIul1UZ2GYyrutP5z4qbdM5yRX9fxaaYNgtyEOxa2QZp?purpose=fullsize">
                    <p>price=10000LKR</p>
<?php if(isset($_SESSION['cart']['Photography2'])): ?>
    <a href="photography.php?toggle=Photography2" class="btn selected">Selected</a>
<?php else: ?>
    <a href="photography.php?toggle=Photography2" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="photography-card">
                    <img src="https://images.openai.com/static-rsc-4/ucF_4sZPGBxY2qXblUBO4a9RxvmPikVLQGjDtUQ-V_ib5n95JHac5rKmGIzRNcXyw7tpNdCmZfkj9-JeqTRw7uHN9oPJ_Vc-6iuRQHm1cro1qyBB0ZDLY23IKauiKZEUiyJ-i4aDnsf2yKncYLmpMTQK7Qwb_VuAWRRq2ktR6nXTgfak-eYQxmlKSoGYu-JT?purpose=fullsize">
                    <p>price=10000LKR</p>
<?php if(isset($_SESSION['cart']['Photography3'])): ?>
    <a href="photography.php?toggle=Photography3" class="btn selected">Selected</a>
<?php else: ?>
    <a href="photography.php?toggle=Photography3" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="photography-card">
                     <img src="https://images.openai.com/static-rsc-4/Hl2NVwE5oXEe6nyAydewsu1NR8WYcj3ZpQc1oC7KnKKBZS9FoeWBBOVrj0ztUqEmc06sYLlDyHc1AOEDP2pHr-z_hrt7zEtcECm4HfpODouvUp_13SDbgG0KtmxXxr-zjA2xNIQOLnJeQUluFuYMbqvoV5cLXCaDXa_aJCMPYWxW899JKMQE2Jfn9PiuucRC?purpose=fullsize">
                     <p>price=10000LKR</p>
<?php if(isset($_SESSION['cart']['Photography4'])): ?>
    <a href="photography.php?toggle=Photography4" class="btn selected">Selected</a>
<?php else: ?>
    <a href="photography.php?toggle=Photography4" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="photography-card">
                     <img src="https://images.openai.com/static-rsc-4/Ma6cFo5aHtvbg3k1rsQimPZnwr0jUp3uLFa2kdWx9hzxbf0c8UWTGWV8zff7rWsrVyfRKuR_vKYO3QKDdRzm1_dG-XB_LKITf45yLsfIAoSraMU87_a-BRmtWMSpeFm6D4db4DpvUZ67a2lIlI1fd7zFLUg-CJv9BoFB-72U5DGK7JRlSz-LDEerrMUpcn23?purpose=fullsize">
                     <p>price=10000LKR</p>
<?php if(isset($_SESSION['cart']['Photography5'])): ?>
    <a href="photography.php?toggle=Photography5" class="btn selected">Selected</a>
<?php else: ?>
    <a href="photography.php?toggle=Photography5" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="photography-card">
                     <img src="https://images.openai.com/static-rsc-4/89B_3C7ZysEzDEpCxutfrhzdv4uHMhbvl4MC1_bJuwMCaxIHyKImeCYh9HC_7YYLGdcx2emqi1hfiqO0BvK4O-daas4Ct9QeHV3oZ4t3ayX2PMpqgdKg_tTLU7N7A8PMshSz6nMQUcVa0ceWaJXOVs8_ZL36189nf2xETeF5LaRp1_GPkXCQHhvOO6a1xCPn?purpose=fullsize">
                     <p>price=10000LKR</p>
<?php if(isset($_SESSION['cart']['Photography6'])): ?>
    <a href="photography.php?toggle=Photography6" class="btn selected">Selected</a>
<?php else: ?>
    <a href="photography.php?toggle=Photography6" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="photography-card">
                     <img src="https://images.openai.com/static-rsc-4/fxcaG_Ip9Vgc5U8X7hgv82mcaFfgtKnkio36wW9X9txTLccKx3jIZJZ7QMnVAa6RNik45TZxl6qs-oQcFSsTCuq878ClQeZnbXldICtQSRypvKmTWKLxh8KM4wja5oJPifJYGFib2HEaLoPxAWQSEOUpQB1grUt33PCigvQI3Bwdy02gcVZEukpM5af4_3cK?purpose=fullsize">
                     <p>price=10000LKR</p>
<?php if(isset($_SESSION['cart']['Photography7'])): ?>
    <a href="photography.php?toggle=Photography7" class="btn selected">Selected</a>
<?php else: ?>
    <a href="photography.php?toggle=Photography7" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="photography-card">
                     <img src="https://images.openai.com/static-rsc-4/0j-xMGa__R1wL73bubBhM7ogDTyvW0w3uS8hUSDI7riw0THrjJ2PvcSoH79bGSUzuuu-NaO3orrslWQEGFSG33YQcEDNMhxij1N9bFtWRgqC_V0Q2qkQg3DWsaEpAZ1sko_NbQ4Wh0GMu4JVmhuiSj1eyK_OamscOdS9neXHabOZrunhayxpabVvuAwcVN8e?purpose=fullsize">
                     <p>price=10000LKR</p>
<?php if(isset($_SESSION['cart']['Photography8'])): ?>
    <a href="photography.php?toggle=Photography8" class="btn selected">Selected</a>
<?php else: ?>
    <a href="photography.php?toggle=Photography8" class="btn">Select</a>
<?php endif; ?>
                </div>
            </div>
        </form>
    </section>
</body>
</html>