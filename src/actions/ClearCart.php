<?php
/**
 * Member: Reenad Alotaibi
 * Purpose: Clear the cart 
 */
session_start();
unset($_SESSION['cart']);
header("Location: ../pages/Checkout.php");
exit();
?>