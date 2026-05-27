<?php

include 'mail_config.php';

if(sendMail(
    "YOUR_EMAIL@gmail.com",
    "Test Mail",
    "<h1>Email Working</h1>"
)){
    echo "SUCCESS";
}
else{
    echo "FAILED";
}
?>