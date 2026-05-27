<?php
session_start();

// create cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
$items = [
    "Cake1" => [
        "image" =>"https://images.openai.com/static-rsc-4/FcRCBHb_v1bb47x5e7L7LPjsUJ4OqSz201Z5_HD_sreTCJFUPKp2BhFwiPVLFYpZc0t_2fAEje7-cPHcT8LAsarileLt3_cr30IeeScfhk_5emD6PWtwHNuVzC0pJ4Z1U_jkXgf6yovea0Uqb15hs9mger8Xwf-cJKtSMyUTM2chnxHg2_mP0rvqK1F3E3gL?purpose=fullsize",
        "price" =>30000,
        "type" => "service"
    ],
    "Cake2" => [
        "image" =>"https://images.openai.com/static-rsc-4/o_zLup4fzr84dPVRWo-dUegVjtTi69uBHhK04QYAWrpcNpGgLxtfP0TJVSP0Bari1jkPVlpo57b-SMUaZj_O7jl36bt3BCUAYWU36QU2cvFfvLbbafHcsDjIGmwYezg8ZdBFKo1osA7X_hzsoWsrLOAxobmECUfR2Jo1Mo5QecJORERhV4VD-SDX1-GGJOaR?purpose=fullsize",
        "price" =>3000,
        "type" => "service"
    ], 
    "Cake3" => [
        "image" =>"https://images.openai.com/static-rsc-4/9owdxhJPpdV32foRe5SoKVPcP30SeZrOwTglK8s9lp5vaZXRuSD_OFP6mgHAFymd00W96BSy_9gGcUKM3g91YhWG7qMhpTRWCmFTs6W5R_qqhu0UqloYpfB-HIsNsVJl8SAc32_atPyBQtB3QESeY4YDTbyDn1T1ob0EFdphK4KWI2UsYRZWvfhX0Vk4lHJz?purpose=fullsize",
        "price" =>5000,
        "type" => "service"
    ],
    "Cake4" => [
        "image" =>"https://images.openai.com/static-rsc-4/L1a4SOrd-MD0hfUWFCIdTBqJuCz6S13Yw8J24emDCYFwGkB80gIFxCU42e5gz_ZYOxl8o89JD0J24dZmb3CRYuQUR9LCK6flirehNmzMnXRyvQj0GFa7AaK-yAW63LXBs8MwE9ZOITeZh7uYzTWJkUFbgdvJ0JdtPk8swlJiqIR1FIUUMwsuIuS6XEzsA7Xf?purpose=fullsize",
        "price" =>1000,
        "type" => "service"
    ],
    "Cake5" => [
        "image" =>"https://images.openai.com/static-rsc-4/qr6k64IOOQS7zzx0C8ZrIb-SW_P8wALdD8W58QBEiWKWfuXxcBjPt5N0R2bykLl8mKAQDBB_38cnY_u-t8ICLZrUxVn0l7I_ykx3NST33AfEyEfIXWo_MUaWbx3A0aIgtpjVEn_yO4QjEaGrLSUKBujye01nMd7LNJqpO00zaT602y3upRUAYBdXw045eJxh?purpose=fullsize",
        "price" =>6000,
        "type" => "service"
    ],
    "Cake6" => [
        "image" =>"https://images.openai.com/static-rsc-4/gtObZq8RKMhyPJnDWIwYxfWbzHpG4ODlWiwBqTuNWOqaCvFB8Xt6BdEJd6-G7pqvoKyAYEGlmy-ucJxGTXFwedvHjEidIjKGTBrBAaI0UC8lu6KPwvLN0A9WLCtlJSY3vpx6XiGOSIKH0T-S7bXhnEdf54D0mIb1guHWYIZZqaeZQAhWzRO167m1z4W1a5dt?purpose=fullsize",
        "price" =>1000,
        "type" => "service"
    ],
    "Cake7" => [
        "image" =>"https://images.openai.com/static-rsc-4/a8QRHV6Oh1h3PEm3FCpd0fIRrZQpwWLkWdHJHYjwqG2dFwkHyiscc_7WciiHF3N-rgB7boDsHEDsMH-1CCFq6tsAq0A7G5tes4M2jYdCmTRTwNqBIdItolmLJ6Ql7GdMGMeiEYbrVRQl7TtSlxf09UVf1hC60y5zV584wM347TUDWH65k4Y9N0AKmXvqArTN?purpose=fullsize",
        "price" =>000,
        "type" => "service"
    ],
    "Cake8" => [
        "image" =>"https://images.openai.com/static-rsc-4/qtkNHb02SnFwdrRLFMPWRPLZeqLdC3im1a1u4fwtAoYTkrFvF9QXrN_1yacXESDbmFHRBbXUAxui0OJF6GvSCCBxP3Tcb6C91eKbGLVVRgc0qfzbj4VyXYr1sKPWwdrpPBKbynT3YKdTBJLKVnlU-EoadjyYJn_UWHwa7fU_R0_uuQ_LL45H6dkFzuyu3BV7?purpose=fullsize",
        "price" =>200,
        "type" => "service"
    ],
    "Cake9" => [
        "image" =>"https://images.openai.com/static-rsc-4/tDtiphmcbtrz6iRKaGPIAfYekCVYQ5_tsEBUTfvgdTbuALOYrmVhJoG-vwASWEqY2MO3EA0sTKyruE4ZhleZHoBJU0kBn8e7LA5fUgycYMUejHQHRxY6BEx2funT8eWAaay5TyhE3ZIYmrTzufAdwV7E4EAru36XyLQPflrSxaPskp2pl_9SVGwPoTYndNPp?purpose=fullsize",
        "price" =>000,
        "type" => "service"
    ],
    "Cake10" => [
        "image" =>"https://images.openai.com/static-rsc-4/qjXyJ_5nSoIoX2hD0hcKr-wahuiMDsIZneoZPpswajJWB3xs6-xgIIj0pRzabKHxJk5uIXVQGPO1PY_fKZ0-0h_JkzMAEB-25wmFmcsqbkiiNEE-8OJUyO202nfDmUHMuRc6Fxa2ZqxTLclOF0n-XTLc3cpIpiM0I03RB67ijsz3EyZ1302lDV0LazdJ1Z3z?purpose=fullsize",
        "price" =>300,
        "type" => "service"
    ],
    "Cake11" => [
        "image" =>"https://images.openai.com/static-rsc-4/Kk1UYYhVAew_KKxAAgj3gGszdURIVjFrQmVWUr7we0QjsInPQxDTmibQVTHqvGJdCQlHdIvRBU0drQCDkPFTLP2XAuzc-UH7ohO-1dLxABBK_m9XRoh9pYl-xF0VsPc8lWLikunoawKtH8CnZNgbq6vj0T8b5G29vWeNkei9wsWebhdr518HZRnK1KJUZBEP?purpose=fullsize",
        "price" =>150,
        "type" => "service"
    ],
    "Cake12" => [
        "image" =>"https://images.openai.com/static-rsc-4/zRarhiOAeYDscfdhdN3SSYFKx1upBkPsM8YoiLXEWDYSlb-2JyOovKzmKINn02Ro2IIsGSrpTdB5wxNCbOrbzL_Id3vOv3DaEWzyZbDsMJxl0zBkR1ADVY4vIfh8vslwgvoKLZimffPhbh4M7vi-zmZNNiAjX5-t5QC55UAU_yzfnplkxKf7RmOUaRqZkmws?purpose=fullsize",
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
    <title>cake items </title>
    <link rel="stylesheet" href="stylesheet15.1.css">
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
    <section class="cake-page">
        <h1>SELECT YOUR CAKE ITEMS</h1>

        <form>

            <div class="cake-container">
                <div class="cake-card">
                    <img src="https://images.openai.com/static-rsc-4/FcRCBHb_v1bb47x5e7L7LPjsUJ4OqSz201Z5_HD_sreTCJFUPKp2BhFwiPVLFYpZc0t_2fAEje7-cPHcT8LAsarileLt3_cr30IeeScfhk_5emD6PWtwHNuVzC0pJ4Z1U_jkXgf6yovea0Uqb15hs9mger8Xwf-cJKtSMyUTM2chnxHg2_mP0rvqK1F3E3gL?purpose=fullsize">
                    <p>ptice=30000 LKR</p>
                   <?php if(isset($_SESSION['cart']['Cake1'])): ?>
    <a href="cake.php?toggle=Cake1" class="btn selected">Selected</a>
<?php else: ?>
    <a href="cake.php?toggle=Cake1" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="cake-card">
                    <img src="https://images.openai.com/static-rsc-4/o_zLup4fzr84dPVRWo-dUegVjtTi69uBHhK04QYAWrpcNpGgLxtfP0TJVSP0Bari1jkPVlpo57b-SMUaZj_O7jl36bt3BCUAYWU36QU2cvFfvLbbafHcsDjIGmwYezg8ZdBFKo1osA7X_hzsoWsrLOAxobmECUfR2Jo1Mo5QecJORERhV4VD-SDX1-GGJOaR?purpose=fullsize">
                    <p>price=3000LKR</p>
                   <?php if(isset($_SESSION['cart']['Cake2'])): ?>
    <a href="cake.php?toggle=Cake2" class="btn selected">Selected</a>
<?php else: ?>
    <a href="cake.php?toggle=Cake2" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="cake-card">
                    <img src="https://images.openai.com/static-rsc-4/9owdxhJPpdV32foRe5SoKVPcP30SeZrOwTglK8s9lp5vaZXRuSD_OFP6mgHAFymd00W96BSy_9gGcUKM3g91YhWG7qMhpTRWCmFTs6W5R_qqhu0UqloYpfB-HIsNsVJl8SAc32_atPyBQtB3QESeY4YDTbyDn1T1ob0EFdphK4KWI2UsYRZWvfhX0Vk4lHJz?purpose=fullsize">
                    <P>price=5000LKR</P>
                   <?php if(isset($_SESSION['cart']['Cake3'])): ?>
    <a href="cake.php?toggle=Cake3" class="btn selected">Selected</a>
<?php else: ?>
    <a href="cake.php?toggle=Cake3" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="cake-card">
                    <img src="https://images.openai.com/static-rsc-4/L1a4SOrd-MD0hfUWFCIdTBqJuCz6S13Yw8J24emDCYFwGkB80gIFxCU42e5gz_ZYOxl8o89JD0J24dZmb3CRYuQUR9LCK6flirehNmzMnXRyvQj0GFa7AaK-yAW63LXBs8MwE9ZOITeZh7uYzTWJkUFbgdvJ0JdtPk8swlJiqIR1FIUUMwsuIuS6XEzsA7Xf?purpose=fullsize">
                    <P>price=1000LKR</P>
                   <?php if(isset($_SESSION['cart']['Cake4'])): ?>
    <a href="cake.php?toggle=Cake4" class="btn selected">Selected</a>
<?php else: ?>
    <a href="cake.php?toggle=Cake4" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="cake-card">
                    <img src="https://images.openai.com/static-rsc-4/qr6k64IOOQS7zzx0C8ZrIb-SW_P8wALdD8W58QBEiWKWfuXxcBjPt5N0R2bykLl8mKAQDBB_38cnY_u-t8ICLZrUxVn0l7I_ykx3NST33AfEyEfIXWo_MUaWbx3A0aIgtpjVEn_yO4QjEaGrLSUKBujye01nMd7LNJqpO00zaT602y3upRUAYBdXw045eJxh?purpose=fullsize">
                    <P>price=6000LKR</P>
                   <?php if(isset($_SESSION['cart']['Cake5'])): ?>
    <a href="cake.php?toggle=Cake5" class="btn selected">Selected</a>
<?php else: ?>
    <a href="cake.php?toggle=Cake5" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="cake-card">
                    <img src="https://images.openai.com/static-rsc-4/gtObZq8RKMhyPJnDWIwYxfWbzHpG4ODlWiwBqTuNWOqaCvFB8Xt6BdEJd6-G7pqvoKyAYEGlmy-ucJxGTXFwedvHjEidIjKGTBrBAaI0UC8lu6KPwvLN0A9WLCtlJSY3vpx6XiGOSIKH0T-S7bXhnEdf54D0mIb1guHWYIZZqaeZQAhWzRO167m1z4W1a5dt?purpose=fullsize">
                    <P>price=1000LKR</P>
                   <?php if(isset($_SESSION['cart']['Cake6'])): ?>
    <a href="cake.php?toggle=Cake6" class="btn selected">Selected</a>
<?php else: ?>
    <a href="cake.php?toggle=Cake6" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="cake-card">
                    <img src="https://images.openai.com/static-rsc-4/a8QRHV6Oh1h3PEm3FCpd0fIRrZQpwWLkWdHJHYjwqG2dFwkHyiscc_7WciiHF3N-rgB7boDsHEDsMH-1CCFq6tsAq0A7G5tes4M2jYdCmTRTwNqBIdItolmLJ6Ql7GdMGMeiEYbrVRQl7TtSlxf09UVf1hC60y5zV584wM347TUDWH65k4Y9N0AKmXvqArTN?purpose=fullsize">
                    <P>FREE GIFT FOR CUSTOMER</P>
                   <?php if(isset($_SESSION['cart']['Cake7'])): ?>
    <a href="cake.php?toggle=Cake7" class="btn selected">Selected</a>
<?php else: ?>
    <a href="cake.php?toggle=Cake7" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="cake-card">
                    <img src="https://images.openai.com/static-rsc-4/qtkNHb02SnFwdrRLFMPWRPLZeqLdC3im1a1u4fwtAoYTkrFvF9QXrN_1yacXESDbmFHRBbXUAxui0OJF6GvSCCBxP3Tcb6C91eKbGLVVRgc0qfzbj4VyXYr1sKPWwdrpPBKbynT3YKdTBJLKVnlU-EoadjyYJn_UWHwa7fU_R0_uuQ_LL45H6dkFzuyu3BV7?purpose=fullsize">
                    <P>price=200LKR-1 CUP CAKE</P>
                   <?php if(isset($_SESSION['cart']['Cake8'])): ?>
    <a href="cake.php?toggle=Cake8" class="btn selected">Selected</a>
<?php else: ?>
    <a href="cake.php?toggle=Cake8" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="cake-card">
                    <img src="https://images.openai.com/static-rsc-4/tDtiphmcbtrz6iRKaGPIAfYekCVYQ5_tsEBUTfvgdTbuALOYrmVhJoG-vwASWEqY2MO3EA0sTKyruE4ZhleZHoBJU0kBn8e7LA5fUgycYMUejHQHRxY6BEx2funT8eWAaay5TyhE3ZIYmrTzufAdwV7E4EAru36XyLQPflrSxaPskp2pl_9SVGwPoTYndNPp?purpose=fullsize">
                    <P>FREE GIFT FOR COUSTOMER</P>
                   <?php if(isset($_SESSION['cart']['Cake9'])): ?>
    <a href="cake.php?toggle=Cake9" class="btn selected">Selected</a>
<?php else: ?>
    <a href="cake.php?toggle=Cake9" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="cake-card">
                    <img src="https://images.openai.com/static-rsc-4/qjXyJ_5nSoIoX2hD0hcKr-wahuiMDsIZneoZPpswajJWB3xs6-xgIIj0pRzabKHxJk5uIXVQGPO1PY_fKZ0-0h_JkzMAEB-25wmFmcsqbkiiNEE-8OJUyO202nfDmUHMuRc6Fxa2ZqxTLclOF0n-XTLc3cpIpiM0I03RB67ijsz3EyZ1302lDV0LazdJ1Z3z?purpose=fullsize">
                    <P>price=300LKR-1 PICE</P>
                   <?php if(isset($_SESSION['cart']['Cake10'])): ?>
    <a href="cake.php?toggle=Cake10" class="btn selected">Selected</a>
<?php else: ?>
    <a href="cake.php?toggle=Cake10" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="cake-card">
                    <img src="https://images.openai.com/static-rsc-4/Kk1UYYhVAew_KKxAAgj3gGszdURIVjFrQmVWUr7we0QjsInPQxDTmibQVTHqvGJdCQlHdIvRBU0drQCDkPFTLP2XAuzc-UH7ohO-1dLxABBK_m9XRoh9pYl-xF0VsPc8lWLikunoawKtH8CnZNgbq6vj0T8b5G29vWeNkei9wsWebhdr518HZRnK1KJUZBEP?purpose=fullsize">
                    <P>price=1500LKR-1 PLATE</P>
                   <?php if(isset($_SESSION['cart']['Cake11'])): ?>
    <a href="cake.php?toggle=Cake11" class="btn selected">Selected</a>
<?php else: ?>
    <a href="cake.php?toggle=Cake11" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="cake-card">
                    <img src="https://images.openai.com/static-rsc-4/zRarhiOAeYDscfdhdN3SSYFKx1upBkPsM8YoiLXEWDYSlb-2JyOovKzmKINn02Ro2IIsGSrpTdB5wxNCbOrbzL_Id3vOv3DaEWzyZbDsMJxl0zBkR1ADVY4vIfh8vslwgvoKLZimffPhbh4M7vi-zmZNNiAjX5-t5QC55UAU_yzfnplkxKf7RmOUaRqZkmws?purpose=fullsize">
                    <P>price=10000LKR</P>
                   <?php if(isset($_SESSION['cart']['Cake12'])): ?>
    <a href="cake.php?toggle=Cake12" class="btn selected">Selected</a>
<?php else: ?>
    <a href="cake.php?toggle=Cake12" class="btn">Select</a>
<?php endif; ?>
                </div>
                
            </div>
        </form>
    </section>
</body>
</html>