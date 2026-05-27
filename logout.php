<?php
session_start();
session_destroy();

// Redirect to home
header("Location: index.php");
exit();
?>