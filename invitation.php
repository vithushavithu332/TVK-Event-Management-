<?php
session_start();

// create cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
$items = [
    "Invitation1" => [
        "image" =>"https://images.openai.com/static-rsc-4/vSCoPuKStH9AxvOqA_1ZhGxeMkBJ8zw__Foj0dJch9lK0WR37DEThNCvtuY3GjeDt6Qg5XuFbu1857b4o84X79yow12KQ8mCeIsjVwuS0rnn87oPv3CX9ycXSjDS96y8Gwnx-mtQFRRcgWM62W593ZiuX9XL-Lpj1dRcQVUfWfn_Juqj5W_YVre5Crg3JTDT?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Invitation2" => [
        "image" =>"https://images.openai.com/static-rsc-4/pOes8yDpD6CaGpYeCWRdpod3GxXn6PGjtjEETxDh5qhcJDT9tngntaV5vKWQhFD32fmu2Ws_1nrNGBMCpbsbptZeiPSIIAOEJTkn-W9l02vU1vnavtJBPCIXJWGoOq067o8YA9qnhUF_P-c4pdPwzPe28nKt_x8XZJaWtMog-DFkt_4BxH3WXSBDifPJ2wOk?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Invitation3" => [
        "image" =>"https://images.openai.com/static-rsc-4/IWlcpwnewVKkssveGmOezGVb-jWmoXPNrUgyjCiUzqRyddR3d-vOenij35fPrZS0o_R0oMHCsJhUz_BePLKONDGZesjhkgrq5VgV14bfYtBpFpnF5nivyy1Pyu8h5vRNajCV49cSzEoOCrW6dssVCUIaEs2tFNmKo2lc1_Qgma5XAuC0jkD_yAq19M-5higf?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Invitation4" => [
        "image" =>"https://images.openai.com/static-rsc-4/DORmqBD_qRH2Ww74rRcLR923424txAbbK0pJDyT5WEwDfYR9wU5xvQdRgyMJfiyvuXaA44NNR2VKUadLA7gOeFyyDVNkg4utfcrJyCtVdFV7M_bQdHxDbbUPczBLUQ7qAHXnPsyL8p0VIqDKIHN_63_MXly90K66C0cgax__5UCbMbVQdbQxC3250kQn8Nwz?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Invitation5" => [
        "image" =>"https://images.openai.com/static-rsc-4/x62FMp-uQQtsqIfibDWRqg3MhcEWKQ7_ete1O6NVfPo3ajlkF-HqvskKlopA7uIcw_2j9yw3yRbswLaq6v32ExqGpAE064CcANhyThZwj-XOHc5N-bRVT7-7sLO3BSaG9gtA6jrXwVQVFcAHy078XlSQ870G1eR9N3upCXNbvQzOA8D8TZT5to7SNkZabvYk?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Invitation6" => [
        "image" =>"https://images.openai.com/static-rsc-4/R9VlJtXnkxYGBgAz5EhdZMuWd01ao-PviyLjrUJhzzDQtaB94re-h_a3BJ_2Q8W_RW_2ukFHGW1J-gjwWRy-ntJ06Kw6Ic0znEgYgPWACbJ9Dn3bhHAWfZQIDUPUI5ty7y3KwHG6RmjejkEW4_mxi8GgIfcUxLNeMqy_92-hbcDxStgaN_OJe133TwpbvVTN?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Invitation7" => [
        "image" =>"https://images.openai.com/static-rsc-4/GhpsNRpbiWciuEXs7ZS9MpCjsnujBb-kL0DkuPz7z5toJda-Ukm21I3tC5kPsJtRVGnmb1xZIBOl0PuO4l3U27hJ-dnDvh7JNnzDimcG0QyEHjHTvS_997WnNX09Cz73mOlhTjkbFPlHIZLwWu2zWeUrmnioJf9uQ0U0_zoOYzYIWQ4GFhTdo_T5CzUeI31c?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Invitation8" => [
        "image" =>"https://images.openai.com/static-rsc-4/2nerBh3cr7qz8ahr6uGf3Y0jnd_FR4LtY7uwfeRkV-caHF_pW6qz1-TIw7DwpDwQSDEx7dh_zfI2i2hfBA2RwdctYCdVvgga72mjuLIizvyaW9PD77GtDoiHZZBxjmPDQAhnpRwZHtPxBEZqU60hTJCngS3Dnp76d5CHpUHV0QW1g1wlHRKnEUQX9VLKNEXK?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Invitation9" => [
        "image" =>"https://images.openai.com/static-rsc-4/LccRWuU9tU7vCEuNb-8fCgkA6dXaNFZBqsbh859O9me9klkuMkdstJhgmk3s9euc1Ldqps7mE7z4bFacmyzPdwjFVMz_yomCmXMI-d9UcXB9WvZRu2-HrrDW63w8J2GEkb_zkuohb_Jyc3fDGDGMpG2SDKdUzT09Z4YhKtJL1Sgeh4F2sl8jPGRS_IHVRk1K?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Invitation10" => [
        "image" =>"https://images.openai.com/static-rsc-4/3ju7rFY6XhBhR-owiuCKpRXjheQvT3RvaaKEe3cFqI5Ml5Bx_Rzzn1IYFD64eOqpB1rH1LhdX5eaQHpsjBbroFB2PZ6KcCuQJc8_9BK9PzdTzexzWJTUKracO5cLIFhrYvAxINdF9hcQQqeN7NK9X-n43OmxC7y0HJ-W3T435VXHxOqByU5JFqaxav5nklAt?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Invitation11" => [
        "image" =>"https://images.openai.com/static-rsc-4/4waH-VHsdczCnk1juUFARg1SVBFeBuhcxyBTJ3z7fOip8AU-FoUThYMEO4z1d6ogeAsjKp8-DoFtX1cZMLhZT6u9evrQmEw8qIpfrW8g3urPhnSMfAjdyDLIKjp2UKok43YbYgTt4fziS9PlJ_bx0z-zkhBpKql2Mms5IBwYNrW_vLlFx203ap0PvrsEjQeV?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Invitation12" => [
        "image" =>"https://images.openai.com/static-rsc-4/9NS6kSgR8OY_9jRq2mCesSpQacKw9Qxk0wc87ab4cX1qExJXdGYDWQiSpGNUo3FWEJuwPWEGv5hdFmMRl-xHo7-npp-0_G0akaV2BFr8AEltpnHG9ee3i5NjZFR1T4z0hci0jndyTvXANwbaDC-XokSzVxD-Yha8wEZqWu51Vrhj5p7-Wdu0OcxkKdTvYmEW?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Invitation13" => [
        "image" =>"https://images.openai.com/static-rsc-4/OzvmpfViiCJZBDygz4xS0WRdsVqMuQdAl5_V09znaGbkDgElES0z-D5rZ2sUbvF9NPmNKRA7rqKun89vwosVuekxtMPLnGafSVlW9FolzIYn6zixDOW99lfqm2eT9wyaeiABISMYfdFP8j9Xia5ilBZ3pBgf9DSI8RfwAdoxyJr8Coi5p8KhMZuQ1NvsrpOr?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Invitation14" => [
        "image" =>"https://images.openai.com/static-rsc-4/gqzJ660zjOixknKaxhoAlZdK8tmDKWeW7t1TzF8KdEQRg6O967DM6uImB24OfnInjo03kJr-RNE153G6IhkSsLoP1ca_8OvZW7twjYGrMOsRlXGE7mNRaZIKeh-IgpJcgfj7Y0CGLhjk48zvRXjnI-xPTJwxkPeFc-IiJsZsMoCzYyGthTpYGN-AQVtUJQ-y?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Invitation15" => [
        "image" =>"https://images.openai.com/static-rsc-4/O-uwcJe1avWjFPJdB1VHoYSbU9jkEotsjM6YWFWcpm6_j8OUBCxGXSQjlzJfd-rRP6gaz7K2JNfmazGowClt-Dr03HnyJbamIQEPj-qwz_NiT0sm2DLFuKYfRHvo5we0OvP6qdF0lgFFAL0z8UmqslXOcix2jALugnTW85EiW7zd1n2zYp5tRdWmopb7ecaW?purpose=fullsize",
        "price" =>10000,
        "type" => "service"
    ], 
    "Invitation16" => [
        "image" =>"https://images.openai.com/static-rsc-4/Ouvk2qgh3G4PmeLZf8ddoFw8kPc5JoLsrfiHZj_rtsfIrwtGGu6BH4ACllI1OeOGrwwqEkwTm6qkDdlcuWgXrtJ2Lmlu5sstfXLfIewsU3RIPS_widahRXXbCeqjg0WlbkZo00TZh36lFZTTFswNmDJ0AnQJwqjEAcfrpcSrqKGsxJE9gzk2HKDadm2MyCBw?purpose=fullsize",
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
    <title>invitation items </title>
    <link rel="stylesheet" href="stylesheet18.1.css">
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
    <section class="invitation-page">
        <h1>Select Your invitation items</h1>

        <form>

            <div class="invitation-container">
                <div class="invitation-card">
                    <img src="https://images.openai.com/static-rsc-4/vSCoPuKStH9AxvOqA_1ZhGxeMkBJ8zw__Foj0dJch9lK0WR37DEThNCvtuY3GjeDt6Qg5XuFbu1857b4o84X79yow12KQ8mCeIsjVwuS0rnn87oPv3CX9ycXSjDS96y8Gwnx-mtQFRRcgWM62W593ZiuX9XL-Lpj1dRcQVUfWfn_Juqj5W_YVre5Crg3JTDT?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Invitation1'])): ?>
    <a href="invitation.php?toggle=Invitation1" class="btn selected">Selected</a>
<?php else: ?>
    <a href="invitation.php?toggle=Invitation1" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="invitation-card">
                    <img src="https://images.openai.com/static-rsc-4/pOes8yDpD6CaGpYeCWRdpod3GxXn6PGjtjEETxDh5qhcJDT9tngntaV5vKWQhFD32fmu2Ws_1nrNGBMCpbsbptZeiPSIIAOEJTkn-W9l02vU1vnavtJBPCIXJWGoOq067o8YA9qnhUF_P-c4pdPwzPe28nKt_x8XZJaWtMog-DFkt_4BxH3WXSBDifPJ2wOk?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Invitation2'])): ?>
    <a href="invitation.php?toggle=Invitation2" class="btn selected">Selected</a>
<?php else: ?>
    <a href="invitation.php?toggle=Invitation2" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="invitation-card">
                    <img src="https://images.openai.com/static-rsc-4/IWlcpwnewVKkssveGmOezGVb-jWmoXPNrUgyjCiUzqRyddR3d-vOenij35fPrZS0o_R0oMHCsJhUz_BePLKONDGZesjhkgrq5VgV14bfYtBpFpnF5nivyy1Pyu8h5vRNajCV49cSzEoOCrW6dssVCUIaEs2tFNmKo2lc1_Qgma5XAuC0jkD_yAq19M-5higf?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Invitation3'])): ?>
    <a href="invitation.php?toggle=Invitation3" class="btn selected">Selected</a>
<?php else: ?>
    <a href="invitation.php?toggle=Invitation3" class="btn">Select</a>
<?php endif; ?>               
                </div>
                <div class="invitation-card">
                    <img src="https://images.openai.com/static-rsc-4/DORmqBD_qRH2Ww74rRcLR923424txAbbK0pJDyT5WEwDfYR9wU5xvQdRgyMJfiyvuXaA44NNR2VKUadLA7gOeFyyDVNkg4utfcrJyCtVdFV7M_bQdHxDbbUPczBLUQ7qAHXnPsyL8p0VIqDKIHN_63_MXly90K66C0cgax__5UCbMbVQdbQxC3250kQn8Nwz?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Invitation4'])): ?>
    <a href="invitation.php?toggle=Invitation4" class="btn selected">Selected</a>
<?php else: ?>
    <a href="invitation.php?toggle=Invitation4" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="invitation-card">
                    <img src="https://images.openai.com/static-rsc-4/x62FMp-uQQtsqIfibDWRqg3MhcEWKQ7_ete1O6NVfPo3ajlkF-HqvskKlopA7uIcw_2j9yw3yRbswLaq6v32ExqGpAE064CcANhyThZwj-XOHc5N-bRVT7-7sLO3BSaG9gtA6jrXwVQVFcAHy078XlSQ870G1eR9N3upCXNbvQzOA8D8TZT5to7SNkZabvYk?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Invitation5'])): ?>
    <a href="invitation.php?toggle=Invitation5" class="btn selected">Selected</a>
<?php else: ?>
    <a href="invitation.php?toggle=Invitation5" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="invitation-card">
                    <img src="https://images.openai.com/static-rsc-4/R9VlJtXnkxYGBgAz5EhdZMuWd01ao-PviyLjrUJhzzDQtaB94re-h_a3BJ_2Q8W_RW_2ukFHGW1J-gjwWRy-ntJ06Kw6Ic0znEgYgPWACbJ9Dn3bhHAWfZQIDUPUI5ty7y3KwHG6RmjejkEW4_mxi8GgIfcUxLNeMqy_92-hbcDxStgaN_OJe133TwpbvVTN?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Invitation6'])): ?>
    <a href="invitation.php?toggle=Invitation6" class="btn selected">Selected</a>
<?php else: ?>
    <a href="invitation.php?toggle=Invitation6" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="invitation-card">
                    <img src="https://images.openai.com/static-rsc-4/GhpsNRpbiWciuEXs7ZS9MpCjsnujBb-kL0DkuPz7z5toJda-Ukm21I3tC5kPsJtRVGnmb1xZIBOl0PuO4l3U27hJ-dnDvh7JNnzDimcG0QyEHjHTvS_997WnNX09Cz73mOlhTjkbFPlHIZLwWu2zWeUrmnioJf9uQ0U0_zoOYzYIWQ4GFhTdo_T5CzUeI31c?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Invitation7'])): ?>
    <a href="invitation.php?toggle=Invitation7" class="btn selected">Selected</a>
<?php else: ?>
    <a href="invitation.php?toggle=Invitation7" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="invitation-card">
                    <img src="https://images.openai.com/static-rsc-4/2nerBh3cr7qz8ahr6uGf3Y0jnd_FR4LtY7uwfeRkV-caHF_pW6qz1-TIw7DwpDwQSDEx7dh_zfI2i2hfBA2RwdctYCdVvgga72mjuLIizvyaW9PD77GtDoiHZZBxjmPDQAhnpRwZHtPxBEZqU60hTJCngS3Dnp76d5CHpUHV0QW1g1wlHRKnEUQX9VLKNEXK?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Invitation8'])): ?>
    <a href="invitation.php?toggle=Invitation8" class="btn selected">Selected</a>
<?php else: ?>
    <a href="invitation.php?toggle=Invitation8" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="invitation-card">
                    <img src="https://images.openai.com/static-rsc-4/LccRWuU9tU7vCEuNb-8fCgkA6dXaNFZBqsbh859O9me9klkuMkdstJhgmk3s9euc1Ldqps7mE7z4bFacmyzPdwjFVMz_yomCmXMI-d9UcXB9WvZRu2-HrrDW63w8J2GEkb_zkuohb_Jyc3fDGDGMpG2SDKdUzT09Z4YhKtJL1Sgeh4F2sl8jPGRS_IHVRk1K?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Invitation9'])): ?>
    <a href="invitation.php?toggle=Invitation9" class="btn selected">Selected</a>
<?php else: ?>
    <a href="invitation.php?toggle=Invitation9" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="invitation-card">
                    <img src="https://images.openai.com/static-rsc-4/3ju7rFY6XhBhR-owiuCKpRXjheQvT3RvaaKEe3cFqI5Ml5Bx_Rzzn1IYFD64eOqpB1rH1LhdX5eaQHpsjBbroFB2PZ6KcCuQJc8_9BK9PzdTzexzWJTUKracO5cLIFhrYvAxINdF9hcQQqeN7NK9X-n43OmxC7y0HJ-W3T435VXHxOqByU5JFqaxav5nklAt?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Invitation10'])): ?>
    <a href="invitation.php?toggle=Invitation10" class="btn selected">Selected</a>
<?php else: ?>
    <a href="invitation.php?toggle=Invitation10" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="invitation-card">
                    <img src="https://images.openai.com/static-rsc-4/4waH-VHsdczCnk1juUFARg1SVBFeBuhcxyBTJ3z7fOip8AU-FoUThYMEO4z1d6ogeAsjKp8-DoFtX1cZMLhZT6u9evrQmEw8qIpfrW8g3urPhnSMfAjdyDLIKjp2UKok43YbYgTt4fziS9PlJ_bx0z-zkhBpKql2Mms5IBwYNrW_vLlFx203ap0PvrsEjQeV?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Invitation11'])): ?>
    <a href="invitation.php?toggle=Invitation11" class="btn selected">Selected</a>
<?php else: ?>
    <a href="invitation.php?toggle=Invitation11" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="invitation-card">
                    <img src="https://images.openai.com/static-rsc-4/9NS6kSgR8OY_9jRq2mCesSpQacKw9Qxk0wc87ab4cX1qExJXdGYDWQiSpGNUo3FWEJuwPWEGv5hdFmMRl-xHo7-npp-0_G0akaV2BFr8AEltpnHG9ee3i5NjZFR1T4z0hci0jndyTvXANwbaDC-XokSzVxD-Yha8wEZqWu51Vrhj5p7-Wdu0OcxkKdTvYmEW?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Invitation12'])): ?>
    <a href="invitation.php?toggle=Invitation12" class="btn selected">Selected</a>
<?php else: ?>
    <a href="invitation.php?toggle=Invitation12" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="invitation-card">
                    <img src="https://images.openai.com/static-rsc-4/OzvmpfViiCJZBDygz4xS0WRdsVqMuQdAl5_V09znaGbkDgElES0z-D5rZ2sUbvF9NPmNKRA7rqKun89vwosVuekxtMPLnGafSVlW9FolzIYn6zixDOW99lfqm2eT9wyaeiABISMYfdFP8j9Xia5ilBZ3pBgf9DSI8RfwAdoxyJr8Coi5p8KhMZuQ1NvsrpOr?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Invitation13'])): ?>
    <a href="invitation.php?toggle=Invitation13" class="btn selected">Selected</a>
<?php else: ?>
    <a href="invitation.php?toggle=Invitation13" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="invitation-card">
                    <img src="https://images.openai.com/static-rsc-4/gqzJ660zjOixknKaxhoAlZdK8tmDKWeW7t1TzF8KdEQRg6O967DM6uImB24OfnInjo03kJr-RNE153G6IhkSsLoP1ca_8OvZW7twjYGrMOsRlXGE7mNRaZIKeh-IgpJcgfj7Y0CGLhjk48zvRXjnI-xPTJwxkPeFc-IiJsZsMoCzYyGthTpYGN-AQVtUJQ-y?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Invitation14'])): ?>
    <a href="invitation.php?toggle=Invitation14" class="btn selected">Selected</a>
<?php else: ?>
    <a href="invitation.php?toggle=Invitation14" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="invitation-card">
                    <img src="https://images.openai.com/static-rsc-4/O-uwcJe1avWjFPJdB1VHoYSbU9jkEotsjM6YWFWcpm6_j8OUBCxGXSQjlzJfd-rRP6gaz7K2JNfmazGowClt-Dr03HnyJbamIQEPj-qwz_NiT0sm2DLFuKYfRHvo5we0OvP6qdF0lgFFAL0z8UmqslXOcix2jALugnTW85EiW7zd1n2zYp5tRdWmopb7ecaW?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Invitation15'])): ?>
    <a href="invitation.php?toggle=Invitation15" class="btn selected">Selected</a>
<?php else: ?>
    <a href="invitation.php?toggle=Invitation15" class="btn">Select</a>
<?php endif; ?>
                </div>
                <div class="invitation-card">
                    <img src="https://images.openai.com/static-rsc-4/Ouvk2qgh3G4PmeLZf8ddoFw8kPc5JoLsrfiHZj_rtsfIrwtGGu6BH4ACllI1OeOGrwwqEkwTm6qkDdlcuWgXrtJ2Lmlu5sstfXLfIewsU3RIPS_widahRXXbCeqjg0WlbkZo00TZh36lFZTTFswNmDJ0AnQJwqjEAcfrpcSrqKGsxJE9gzk2HKDadm2MyCBw?purpose=fullsize">
                    <p>price=10000LKR</p>
                   <?php if(isset($_SESSION['cart']['Invitation16'])): ?>
    <a href="invitation.php?toggle=Invitation16" class="btn selected">Selected</a>
<?php else: ?>
    <a href="invitation.php?toggle=Invitation16" class="btn">Select</a>
<?php endif; ?>
                </div>   
            </div>
        </form>
    </section>
</body>
</html>