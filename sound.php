<?php
session_start();

// create cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
$items = [
    "Sound1" => [
        "image" =>"https://images.openai.com/static-rsc-4/YBJeMTpqSZZcVaPqzEUnBixD87KixCVaRKc_GGw-qwgUxFr1T7QWRk1Tiq3bPfSBXS6wTPFJdi2p8DBDzcP6xpPpZPq14iejJPIfJKnVKUYWjgghQ6PqIV2RdAT4DI5J8HkN8jw2_hgVYbYRL6fg1tGhKa932GBgulc5L8rKq-7W6ioKtUoqboHUI8nTE0Yy?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
        "Sound2" => [
          "image" =>"https://images.openai.com/static-rsc-4/zmHz4UwgqCB4WkeKgM_--4X5_D7KpC0LBFMIANvAITG1i99kxnbR07ngACq1CcRAE2cL_dEf4jchkSfJKOqEkiY4mEVLH-GzQU1HMuMtm_-DXCAwoyhnrcs2a2oqW6ZFg7nyHbMP6lGtMIXigcmu1oT6FdPujtSZJbDY5YPtkl5IYKudahJabLEMeXQWrKeu?purpose=fullsize",
          "price" =>10000,
          "type" => "service"
    ], 
        "Sound3" => [
          "image" =>"https://images.openai.com/static-rsc-4/ZxaBWQg7-CTAvvNd4z1-uUbMTvbJZcovgWaBriPeIgNSemEBb7BAjVpDVyzNTx5KbI9w9BMwg3XvtgTrkIQgtzBDGtjwQFCUrwZ8ukYwQ5V87nfkOJqd1gFTXv4B6PbdHvvlDTeo4FKrOm8GrBtZkWyFP75HXxioyZWchhEWsZSJ-2srOpT1OnZMsUGusmi5?purpose=fullsize",
          "price" =>10000,
          "type" => "service"
    ], 
        "Sound4" => [
          "image" =>"https://images.openai.com/static-rsc-4/oECDBXizCcoZK-GMAz-YZ2wnTtJ_93R-OijYzO6y_aMVbQ-unB8GAIkWiLP7k4KQMzsBwbY3O5nt0ZNc9O03eKHK_7IpqAWpFVqsW-UW1E-0RX2Xgk0XiLHJxU6hLP17IG4QFz8teZracGIfjWJi3Ldm6ljywVaz0hYqtQCRKhrVJU36yvTQPnEHgQ3GWhlf?purpose=fullsize",
          "price" =>10000,
          "type" => "service"
    ], 
        "Sound5" => [
          "image" =>"https://images.openai.com/static-rsc-4/lirk-yFAS-RWJoG9G51QlgQGZVvklI0JhqlgGDx2lgn47opnqbpXHMOm3UqytPJ378WTZLHW6bE4oOYRXnuuU_yRVigyyY-lsFZXD44_HWgpXEkb2xli5V6TkxoCdboEWdcstzJ82L7SEWzu5l569qE2ydpvETFr0ieXALXDv1MAFYaR7mPIYWfVcvhgC-uY?purpose=fullsize",
          "price" =>10000,
          "type" => "service"
    ], 
        "Sound6" => [
         "image" =>"https://images.openai.com/static-rsc-4/ie_ptxmTQId73dOMoaw2EopdjHPCA7i3GYz3hswcgbmNhTDvHLAPs2ir1FLsO5fWqxHqNA05CHJoXbzhPGEoRMdyNuOpDAFErKGjRp4e5FaLTE-vAEoK7yn__W_KMD6jaGWzAMckr92KZmsMveyQm2uXzUDIWURsvXrZV3kLI9ot7dOFjHs8rEQN96ZsEPPu?purpose=fullsize",
         "price" =>10000,
         "type" => "service"
    ], 
        "Sound7" => [
           "image" =>"https://images.openai.com/static-rsc-4/zn0ca4UtQlDc4sMED5GgyYOd1ArjJfdwuQx20B1tTyzRDrDE7a7Tg8usNhVywOLGiNnHxXxRywzw2K7sRm3f54yrA3Y1FBQJD9VAjRcnMpmTTwOGG9tzJUpxJBCbWrCTVgOEq6x3KsNWJrFmeRuAXHjHjVQAk_4TOBOU0gzqufgk5mq6MTtTnIFnW7uRmkrd?purpose=fullsize",
           "price" =>10000,
           "type" => "service"
    ], 
        "Sound8" => [
          "image" =>"https://images.openai.com/static-rsc-4/v7tCWbht-_jLZdNduGKnmwA1knekGKN1yKyobzuPqXaFxUHBX4pOBvCoYXMYQrXRn3lTP-GfS3plAyf0V5hmGNYuhwtlic-fnacpwuAElbzSbPCEDJODHxcIi7dXRQ0hoQewggny1f7jqD3d3bCN1oHjJ7LikBYu3fHCTovHb-Rcb2i_lOeTnVWn7WlupXIL?purpose=fullsize",
          "price" =>10000,
          "type" => "service"
    ], 
        "Sound9" => [
          "image" =>"https://images.openai.com/static-rsc-4/Xe1B30MVEf9hi2kItepNyanZTlTnWX107EaJYMzMVnlFDMgb3aJY5EwmGFXucecnU_OlEAi3AYvxJ1AmtEQvoAuUvopClkb3HVwAYn3G3tv8IoXW1cvTetzEZkvGDZcFRRpM25AJ1tyzOx1KlBiYFSFPOJwaYNJ9zW5uYBSlS1gIcCJ4BhZz8MoEjuM7H-rm?purpose=fullsize",
          "price" =>10000,
          "type" => "service"
    ], 
     "Sound10" => [
        "image" =>"https://images.openai.com/static-rsc-4/iB11-2OzeEqVHB9HuZ_2ILyKRBggVxwGRGXm2G0F3LHViRlM2fYq1YJKXW-jQjnizHoc-gEfwvcq8IhKzPXZVhYuYlxo2q5dh7eqgM_O0t2gV7xEZoo9OESnlJA0Uih6H1tNedVotzocCwXBGxgjvJ2VIJoF5ahi6xpcweU37OSUyVnJhzbG2-FvKwlbTHnR?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
     "Sound11" => [
        "image" =>"https://images.openai.com/static-rsc-4/6SCW37K1gy1D0Q6iFALynGVGY8XznadJK_p9CsRZQJyqhR6TWxvX3acr99-dTNzs1gwXo0PGfCBwiNZFrWswXJXkBBJqyCAjcNaLxB1IRVtShmlo7jXYLQUh95O0DYnBnOiOWszLveh20wJkb08uj88RQb5Yta5vozJDVmbua07TXHBb1MbW1LpezbE794Pk?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
     "Sound12" => [
        "image" =>"https://images.openai.com/static-rsc-4/em4elGmTFxUfZl1jc4oMH8YSf3PJsYiyZdpLl4jhuFfGoZncyzsAJV91kZysH8O3iwL_N9diIn-w8TURN4sCKV0gnSxmumcqdH9wAWB7T-O5UHwEJSBnfhb93yY35g23W-4sWKrtM-MjsjrUSjGUmB0VgeI4cPzP2x4m6qVeoj2ydOiJUzMJ3VKvvys3z0iN?purpose=fullsize",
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
    <title> DJ&sound</title>
    <link rel="stylesheet" href="stylesheet16.1.css">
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
    <section class="sound-page">
        <h1>Select Your sounditems</h1>

        <form>

            <div class="sound-container">
                <div class="sound-card">
                    <img src="https://images.openai.com/static-rsc-4/YBJeMTpqSZZcVaPqzEUnBixD87KixCVaRKc_GGw-qwgUxFr1T7QWRk1Tiq3bPfSBXS6wTPFJdi2p8DBDzcP6xpPpZPq14iejJPIfJKnVKUYWjgghQ6PqIV2RdAT4DI5J8HkN8jw2_hgVYbYRL6fg1tGhKa932GBgulc5L8rKq-7W6ioKtUoqboHUI8nTE0Yy?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Sound1'])): ?>
    <a href="sound.php?toggle=Sound1" class="btn selected">Selected</a>
<?php else: ?>
    <a href="sound.php?toggle=Sound1" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="sound-card">
                    <img src="https://images.openai.com/static-rsc-4/zmHz4UwgqCB4WkeKgM_--4X5_D7KpC0LBFMIANvAITG1i99kxnbR07ngACq1CcRAE2cL_dEf4jchkSfJKOqEkiY4mEVLH-GzQU1HMuMtm_-DXCAwoyhnrcs2a2oqW6ZFg7nyHbMP6lGtMIXigcmu1oT6FdPujtSZJbDY5YPtkl5IYKudahJabLEMeXQWrKeu?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Sound2'])): ?>
    <a href="sound.php?toggle=Sound2" class="btn selected">Selected</a>
<?php else: ?>
    <a href="sound.php?toggle=Sound2" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="sound-card">
                    <img src="https://images.openai.com/static-rsc-4/ZxaBWQg7-CTAvvNd4z1-uUbMTvbJZcovgWaBriPeIgNSemEBb7BAjVpDVyzNTx5KbI9w9BMwg3XvtgTrkIQgtzBDGtjwQFCUrwZ8ukYwQ5V87nfkOJqd1gFTXv4B6PbdHvvlDTeo4FKrOm8GrBtZkWyFP75HXxioyZWchhEWsZSJ-2srOpT1OnZMsUGusmi5?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Sound3'])): ?>
    <a href="sound.php?toggle=Sound3" class="btn selected">Selected</a>
<?php else: ?>
    <a href="sound.php?toggle=Sound3" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="sound-card">
                    <img src="https://images.openai.com/static-rsc-4/oECDBXizCcoZK-GMAz-YZ2wnTtJ_93R-OijYzO6y_aMVbQ-unB8GAIkWiLP7k4KQMzsBwbY3O5nt0ZNc9O03eKHK_7IpqAWpFVqsW-UW1E-0RX2Xgk0XiLHJxU6hLP17IG4QFz8teZracGIfjWJi3Ldm6ljywVaz0hYqtQCRKhrVJU36yvTQPnEHgQ3GWhlf?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Sound4'])): ?>
    <a href="sound.php?toggle=Sound4" class="btn selected">Selected</a>
<?php else: ?>
    <a href="sound.php?toggle=Sound4" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="sound-card">
                    <img src="https://images.openai.com/static-rsc-4/lirk-yFAS-RWJoG9G51QlgQGZVvklI0JhqlgGDx2lgn47opnqbpXHMOm3UqytPJ378WTZLHW6bE4oOYRXnuuU_yRVigyyY-lsFZXD44_HWgpXEkb2xli5V6TkxoCdboEWdcstzJ82L7SEWzu5l569qE2ydpvETFr0ieXALXDv1MAFYaR7mPIYWfVcvhgC-uY?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Sound5'])): ?>
    <a href="sound.php?toggle=Sound5" class="btn selected">Selected</a>
<?php else: ?>
    <a href="sound.php?toggle=Sound5" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="sound-card">
                    <img src="https://images.openai.com/static-rsc-4/ie_ptxmTQId73dOMoaw2EopdjHPCA7i3GYz3hswcgbmNhTDvHLAPs2ir1FLsO5fWqxHqNA05CHJoXbzhPGEoRMdyNuOpDAFErKGjRp4e5FaLTE-vAEoK7yn__W_KMD6jaGWzAMckr92KZmsMveyQm2uXzUDIWURsvXrZV3kLI9ot7dOFjHs8rEQN96ZsEPPu?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Sound6'])): ?>
    <a href="sound.php?toggle=Sound6" class="btn selected">Selected</a>
<?php else: ?>
    <a href="sound.php?toggle=Sound6" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="sound-card">
                    <img src="https://images.openai.com/static-rsc-4/zn0ca4UtQlDc4sMED5GgyYOd1ArjJfdwuQx20B1tTyzRDrDE7a7Tg8usNhVywOLGiNnHxXxRywzw2K7sRm3f54yrA3Y1FBQJD9VAjRcnMpmTTwOGG9tzJUpxJBCbWrCTVgOEq6x3KsNWJrFmeRuAXHjHjVQAk_4TOBOU0gzqufgk5mq6MTtTnIFnW7uRmkrd?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Sound7'])): ?>
    <a href="sound.php?toggle=Sound7" class="btn selected">Selected</a>
<?php else: ?>
    <a href="sound.php?toggle=Sound7" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="sound-card">
                    <img src="https://images.openai.com/static-rsc-4/v7tCWbht-_jLZdNduGKnmwA1knekGKN1yKyobzuPqXaFxUHBX4pOBvCoYXMYQrXRn3lTP-GfS3plAyf0V5hmGNYuhwtlic-fnacpwuAElbzSbPCEDJODHxcIi7dXRQ0hoQewggny1f7jqD3d3bCN1oHjJ7LikBYu3fHCTovHb-Rcb2i_lOeTnVWn7WlupXIL?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Sound8'])): ?>
    <a href="sound.php?toggle=Sound8" class="btn selected">Selected</a>
<?php else: ?>
    <a href="sound.php?toggle=Sound8" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="sound-card">
                    <img src="https://images.openai.com/static-rsc-4/Xe1B30MVEf9hi2kItepNyanZTlTnWX107EaJYMzMVnlFDMgb3aJY5EwmGFXucecnU_OlEAi3AYvxJ1AmtEQvoAuUvopClkb3HVwAYn3G3tv8IoXW1cvTetzEZkvGDZcFRRpM25AJ1tyzOx1KlBiYFSFPOJwaYNJ9zW5uYBSlS1gIcCJ4BhZz8MoEjuM7H-rm?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Sound9'])): ?>
    <a href="sound.php?toggle=Sound9" class="btn selected">Selected</a>
<?php else: ?>
    <a href="sound.php?toggle=Sound9" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="sound-card">
                    <img src="https://images.openai.com/static-rsc-4/iB11-2OzeEqVHB9HuZ_2ILyKRBggVxwGRGXm2G0F3LHViRlM2fYq1YJKXW-jQjnizHoc-gEfwvcq8IhKzPXZVhYuYlxo2q5dh7eqgM_O0t2gV7xEZoo9OESnlJA0Uih6H1tNedVotzocCwXBGxgjvJ2VIJoF5ahi6xpcweU37OSUyVnJhzbG2-FvKwlbTHnR?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Sound10'])): ?>
    <a href="sound.php?toggle=Sound10" class="btn selected">Selected</a>
<?php else: ?>
    <a href="sound.php?toggle=Sound10" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="sound-card">
                    <img src="https://images.openai.com/static-rsc-4/6SCW37K1gy1D0Q6iFALynGVGY8XznadJK_p9CsRZQJyqhR6TWxvX3acr99-dTNzs1gwXo0PGfCBwiNZFrWswXJXkBBJqyCAjcNaLxB1IRVtShmlo7jXYLQUh95O0DYnBnOiOWszLveh20wJkb08uj88RQb5Yta5vozJDVmbua07TXHBb1MbW1LpezbE794Pk?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Sound11'])): ?>
    <a href="sound.php?toggle=Sound11" class="btn selected">Selected</a>
<?php else: ?>
    <a href="sound.php?toggle=Sound11" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="sound-card">
                    <img src="https://images.openai.com/static-rsc-4/em4elGmTFxUfZl1jc4oMH8YSf3PJsYiyZdpLl4jhuFfGoZncyzsAJV91kZysH8O3iwL_N9diIn-w8TURN4sCKV0gnSxmumcqdH9wAWB7T-O5UHwEJSBnfhb93yY35g23W-4sWKrtM-MjsjrUSjGUmB0VgeI4cPzP2x4m6qVeoj2ydOiJUzMJ3VKvvys3z0iN?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Sound12'])): ?>
    <a href="sound.php?toggle=Sound12" class="btn selected">Selected</a>
<?php else: ?>
    <a href="sound.php?toggle=Sound12" class="btn">Select</a>
<?php endif; ?>
                </div>

            </div>
        </form>
    </section>
</body>
</html>