<?php
session_start();

// create cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
$items = [
    "Decoration1" => [
        "image" =>"https://images.openai.com/static-rsc-4/GCRFU5HT-kIdNy2i6e5jsdlXd8GcYR-UMAEn6MfbVIr--MU2GuKWW-z6yIC3extV3zBREswP0RcRtAwEIlJhWaIvQaEWV_Yk0wvOcbBWp2pvA1lqD1MQGYl32mfERndu0rjgDQK2C6jELlI51LcPAGFeykdw_vKRnXh2XiOmccKEpkj4Eq8xyAb2x5KB-M2s?purpose=fullsize",
        "price" =>10000,
         "type" => "service"
    ], 
    "Decoration2" => [
        "image" =>"https://images.openai.com/static-rsc-4/1MuC5QSYaJE2OWe8OimJx0PulF_Rm3Riz1oHXoPgypR6TI6Vl9XB2L2InfQd_n4wO79tUfg8LokL8_yAJutI8cIqymCJ475yFp0vreGZIvE2c3f8bvDMUbB-BIGKHJ__KLk7Yzwdv0Sr8Fe82dGRoU0onLvKVFGbsjBsv3cwb46Lf1MKIcX_mgQMagupi8mi?purpose=fullsize",
        "price" =>30000,
         "type" => "service"
    ], 
    "Decoration3" => [
        "image" =>"https://images.openai.com/static-rsc-4/LWA8fsHuhC9G66vf-17LSD8zKpJzxjvFdSkqjQYIkLZpnFQMrZv30IT56UPaL49wfukOhDSuSuJpzjbwEVobjdsvMqxybhqFnfW8I80fBUcyxNHahdFn9-S6Q6WB7TLyPMSBmqnf074FoYl3JJw31Z7oTt1aeoMr2QjdOxYEhbuoCboXWZFuboOaSCH3ZaAL?purpose=fullsize",
        "price" =>35000,
         "type" => "service"
    ], 
    "Decoration4" => [
        "image" =>"https://images.openai.com/static-rsc-4/ktYcXV4sVOKO5Xk-HSML5YIgkcaOLp5m4Emdy6JYgs4i722q1RiFLHJDyq0cyqR2Ff4OBcgzbhrw9GHq65_OQDDG9pJL5zEAiVAv6Ff9lJlsmkQGu__htmolRz2-CIuBG8vr5qZHqUcsZUezhJRwnuT3YgFTHCGNdijisos7zVvO47nA95y0vDSVhybl4PyJ?purpose=fullsize",
        "price" =>35000,
         "type" => "service"
    ], 
    "Decoration5" => [
        "image" =>"https://images.openai.com/static-rsc-4/X648PTLuiYJJKfSrG_k99i_YqAMOl6DJtOAiRz_ZbgACNEAaw9GJhS1ln_b6GzU1sDxthW_9A0AVa2Qt1gTXcXrM33FPmzEs5Cc1NXKTTe2tDGidP5jUDZEJnRvmCyF5JUDfvwZkdJRxeUVrOBO4CpLl0YIxBG99FrB72U1RxasA001efFsq-pPj_AE_yVGF?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Decoration6" => [
        "image" =>"https://images.openai.com/static-rsc-4/d2vgZGhafJH93pgnDFX5djFIL-uVgKwjubz_phB95fDZ6Uiscxds4Z-XQbdMJfc6-Ww5s0dDeGpCGV8burX8UYkCnmhmoPVJ8baVHZt64lDvE-wEUyLT8PjVEsEMbZ1oStGDt0tTPOG_XoA973vjtJnfpQrQLaSR6WI56_sWCeslezmxqV1leUf6t06ro2yd?purpose=fullsize",
        "price" =>5000,
        "type" => "service"
    ], 
    "Decoration7" => [
        "image" =>"https://images.openai.com/static-rsc-4/KikDTdkSRKrdgrElPiF_QsuVsHIBmUyOPCXkargL8b6tTjv7nLxdvpPuaF1Uz_2Gfivp31W60LMqcjanTKBv2HS04Z6HHZrFWXDAXdVtgj8M65qrYLnH1kRwXnox39FurCAnLF2p9--lLmMMARVPjR9r7wM0Ta09P5nOkmDAEYgjSZwGl_bypfBAZfdx33VV?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Decoration8" => [
        "image" =>"https://images.openai.com/static-rsc-4/zwpsSOv2e8vvEZTkXnmYMCeBe1LmDIvw_q7V_5ZRQIxbDitKw4nxNsFP1V-DB8LcMaSL1tdES3k7JHQytI4lX9695MQdwInwtZcehasW7mSgjSHFHdvS5AsBuPHrBs7VPSr0mtaDE_5os8qCYUMIVX7Qe1R449Y1TSmAlHgFGRQhTGHJ6dJqjlztMlbjVl5D?purpose=fullsize",
        "price" =>15000,
        "type" => "service"
    ], 
    "Decoration9" => [
        "image" =>"https://images.openai.com/static-rsc-4/H-diuD5GP91-9om8Nw66L8EobnEgRed2BoQrGrq0fr7cehYi326rmm6EauyLUXdq5LKUMoTU8d2bOa6e0nGBEqHhxMIEJa1aS7RBNqW3ooamn-zw9TMI-hcEHUH7I9jhzfRBb2KDSByJ720gC24726k82T18Gr-l2kPMB9WGLASjQZG5-nHlvC5OJOyVb7Hw?purpose=fullsize",
        "price" =>25000,
        "type" => "service"
    ], 
    "Decoration10" => [
        "image" =>"https://images.openai.com/static-rsc-4/5LFYGdIEy34tGjWIBXki6-23dY5hi3UlMGrL_DCkg2cj7zY0nfxzprHM8CuNOPScQ4tcxvCRqvV8XjSfmnRnZ9pM4F48HGWZpewxfIocexhL2GyxhCtICDpiS4UE_ofjKBErJM6iIhH0Vg7qSfQCzpP5VCnY3tZgMewKsCm5Qe3oeI_2ld-gw1YMo-MWg10C?purpose=fullsize",
        "price" =>25000,
        "type" => "service"
    ], 
    "Decoration11" => [
        "image" =>"https://images.openai.com/static-rsc-4/93DdcbiG3CVyXks-aFWloqGAelfA3loHXWP-WT4Ppzy5FAlQZ7RGTmWRkl3t1j8Ms82NIdshfvmX2MQ7ggOw7EJ8NjCJb6PZiKsZUguPdza5LpSq5W9U-DSA8Tw3cOBT-mMt228pKynSd03pXZYUlvFPPZDwj4q1kt-Z-fvRuilgBjGwlWntLyu3QavFzE5D?purpose=fullsize",
        "price" =>25000,
        "type" => "service"
    ], 
    "Decoration12" => [
        "image" =>"https://images.openai.com/static-rsc-4/dhbNIrs9ZjwUFv3QS6G0wIk3BXfD-ncPSsr_6_rgKWgKU6LRIAe11E5J3oxZZsc91nqqbwNRTbu6iWHiGvZ1MgMPzjM-FSzU_6G0mxALWiiJKKXvbXj-MzIyySuSh6vAVQXboLc4V8TcSPV6u3q7P5OUWVCtF5mBrkB2kdfuVU-ygV50PbZELPiZxGQnojrN?purpose=fullsize",
        "price" =>25000,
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
    <title>Decoration items </title>
    <link rel="stylesheet"href="stylesheet13.1.css">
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
    <section class="decoration-page">
        <h1>Select Your decoration items</h1>

        <form>
            <h2>Wedding & Event Stage Decoration</h2>
            <div class="decoration-container">
                <div class="decoration-card">
                   <img src="https://images.openai.com/static-rsc-4/GCRFU5HT-kIdNy2i6e5jsdlXd8GcYR-UMAEn6MfbVIr--MU2GuKWW-z6yIC3extV3zBREswP0RcRtAwEIlJhWaIvQaEWV_Yk0wvOcbBWp2pvA1lqD1MQGYl32mfERndu0rjgDQK2C6jELlI51LcPAGFeykdw_vKRnXh2XiOmccKEpkj4Eq8xyAb2x5KB-M2s?purpose=fullsize">
                   <P>price=10000LKR</P> 
                   <?php if(isset($_SESSION['cart']['Decoration1'])): ?>
    <a href="decoration.php?toggle=Decoration1" class="btn selected">Selected</a>
<?php else: ?>
    <a href="decoration.php?toggle=Decoration1" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="decoration-card">
                    <img src="https://images.openai.com/static-rsc-4/1MuC5QSYaJE2OWe8OimJx0PulF_Rm3Riz1oHXoPgypR6TI6Vl9XB2L2InfQd_n4wO79tUfg8LokL8_yAJutI8cIqymCJ475yFp0vreGZIvE2c3f8bvDMUbB-BIGKHJ__KLk7Yzwdv0Sr8Fe82dGRoU0onLvKVFGbsjBsv3cwb46Lf1MKIcX_mgQMagupi8mi?purpose=fullsize">
                    <P>price=30000LKR</P>
                   <?php if(isset($_SESSION['cart']['Decoration2'])): ?>
    <a href="decoration.php?toggle=Decoration2" class="btn selected">Selected</a>
<?php else: ?>
    <a href="decoration.php?toggle=Decoration2" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="decoration-card">
                    <img src="https://images.openai.com/static-rsc-4/LWA8fsHuhC9G66vf-17LSD8zKpJzxjvFdSkqjQYIkLZpnFQMrZv30IT56UPaL49wfukOhDSuSuJpzjbwEVobjdsvMqxybhqFnfW8I80fBUcyxNHahdFn9-S6Q6WB7TLyPMSBmqnf074FoYl3JJw31Z7oTt1aeoMr2QjdOxYEhbuoCboXWZFuboOaSCH3ZaAL?purpose=fullsize">
                    <P>price=35000LKR</P>
                   <?php if(isset($_SESSION['cart']['Decoration3'])): ?>
    <a href="decoration.php?toggle=Decoration3" class="btn selected">Selected</a>
<?php else: ?>
    <a href="decoration.php?toggle=Decoration3" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="decoration-card">
                    <img src="https://images.openai.com/static-rsc-4/ktYcXV4sVOKO5Xk-HSML5YIgkcaOLp5m4Emdy6JYgs4i722q1RiFLHJDyq0cyqR2Ff4OBcgzbhrw9GHq65_OQDDG9pJL5zEAiVAv6Ff9lJlsmkQGu__htmolRz2-CIuBG8vr5qZHqUcsZUezhJRwnuT3YgFTHCGNdijisos7zVvO47nA95y0vDSVhybl4PyJ?purpose=fullsize">
                    <P>price=35000LKR</P>
                   <?php if(isset($_SESSION['cart']['Decoration4'])): ?>
    <a href="decoration.php?toggle=Decoration4" class="btn selected">Selected</a>
<?php else: ?>
    <a href="decoration.php?toggle=Decoration4" class="btn">Select</a>
<?php endif; ?>
                </div>
            </div>    
            <h2>Birthday Party Decoration</h2>
            <div class="decoration-container"> 
                <div class="decoration-card">
                    <img src="https://images.openai.com/static-rsc-4/X648PTLuiYJJKfSrG_k99i_YqAMOl6DJtOAiRz_ZbgACNEAaw9GJhS1ln_b6GzU1sDxthW_9A0AVa2Qt1gTXcXrM33FPmzEs5Cc1NXKTTe2tDGidP5jUDZEJnRvmCyF5JUDfvwZkdJRxeUVrOBO4CpLl0YIxBG99FrB72U1RxasA001efFsq-pPj_AE_yVGF?purpose=fullsize">
                    <P>price=10000LKR</P>
                   <?php if(isset($_SESSION['cart']['Decoration5'])): ?>
    <a href="decoration.php?toggle=Decoration5" class="btn selected">Selected</a>
<?php else: ?>
    <a href="decoration.php?toggle=Decoration5" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="decoration-card">
                    <img src="https://images.openai.com/static-rsc-4/d2vgZGhafJH93pgnDFX5djFIL-uVgKwjubz_phB95fDZ6Uiscxds4Z-XQbdMJfc6-Ww5s0dDeGpCGV8burX8UYkCnmhmoPVJ8baVHZt64lDvE-wEUyLT8PjVEsEMbZ1oStGDt0tTPOG_XoA973vjtJnfpQrQLaSR6WI56_sWCeslezmxqV1leUf6t06ro2yd?purpose=fullsize">
                    <P>price=5000LKR</P>
                   <?php if(isset($_SESSION['cart']['Decoration6'])): ?>
    <a href="decoration.php?toggle=Decoration6" class="btn selected">Selected</a>
<?php else: ?>
    <a href="decoration.php?toggle=Decoration6" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="decoration-card">
                    <img src="https://images.openai.com/static-rsc-4/KikDTdkSRKrdgrElPiF_QsuVsHIBmUyOPCXkargL8b6tTjv7nLxdvpPuaF1Uz_2Gfivp31W60LMqcjanTKBv2HS04Z6HHZrFWXDAXdVtgj8M65qrYLnH1kRwXnox39FurCAnLF2p9--lLmMMARVPjR9r7wM0Ta09P5nOkmDAEYgjSZwGl_bypfBAZfdx33VV?purpose=fullsize">
                    <P>price=10000LKR</P>
                   <?php if(isset($_SESSION['cart']['Decoration7'])): ?>
    <a href="decoration.php?toggle=Decoration7" class="btn selected">Selected</a>
<?php else: ?>
    <a href="decoration.php?toggle=Decoration7" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="decoration-card">
                    <img src="https://images.openai.com/static-rsc-4/zwpsSOv2e8vvEZTkXnmYMCeBe1LmDIvw_q7V_5ZRQIxbDitKw4nxNsFP1V-DB8LcMaSL1tdES3k7JHQytI4lX9695MQdwInwtZcehasW7mSgjSHFHdvS5AsBuPHrBs7VPSr0mtaDE_5os8qCYUMIVX7Qe1R449Y1TSmAlHgFGRQhTGHJ6dJqjlztMlbjVl5D?purpose=fullsize">
                    <P>price=15000LKR</P>
                   <?php if(isset($_SESSION['cart']['Decoration8'])): ?>
    <a href="decoration.php?toggle=Decoration8" class="btn selected">Selected</a>
<?php else: ?>
    <a href="decoration.php?toggle=Decoration8" class="btn">Select</a>
<?php endif; ?>
                </div>
           </div>
            <h2>Corporate / Event Hall Decoration</h2>
            <div class="decoration-container">    
                <div class="decoration-card">
                    <img src="https://images.openai.com/static-rsc-4/H-diuD5GP91-9om8Nw66L8EobnEgRed2BoQrGrq0fr7cehYi326rmm6EauyLUXdq5LKUMoTU8d2bOa6e0nGBEqHhxMIEJa1aS7RBNqW3ooamn-zw9TMI-hcEHUH7I9jhzfRBb2KDSByJ720gC24726k82T18Gr-l2kPMB9WGLASjQZG5-nHlvC5OJOyVb7Hw?purpose=fullsize">
                    <P>price=25000LKR</P>
                   <?php if(isset($_SESSION['cart']['Decoration9'])): ?>
    <a href="decoration.php?toggle=Decoration9" class="btn selected">Selected</a>
<?php else: ?>
    <a href="decoration.php?toggle=Decoration9" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="decoration-card">
                    <img src="https://images.openai.com/static-rsc-4/5LFYGdIEy34tGjWIBXki6-23dY5hi3UlMGrL_DCkg2cj7zY0nfxzprHM8CuNOPScQ4tcxvCRqvV8XjSfmnRnZ9pM4F48HGWZpewxfIocexhL2GyxhCtICDpiS4UE_ofjKBErJM6iIhH0Vg7qSfQCzpP5VCnY3tZgMewKsCm5Qe3oeI_2ld-gw1YMo-MWg10C?purpose=fullsize">
                    <P>price=25000LKR</P>
                   <?php if(isset($_SESSION['cart']['Decoration10'])): ?>
    <a href="decoration.php?toggle=Decoration10" class="btn selected">Selected</a>
<?php else: ?>
    <a href="decoration.php?toggle=Decoration10" class="btn">Select</a>
<?php endif; ?>
                </div><div class="decoration-card">
                    <img src="https://images.openai.com/static-rsc-4/93DdcbiG3CVyXks-aFWloqGAelfA3loHXWP-WT4Ppzy5FAlQZ7RGTmWRkl3t1j8Ms82NIdshfvmX2MQ7ggOw7EJ8NjCJb6PZiKsZUguPdza5LpSq5W9U-DSA8Tw3cOBT-mMt228pKynSd03pXZYUlvFPPZDwj4q1kt-Z-fvRuilgBjGwlWntLyu3QavFzE5D?purpose=fullsize">
                    <P>price=25000LKR</P>
                   <?php if(isset($_SESSION['cart']['Decoration11'])): ?>
    <a href="decoration.php?toggle=Decoration11" class="btn selected">Selected</a>
<?php else: ?>
    <a href="decoration.php?toggle=Decoration11" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="decoration-card">
                    <img src="https://images.openai.com/static-rsc-4/dhbNIrs9ZjwUFv3QS6G0wIk3BXfD-ncPSsr_6_rgKWgKU6LRIAe11E5J3oxZZsc91nqqbwNRTbu6iWHiGvZ1MgMPzjM-FSzU_6G0mxALWiiJKKXvbXj-MzIyySuSh6vAVQXboLc4V8TcSPV6u3q7P5OUWVCtF5mBrkB2kdfuVU-ygV50PbZELPiZxGQnojrN?purpose=fullsize">
                    <P>price=25000LKR</P>
                   <?php if(isset($_SESSION['cart']['Decoration12'])): ?>
    <a href="decoration.php?toggle=Decoration12" class="btn selected">Selected</a>
<?php else: ?>
    <a href="decoration.php?toggle=Decoration12" class="btn">Select</a>
<?php endif; ?>
                </div>
            </div>
         </form>
        </section>
</body>
</html>