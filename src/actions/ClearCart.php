<?php
session_start();
unset($_SESSION['cart']);
header("Location: Checkout.php");
exit();
?>