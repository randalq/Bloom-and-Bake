<?php
/**
 * Member: Reenad Alotaibi
 * Purpose: remove item from the cart 
 */
session_start();

$index = $_POST['index'];

if (isset($_SESSION['cart'][$index])) {
    unset($_SESSION['cart'][$index]);
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

header("Location: ../pages/Checkout.php");
exit();
?>