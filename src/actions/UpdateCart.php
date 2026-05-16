<?php
/**
 * Member: Reenad Alotaibi
 * Purpose: update the cart
 */
session_start();

$index = $_POST['index'];
$quantity = (int)$_POST['quantity'];

if (isset($_SESSION['cart'][$index]) && $quantity > 0) {
    $_SESSION['cart'][$index]['quantity'] = $quantity;
}

header("Location: ../pages/Checkout.php");
exit();
?>