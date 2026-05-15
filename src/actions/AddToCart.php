<?php
/*
    Name: Dema Alghamdi
    Purpose: Add to cart - SESSION ONLY.
*/
session_start();

// Check if data is coming through POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['image'];
    $quantity = (int)$_POST['quantity'];
    $productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : null;
    $orderNote = isset($_SESSION['order_note']) ? trim($_SESSION['order_note']) : '';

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
            'quantity' => $quantity,
            'product_id' => $productId,
            'note' => $orderNote
        ];
    }
}


// Clear the order note after adding to cart so it doesn't auto-fill the next item

unset($_SESSION['order_note']);

header("Location: ../pages/Checkout.php");

exit();

