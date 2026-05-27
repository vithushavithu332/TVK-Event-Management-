
<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
$items = [
    "Catering1" => [
        "image" =>"https://images.openai.com/static-rsc-4/vMloi696Ofz6VumIzjPdbLKtSW6bx8ES5Ey3TB_5pGNqoIDE8cJx9C4dYeFNv89Gm5J18dK0Lx6Che_beFWV7zo2ssdbhT4FfyYfcYca6MNEF6hcZ0-IPe38p4wquX02sqBGlrK22AV3ML1iNSHN8OwUgDHuzrbVpKMjny5_8YGGqyAwRPV0LqMtpizWUlTK?purpose=fullsize",
        "price" =>3000,
         "type" => "service"
    ], 
        "Catering2" => [
        "image" =>"https://images.openai.com/static-rsc-4/af_g6GuzoWvCP01qp9ZaMxQG3VWFZGxT7v52uTAHd7B7C1CGB9t9VEgiFOqJh_pUPJsoRCKyrGryYkcnBQeS2vbFVzJYRbD5aXZ9mqbHWhJyD6G0cJQcd3h1ZThe8SERfVEADZhLTvEZ-VKV6N0wBnOxF6qxqqv2ah2ZNqJ9QoQLVIFfbQ2uCBId1JqVSiz8?purpose=fullsize",
        "price" =>3000,
         "type" => "service"
    ], 
        "Catering3" => [
        "image" =>"https://images.openai.com/static-rsc-4/0wg8GKdkfqxvtWjc-qh1hGtjFOHW24__Laxh7eqhdsr_Dn4QrrAoqLSbaG8Ynjq9SyEmxoLLWqMyIPrN8PRnPN97Dq3IdhRO71pMQH2QNQQp3dd77jiedXDK2lECq9AYyAvglX-4Rgu7byxkRxeRQ8qsmwR3mSVDqSdBSZDI-JXhKj41NlzcoFsizqQ3sxir?purpose=fullsize",
        "price" =>3000,
         "type" => "service"
    ], 
        "Catering4" => [
        "image" =>"https://images.openai.com/static-rsc-4/TL-ksKLw-gNt4yyUou4tCv9Ko-Oqgasb4aSIL-cjAnvzUTJB4gzt7IH5nQXXE0I48BBqXjup_fNlEKIzhb_vMImuJBDSIRlrJq19Toa9Lb-WBpgZrtgL4cmn8urxr6wlF0sHadRX7GDCLY92KZpWe9xx4_BM2IFCTr9CA1KxdIbE-Q28ORT7z520DUMs78Kd?purpose=fullsize",
        "price" =>3000,
         "type" => "service"
    ], 
        "Catering5" => [
        "image" =>"https://images.openai.com/static-rsc-4/Pt83hQDJ5LBaHVVcezxyXaWAg8LIhPpGkCmnTIb2IBpkl-CasBCnNeZaxzPT6vdaT56_ByUdNJRElTdsNo2Hki4u0jKtZLaCT5Y2JgIowL20ee8a04ODpSZUhejxr_LO46lEAcyrrN7Xb9wAftGEyKA_DQwabtHi7fTy1_KmeQxULINMd0bUJvH7uYEZV4Gf?purpose=fullsize",
        "price" =>3000,
         "type" => "service"
    ], 
        "Catering6" => [
        "image" =>"https://images.openai.com/static-rsc-4/5S5S6emB7qAkb5RihJbS9h51QxEi3co1Ft8bklmg_g72cDO64tsHzVIx1x280AGPfxDET7-nKS13q2ZhoW9P9AEAuyPD5P6Ok6GX6RTFzLRAQqegg4mScu3XT8aZMmaXDizQFr60bGm3qwfahnUBfopcNTxFNYTjFkVbP6bpqAT-MHpKPNPBnLvoW7zYZ0aI?purpose=fullsize",
        "price" =>3000,
         "type" => "service"
    ], 
        "Catering7" => [
        "image" =>"https://images.openai.com/static-rsc-4/SwNI3ww1rzos6LHztm6VPWm-TQS0dIfave9WR8jJMiB9GgKLorWbTXHeFxMVzh_qkMFnQXhj_lzf7TsyPbrMexCEHMBt_l3RK2Mo4LQoAk4vYZEmkGMlqsqRdEfotKIXVHqBUiquE8xW5GZ_8nyjKHSNC9IAwz4T43isQPFqiFi81Pg9vjnxSZb9JFgxTf4d?purpose=fullsize",
        "price" =>3000,
         "type" => "service"
    ], 
        "Catering8" => [
        "image" =>"https://images.openai.com/static-rsc-4/aoZdAgfqrg9K9t5DxjmQx62JNmwq701lcqLKmL6BStdgcs-3n_uIkrWGsHSvjiuxz3MGdjHdYI_0OTfZC7xpa1M-PV_DgZofbOzd54fAmgWxmtJnqV5o34wv4v8hXPSDET9odeMiOLvt-0_2kJfz94Kica3DXSq7iSKcxt9oUoN6d0Qu5Vz9shkZzWhC0R_p?purpose=fullsize",
        "price" =>3000,
         "type" => "service"
    ], 
        "Catering9" => [
        "image" =>"https://images.openai.com/static-rsc-4/Aqg1BcPiG23P_txw2StbVpESp8MTFoQt4i1q6pzW8GUIR_ZSJ6d_qtWXHNjdCucgGYr2RsC1IcIOaS1tbS1Jj4xxGZ6PAb5GgCMuMbVH6ER3McISy2fKAsrxgSWN0RQqa2QDHaoMn7RNc8XWM7FOwEA729k3qqlHvjf6o20Gi5d2mMGpZ_Y1R49LlwA6Rtth?purpose=fullsize",
        "price" =>3000,
         "type" => "service"
    ], 
        "Catering10" => [
        "image" =>"https://images.openai.com/static-rsc-4/OS8rDUUIjZzdYTZjGyOnojK_fM5e6oSYYoQHC6_j8MjhWOsUARdsX8mU4JO_FbkqXrBnuCGSBTDQPO7-UVN3IlXL5ZLQ90u1nZgI4xv5-M90C4mPI5uFIBHikzkJIF3QwZZY5lYPJcYnNPoyXBPXVBc6aK_H7Uvgw9lAau5BxO33WEK8qlk1wpmyUcQAucw_?purpose=fullsize",
        "price" =>3000,
         "type" => "service"
    ], 
        "Catering11" => [
        "image" =>"https://images.openai.com/static-rsc-4/ifNJpT1mln3QIbjO4x9OanYqkYLXiDv-mYJXIqHBfVm8qofjVAyYKfn3TZ69XM2Yofm3RAgkZ88EBCvAWDxb2AFGM0CuddanQ1ASaVSeHRmeZyZMuRuSJx38NdW8NmlXL6K1Hk7NrRo3Ou-KaCRrSEuulBPgGGq8YqUvoDOKewXHvtdV0X7HrKJ1mcb-9IQ2?purpose=fullsize",
        "price" =>3000,
         "type" => "service"
    ], 
        "Catering12" => [
        "image" =>"https://images.openai.com/static-rsc-4/mI2vPQVRXlZcYBheWOCY7nwHt2D9AP9s88IEmH8JzGfAxlYf60PHrSPw63rbGKtQGHaU5B_aRlWv46thBFsTK1LCWV-oaWVBVUGZW2GVfi6_SVLPfTCMHHTCZPqpCvkQ68mLuC-hXwLLeYl5H5I_3IOZhFshfjt7LHKoWv1BMmkJ-Qnq4f9ZRvnZuz8cu1XH?purpose=fullsize",
        "price" =>3000,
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
    <title>cateringitems </title>
    <link rel="stylesheet" href="stylesheet14.1.css">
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
    <section class="catering-page">
    
        <h1>Select Your catering items</h1>

        <form>

            <div class="catering-container">
                <div class="catering-card">
                    <img src="https://images.openai.com/static-rsc-4/vMloi696Ofz6VumIzjPdbLKtSW6bx8ES5Ey3TB_5pGNqoIDE8cJx9C4dYeFNv89Gm5J18dK0Lx6Che_beFWV7zo2ssdbhT4FfyYfcYca6MNEF6hcZ0-IPe38p4wquX02sqBGlrK22AV3ML1iNSHN8OwUgDHuzrbVpKMjny5_8YGGqyAwRPV0LqMtpizWUlTK?purpose=fullsize">
                    <p>price=3000LKR</p>
                   <?php if(isset($_SESSION['cart']['Catering1'])): ?>
    <a href="catering.php?toggle=Catering1" class="btn selected">Selected</a>
<?php else: ?>
    <a href="catering.php?toggle=Catering1" class="btn">Select</a>
<?php endif; ?>
                </div>
 
                <div class="catering-card">
                    <img src="https://images.openai.com/static-rsc-4/af_g6GuzoWvCP01qp9ZaMxQG3VWFZGxT7v52uTAHd7B7C1CGB9t9VEgiFOqJh_pUPJsoRCKyrGryYkcnBQeS2vbFVzJYRbD5aXZ9mqbHWhJyD6G0cJQcd3h1ZThe8SERfVEADZhLTvEZ-VKV6N0wBnOxF6qxqqv2ah2ZNqJ9QoQLVIFfbQ2uCBId1JqVSiz8?purpose=fullsize">
                    <p>price=3000LKR</p>
                   <?php if(isset($_SESSION['cart']['Catering2'])): ?>
    <a href="catering.php?toggle=Catering2" class="btn selected">Selected</a>
<?php else: ?>
    <a href="catering.php?toggle=Catering2" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="catering-card">
                    <img src="https://images.openai.com/static-rsc-4/0wg8GKdkfqxvtWjc-qh1hGtjFOHW24__Laxh7eqhdsr_Dn4QrrAoqLSbaG8Ynjq9SyEmxoLLWqMyIPrN8PRnPN97Dq3IdhRO71pMQH2QNQQp3dd77jiedXDK2lECq9AYyAvglX-4Rgu7byxkRxeRQ8qsmwR3mSVDqSdBSZDI-JXhKj41NlzcoFsizqQ3sxir?purpose=fullsize">
                    <p>price=3000LKR</p>
                   <?php if(isset($_SESSION['cart']['Catering3'])): ?>
    <a href="catering.php?toggle=Catering3" class="btn selected">Selected</a>
<?php else: ?>
    <a href="catering.php?toggle=Catering3" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="catering-card">
                    <img src="https://images.openai.com/static-rsc-4/TL-ksKLw-gNt4yyUou4tCv9Ko-Oqgasb4aSIL-cjAnvzUTJB4gzt7IH5nQXXE0I48BBqXjup_fNlEKIzhb_vMImuJBDSIRlrJq19Toa9Lb-WBpgZrtgL4cmn8urxr6wlF0sHadRX7GDCLY92KZpWe9xx4_BM2IFCTr9CA1KxdIbE-Q28ORT7z520DUMs78Kd?purpose=fullsize">
                    <p>price=3000LKR</p>
                   <?php if(isset($_SESSION['cart']['Catering4'])): ?>
    <a href="catering.php?toggle=Catering5" class="btn selected">Selected</a>
<?php else: ?>
    <a href="catering.php?toggle=Catering5" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="catering-card">
                    <img src="https://images.openai.com/static-rsc-4/Pt83hQDJ5LBaHVVcezxyXaWAg8LIhPpGkCmnTIb2IBpkl-CasBCnNeZaxzPT6vdaT56_ByUdNJRElTdsNo2Hki4u0jKtZLaCT5Y2JgIowL20ee8a04ODpSZUhejxr_LO46lEAcyrrN7Xb9wAftGEyKA_DQwabtHi7fTy1_KmeQxULINMd0bUJvH7uYEZV4Gf?purpose=fullsize">
                    <p>price=3000LKR</p>
                   <?php if(isset($_SESSION['cart']['Catering5'])): ?>
    <a href="catering.php?toggle=Catering5" class="btn selected">Selected</a>
<?php else: ?>
    <a href="catering.php?toggle=Catering5" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="catering-card">
                    <img src="https://images.openai.com/static-rsc-4/5S5S6emB7qAkb5RihJbS9h51QxEi3co1Ft8bklmg_g72cDO64tsHzVIx1x280AGPfxDET7-nKS13q2ZhoW9P9AEAuyPD5P6Ok6GX6RTFzLRAQqegg4mScu3XT8aZMmaXDizQFr60bGm3qwfahnUBfopcNTxFNYTjFkVbP6bpqAT-MHpKPNPBnLvoW7zYZ0aI?purpose=fullsize">
                    <p>price=3000LKR</p>
                    <?php if(isset($_SESSION['cart']['Catering6'])): ?>
    <a href="catering.php?toggle=Catering6" class="btn selected">Selected</a>
<?php else: ?>
    <a href="catering.php?toggle=Catering6" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="catering-card">
                    <img src="https://images.openai.com/static-rsc-4/SwNI3ww1rzos6LHztm6VPWm-TQS0dIfave9WR8jJMiB9GgKLorWbTXHeFxMVzh_qkMFnQXhj_lzf7TsyPbrMexCEHMBt_l3RK2Mo4LQoAk4vYZEmkGMlqsqRdEfotKIXVHqBUiquE8xW5GZ_8nyjKHSNC9IAwz4T43isQPFqiFi81Pg9vjnxSZb9JFgxTf4d?purpose=fullsize">
                    <p>price=3000LKR</p>
                   <?php if(isset($_SESSION['cart']['Catering7'])): ?>
    <a href="catering.php?toggle=Catering7" class="btn selected">Selected</a>
<?php else: ?>
    <a href="catering.php?toggle=Catering7" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="catering-card">
                    <img src="https://images.openai.com/static-rsc-4/aoZdAgfqrg9K9t5DxjmQx62JNmwq701lcqLKmL6BStdgcs-3n_uIkrWGsHSvjiuxz3MGdjHdYI_0OTfZC7xpa1M-PV_DgZofbOzd54fAmgWxmtJnqV5o34wv4v8hXPSDET9odeMiOLvt-0_2kJfz94Kica3DXSq7iSKcxt9oUoN6d0Qu5Vz9shkZzWhC0R_p?purpose=fullsize">
                   <p>price=3000LKR</p>
                   <?php if(isset($_SESSION['cart']['Catering8'])): ?>
    <a href="catering.php?toggle=Catering8" class="btn selected">Selected</a>
<?php else: ?>
    <a href="catering.php?toggle=Catering8" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="catering-card">
                    <img src="https://images.openai.com/static-rsc-4/Aqg1BcPiG23P_txw2StbVpESp8MTFoQt4i1q6pzW8GUIR_ZSJ6d_qtWXHNjdCucgGYr2RsC1IcIOaS1tbS1Jj4xxGZ6PAb5GgCMuMbVH6ER3McISy2fKAsrxgSWN0RQqa2QDHaoMn7RNc8XWM7FOwEA729k3qqlHvjf6o20Gi5d2mMGpZ_Y1R49LlwA6Rtth?purpose=fullsize">
                    <p>price=3000LKR</p>
                   <?php if(isset($_SESSION['cart']['Catering9'])): ?>
    <a href="catering.php?toggle=Catering9" class="btn selected">Selected</a>
<?php else: ?>
    <a href="catering.php?toggle=Catering9" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="catering-card">
                    <img src="https://images.openai.com/static-rsc-4/OS8rDUUIjZzdYTZjGyOnojK_fM5e6oSYYoQHC6_j8MjhWOsUARdsX8mU4JO_FbkqXrBnuCGSBTDQPO7-UVN3IlXL5ZLQ90u1nZgI4xv5-M90C4mPI5uFIBHikzkJIF3QwZZY5lYPJcYnNPoyXBPXVBc6aK_H7Uvgw9lAau5BxO33WEK8qlk1wpmyUcQAucw_?purpose=fullsize">
                    <p>price=3000LKR</p>
                   <?php if(isset($_SESSION['cart']['Catering10'])): ?>
    <a href="catering.php?toggle=Catering10" class="btn selected">Selected</a>
<?php else: ?>
    <a href="catering.php?toggle=Catering10" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="catering-card">
                    <img src="https://images.openai.com/static-rsc-4/ifNJpT1mln3QIbjO4x9OanYqkYLXiDv-mYJXIqHBfVm8qofjVAyYKfn3TZ69XM2Yofm3RAgkZ88EBCvAWDxb2AFGM0CuddanQ1ASaVSeHRmeZyZMuRuSJx38NdW8NmlXL6K1Hk7NrRo3Ou-KaCRrSEuulBPgGGq8YqUvoDOKewXHvtdV0X7HrKJ1mcb-9IQ2?purpose=fullsize">
                    <p>price=3000LKR</p>
                   <?php if(isset($_SESSION['cart']['Catering11'])): ?>
    <a href="catering.php?toggle=Catering11" class="btn selected">Selected</a>
<?php else: ?>
    <a href="catering.php?toggle=Catering11" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="catering-card">
                    <img src="https://images.openai.com/static-rsc-4/mI2vPQVRXlZcYBheWOCY7nwHt2D9AP9s88IEmH8JzGfAxlYf60PHrSPw63rbGKtQGHaU5B_aRlWv46thBFsTK1LCWV-oaWVBVUGZW2GVfi6_SVLPfTCMHHTCZPqpCvkQ68mLuC-hXwLLeYl5H5I_3IOZhFshfjt7LHKoWv1BMmkJ-Qnq4f9ZRvnZuz8cu1XH?purpose=fullsize">
                    <p>price=3000LKR</p>
                     <?php if(isset($_SESSION['cart']['Catering12'])): ?>
    <a href="catering.php?toggle=Catering12" class="btn selected">Selected</a>
<?php else: ?>
    <a href="catering.php?toggle=Catering12" class="btn">Select</a>
<?php endif; ?>
                </div>
            </div>
        </form>
    </section>
</body>
</html>