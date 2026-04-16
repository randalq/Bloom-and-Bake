<?php
session_start();

$name = $_POST['name'];
$price = $_POST['price'];
$image = $_POST['image'];
$quantity = (int)$_POST['quantity'];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$found = false;

foreach ($_SESSION['cart'] as &$item) {
    if ($item['name'] === $name) {
        $item['quantity'] += $quantity;
        $found = true;
        break;
    }
}

if (!$found) {
    $_SESSION['cart'][] = [
        'name' => $name,
        'price' => $price,
        'image' => $image,
        'quantity' => $quantity
    ];
}

header("Location: Checkout.php");
exit();
?>