<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}


$items = [
    "Makeup1" => [
        "image" => "https://images.openai.com/static-rsc-4/WSZwEWgwHEnQi7M4k-iN7waLpx_3x5fqzACPQbh-IEaKRzzfM1MhuZGMSYdDHweu9418r33SOUeEDo7t_EiQkVZvFj5OzoIqSFwuNmcc8FFSiBvPy9SmYAwUd0WmXwDz7euRk18CyNBmOJna2ClX7Tshhmifm779LHEeUbu9GVlQDvHlbD_TS6f9IZK7dH9B?purpose=fullsize",
        "price" => 10000,
        "type" => "service"
    ],
        "Makeup2" => [
        "image" => "https://images.openai.com/static-rsc-4/jFJrNZ-LlzQSa-gSEo1kpxhqr_nEWYFIRHKy2tKOT4l9hqcgT47bcrKM5Yp79sFcycCjwT8XS2FZDbRDlVJ_TBVbLdr_foE2-BExK0l53jo8eSipohWtD7xxu1qpZdu5RX6FWeqWv6AV3F3SW2HAnp8mB_HHbwzWdQpvqZt81M8fySERyOsk_zejdyixLmLm?purpose=fullsize",
         "price"=>10000,
         "type" => "service"
    ],
            "Makeup3" => [
        "image" => "https://images.openai.com/static-rsc-4/XoN0CPCrIBnYZ6-J4J_On0IWeB4RV7YSxuSHDpPGY-7gN0775jvkseWR8urxaXjaoBtIFND9KDu4W8-NFpXH01VEqEK0jv54FWUofDTQBp8mQMD9GKX-boMesbLVYylqkYKpl0KfWkp_SyIK97OvrmMyAkcE943YFrfdnBay-3km5uZVNQDhC-7UP2YResbx?purpose=fullsize",
         "price"=>10000,
         "type" => "service"
    ],
            "Makeup4" => [
        "image" => "https://images.openai.com/static-rsc-4/6-HYPR9DkM3oOVRpeDPIWxnSrUlCCurixOP-sDkSvX5BE5mFryaS7CXM0eWrbNqbvY_BnhElhhrQkoOlVAAv0LG68pZN6bGQ-Jpiev_ub44u3C1W_PTHfXsRSSieHH_xmn1_cy0MypOa8FMv19mCnzxrMDj5g3H1RqZzfi86Q7YvhfaKPm18G_HTdsziZHdx?purpose=fullsize",
         "price"=>10000,
         "type" => "service"
    ],
            "Makeup5" => [
        "image" => "https://images.openai.com/static-rsc-4/6-HYPR9DkM3oOVRpeDPIWxnSrUlCCurixOP-sDkSvX5BE5mFryaS7CXM0eWrbNqbvY_BnhElhhrQkoOlVAAv0LG68pZN6bGQ-Jpiev_ub44u3C1W_PTHfXsRSSieHH_xmn1_cy0MypOa8FMv19mCnzxrMDj5g3H1RqZzfi86Q7YvhfaKPm18G_HTdsziZHdx?purpose=fullsize",
         "price"=>10000,
         "type" => "service"
    ],
            "Makeup6" => [
        "image" => "https://images.openai.com/static-rsc-4/duHsSh8MR5ylnGKq7I0loacLT2TlYR7-OtiNgHZaarXTNzki8660R7SoN_s8SJ085nfxkv16HALBiQ0I_lh6koKYnHNn_JXOc0-xNoqAjEhpJRqOgCkkdSg2tK1Ww9UsF0PGZ1qFT0o9s6fmidl_DR2UJimtXTsjpjomJppaUhycIahrY5rkS0HgsTZMqXIM?purpose=fullsize",
         "price"=>10000,
         "type" => "service"
    ],
            "Makeup7" => [
        "image" => "https://images.openai.com/static-rsc-4/VcaGlLsNRBQ9EHr9G3MRFPl-xiUp2SSAhGcD-NBWTuABbpkzBHGT8MDSv5JeHSp9AAvd_zJBoFMch49OEiPlUp5vy19RO0Y5azz3ZtJBkC_3-Is67KhCfu4KVpEkPGz4_ThMqM0FGt05x6uRkj3VpQL2RFgdms_8zkNihjwr-qUY9uvrdtmGWWXhY3BZK_MK?purpose=fullsize",
         "price"=>10000,
         "type" => "service"
    ],
            "Makeup8" => [
        "image" => "https://images.openai.com/static-rsc-4/ccxApG_oLQ5420w78N8QJVggNZPWea-jDGnUDUXGY5yGHkNTmHEJPfctFeDUMDtX6t7uiqNBVxlke1utqkiSd2bpmpmDGfKhqPvlTNnaq_x0IW8WjOjqdUkib0fL6yfOwK0qlp_Mde0EDDdrlZOmG9hc-eAajXvA_dQLc6zB6Gds6taKxJ2QzlZhnOZHoYZs?purpose=fullsize",
         "price"=>10000,
         "type" => "service"
    ],
            "Makeup9" => [
        "image" =>"https://images.openai.com/static-rsc-4/iSuwCdL3f2YeyBnZUdh0nImlZdICdymtkKSnmrHLSMJtgJMZG78bbRDHnTaBW_4rk-XaNxcEHpfqm63jQbfRsf1zbwFZGvi4bji1RgAmlDd9ZWoP_upCI6WEKPt8PiuyMyXVtxwfcp4xIQh-EwzCNoD4Zxt3FQGV0oRvzcOdmIds_SFxuWvIZrs4P_XPeT7V?purpose=fullsize", 
         "price"=>10000,
         "type" => "service"
    ],
            "Makeup10" => [
        "image" => "https://images.openai.com/static-rsc-4/f16HafkhkdddKmAcNKzsX2fEBvgPt477v9GEE8SlHjpTWRYBUx2NhhqGzBUJx9sGAD9keeawEFTrWYvYf5PbvjAZ5jfxKPGbk9myqoGcbKsU4_wZM3J0td_jC45piRel3NZz2_I-iHgRhLt1bl8kuDcL1Nr1hEd4cPAIuI5ev-jZKtmeS_KXAkRj7pM677IO?purpose=fullsize",
         "price"=>10000,
         "type" => "service"
    ],
            "Makeup11" => [
        "image" =>"https://images.openai.com/static-rsc-4/td2Krt8j4g-Qa3QfoCI6RJ3uvXGL-vVsEFR3e14ocFxY8O0lOAhjleXjE-zZmEMZRHrHDmiQx2ApyyIG7I09JKz7QXe-3zAmYtI2GLJytfeajIBS3BliQVlAV7ntLDmBr3cWTpRhBYtEWRwv66Rmu2S95sD4-TJAhWuNBlskJtp2-HvsWpE80TP6erx1sjdL?purpose=fullsize", 
         "price"=>10000,
         "type" => "service"
    ],
            "Makeup12" => [
        "image" => "https://images.openai.com/static-rsc-4/nnrPvUydtP-2qLC-YbmfQWivj1Gwsf0zXjhM4lCQZQjsZsNjA6cUNxf3IS_heM5NYwM8L5d0Sm_3WqM5MPabjK0NQuUbxWvzVyUPgAmZyoNgrRzpwLbr0EVppv3wIJ0TfEaIsV2bU-gEKX647BuAzrSs93GnWySKQuC5DRpa8ZWjjBMrVZXGwnkS-3N6BHd-?purpose=fullsize",
         "price"=>10000,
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
    <title>makeup items </title>
    <link rel="stylesheet" href="stylesheet19.1.css">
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
    <section class="makeup-page">
        <h1>Select Your makeup items</h1>

        <form>

            <div class="makeup-container">
                <div class="makeup-card">
                    <img src="https://images.openai.com/static-rsc-4/WSZwEWgwHEnQi7M4k-iN7waLpx_3x5fqzACPQbh-IEaKRzzfM1MhuZGMSYdDHweu9418r33SOUeEDo7t_EiQkVZvFj5OzoIqSFwuNmcc8FFSiBvPy9SmYAwUd0WmXwDz7euRk18CyNBmOJna2ClX7Tshhmifm779LHEeUbu9GVlQDvHlbD_TS6f9IZK7dH9B?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Makeup1'])): ?>
    <a href="makeup.php?toggle=Makeup1" class="btn selected">Selected</a>
<?php else: ?>
    <a href="makeup.php?toggle=Makeup1" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="makeup-card">
                    <img src="https://images.openai.com/static-rsc-4/jFJrNZ-LlzQSa-gSEo1kpxhqr_nEWYFIRHKy2tKOT4l9hqcgT47bcrKM5Yp79sFcycCjwT8XS2FZDbRDlVJ_TBVbLdr_foE2-BExK0l53jo8eSipohWtD7xxu1qpZdu5RX6FWeqWv6AV3F3SW2HAnp8mB_HHbwzWdQpvqZt81M8fySERyOsk_zejdyixLmLm?purpose=fullsize">
                    <p>price=10000LKR</p>
                    <?php if(isset($_SESSION['cart']['Makeup2'])): ?>
    <a href="makeup.php?toggle=Makeup2" class="btn selected">Selected</a>
<?php else: ?>
    <a href="makeup.php?toggle=Makeup2" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="makeup-card">
                    <img src="https://images.openai.com/static-rsc-4/XoN0CPCrIBnYZ6-J4J_On0IWeB4RV7YSxuSHDpPGY-7gN0775jvkseWR8urxaXjaoBtIFND9KDu4W8-NFpXH01VEqEK0jv54FWUofDTQBp8mQMD9GKX-boMesbLVYylqkYKpl0KfWkp_SyIK97OvrmMyAkcE943YFrfdnBay-3km5uZVNQDhC-7UP2YResbx?purpose=fullsize">
                    <p>price=10000LKR</p>
                    <?php if(isset($_SESSION['cart']['Makeup3'])): ?>
    <a href="makeup.php?toggle=Makeup3" class="btn selected">Selected</a>
<?php else: ?>
    <a href="makeup.php?toggle=Makeup3" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="makeup-card">
                    <img src="https://images.openai.com/static-rsc-4/GUOUeXbt5r5WbVq5dAlwxVHlom4jptFgGvRuwBsJhBxScojDwzOvAH31K-qKxCPR5YzWxxjLoR0qF5rq6DGUm_G8TnvFyTy6om9lk_FJcVUPZu_1u9Ea8YUKo3yW07s0PURtedj5H0lpFrwHgk3BHe6-W-dZ5t07WftvTCdR--6sAfpEaf9FJsp-JJCGuG0j?purpose=fullsize">
                    <p>price=10000LKR</p>
                    <?php if(isset($_SESSION['cart']['Makeup4'])): ?>
    <a href="makeup.php?toggle=Makeup4" class="btn selected">Selected</a>
<?php else: ?>
    <a href="makeup.php?toggle=Makeup4" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="makeup-card">
                    <img src="https://images.openai.com/static-rsc-4/6-HYPR9DkM3oOVRpeDPIWxnSrUlCCurixOP-sDkSvX5BE5mFryaS7CXM0eWrbNqbvY_BnhElhhrQkoOlVAAv0LG68pZN6bGQ-Jpiev_ub44u3C1W_PTHfXsRSSieHH_xmn1_cy0MypOa8FMv19mCnzxrMDj5g3H1RqZzfi86Q7YvhfaKPm18G_HTdsziZHdx?purpose=fullsize">
                    <p>price=10000LKR</p>
                    <?php if(isset($_SESSION['cart']['Makeup5'])): ?>
    <a href="makeup.php?toggle=Makeup5" class="btn selected">Selected</a>
<?php else: ?>
    <a href="makeup.php?toggle=Makeup5" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="makeup-card">
                    <img src="https://images.openai.com/static-rsc-4/duHsSh8MR5ylnGKq7I0loacLT2TlYR7-OtiNgHZaarXTNzki8660R7SoN_s8SJ085nfxkv16HALBiQ0I_lh6koKYnHNn_JXOc0-xNoqAjEhpJRqOgCkkdSg2tK1Ww9UsF0PGZ1qFT0o9s6fmidl_DR2UJimtXTsjpjomJppaUhycIahrY5rkS0HgsTZMqXIM?purpose=fullsize">
                    <p>price=10000LKR</p>
                    <?php if(isset($_SESSION['cart']['Makeup6'])): ?>
    <a href="makeup.php?toggle=Makeup6" class="btn selected">Selected</a>
<?php else: ?>
    <a href="makeup.php?toggle=Makeup6" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="makeup-card">
                    <img src="https://images.openai.com/static-rsc-4/VcaGlLsNRBQ9EHr9G3MRFPl-xiUp2SSAhGcD-NBWTuABbpkzBHGT8MDSv5JeHSp9AAvd_zJBoFMch49OEiPlUp5vy19RO0Y5azz3ZtJBkC_3-Is67KhCfu4KVpEkPGz4_ThMqM0FGt05x6uRkj3VpQL2RFgdms_8zkNihjwr-qUY9uvrdtmGWWXhY3BZK_MK?purpose=fullsize">
                   <p>price=10000LKR</p>
                    <?php if(isset($_SESSION['cart']['Makeup7'])): ?>
    <a href="makeup.php?toggle=Makeup7" class="btn selected">Selected</a>
<?php else: ?>
    <a href="makeup.php?toggle=Makeup7" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="makeup-card">
                    <img src="https://images.openai.com/static-rsc-4/ccxApG_oLQ5420w78N8QJVggNZPWea-jDGnUDUXGY5yGHkNTmHEJPfctFeDUMDtX6t7uiqNBVxlke1utqkiSd2bpmpmDGfKhqPvlTNnaq_x0IW8WjOjqdUkib0fL6yfOwK0qlp_Mde0EDDdrlZOmG9hc-eAajXvA_dQLc6zB6Gds6taKxJ2QzlZhnOZHoYZs?purpose=fullsize">
                   <p>price=10000LKR</p>
                    <?php if(isset($_SESSION['cart']['Makeup8'])): ?>
    <a href="makeup.php?toggle=Makeup8" class="btn selected">Selected</a>
<?php else: ?>
    <a href="makeup.php?toggle=Makeup8" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="makeup-card">
                    <img src="https://images.openai.com/static-rsc-4/iSuwCdL3f2YeyBnZUdh0nImlZdICdymtkKSnmrHLSMJtgJMZG78bbRDHnTaBW_4rk-XaNxcEHpfqm63jQbfRsf1zbwFZGvi4bji1RgAmlDd9ZWoP_upCI6WEKPt8PiuyMyXVtxwfcp4xIQh-EwzCNoD4Zxt3FQGV0oRvzcOdmIds_SFxuWvIZrs4P_XPeT7V?purpose=fullsize">
                   <p>price=10000LKR</p>
                    <?php if(isset($_SESSION['cart']['Makeup9'])): ?>
    <a href="makeup.php?toggle=Makeup9" class="btn selected">Selected</a>
<?php else: ?>
    <a href="makeup.php?toggle=Makeup9" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="makeup-card">
                    <img src="https://images.openai.com/static-rsc-4/f16HafkhkdddKmAcNKzsX2fEBvgPt477v9GEE8SlHjpTWRYBUx2NhhqGzBUJx9sGAD9keeawEFTrWYvYf5PbvjAZ5jfxKPGbk9myqoGcbKsU4_wZM3J0td_jC45piRel3NZz2_I-iHgRhLt1bl8kuDcL1Nr1hEd4cPAIuI5ev-jZKtmeS_KXAkRj7pM677IO?purpose=fullsize">
                   <p>price=10000LKR</p>
                    <?php if(isset($_SESSION['cart']['Makeup10'])): ?>
    <a href="makeup.php?toggle=Makeup10" class="btn selected">Selected</a>
<?php else: ?>
    <a href="makeup.php?toggle=Makeup10" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="makeup-card">
                    <img src="https://images.openai.com/static-rsc-4/td2Krt8j4g-Qa3QfoCI6RJ3uvXGL-vVsEFR3e14ocFxY8O0lOAhjleXjE-zZmEMZRHrHDmiQx2ApyyIG7I09JKz7QXe-3zAmYtI2GLJytfeajIBS3BliQVlAV7ntLDmBr3cWTpRhBYtEWRwv66Rmu2S95sD4-TJAhWuNBlskJtp2-HvsWpE80TP6erx1sjdL?purpose=fullsize">
                   <p>price=10000LKR</p>
                    <?php if(isset($_SESSION['cart']['Makeup11'])): ?>
    <a href="makeup.php?toggle=Makeup11" class="btn selected">Selected</a>
<?php else: ?>
    <a href="makeup.php?toggle=Makeup11" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="makeup-card">
                    <img src="https://images.openai.com/static-rsc-4/nnrPvUydtP-2qLC-YbmfQWivj1Gwsf0zXjhM4lCQZQjsZsNjA6cUNxf3IS_heM5NYwM8L5d0Sm_3WqM5MPabjK0NQuUbxWvzVyUPgAmZyoNgrRzpwLbr0EVppv3wIJ0TfEaIsV2bU-gEKX647BuAzrSs93GnWySKQuC5DRpa8ZWjjBMrVZXGwnkS-3N6BHd-?purpose=fullsize">
                   <p>price=10000LKR</p>
                    <?php if(isset($_SESSION['cart']['Makeup12'])): ?>
    <a href="makeup.php?toggle=Makeup12" class="btn selected">Selected</a>
<?php else: ?>
    <a href="makeup.php?toggle=Makeup12" class="btn">Select</a>
<?php endif; ?>
                </div>
            </div>
        </form>
    </section>
</body>
</html>