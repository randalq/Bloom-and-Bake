<?php
session_start();
include '../data/DbConnection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['confirm_purchase'])) {
    header("Location: ../pages/Checkout.php");
    exit();
}
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "
    <script>
        alert('Your cart is empty.');
        window.location.href = '../pages/Checkout.php';
    </script>
    ";
    exit();
}

// If customer is not logged in, use customer_id = 1 as guest
$customer_id = isset($_SESSION['customer_id']) ? (int)$_SESSION['customer_id'] : 1;

$totalPrice = 0;

// Calculate total price
foreach ($_SESSION['cart'] as $item) {
    $price = (float)$item['price'];
    $quantity = (int)$item['quantity'];
    $totalPrice += $price * $quantity;
}

// Start transaction
$conn->begin_transaction();

try {
    // 1. Create order
    $order_note = "";
    foreach ($_SESSION['cart'] as $item) {
    if (!empty($item['note'])) {
        $order_note = $item['note'];
        break; 
    }
}
    $order_sql = "INSERT INTO orders 
        (customer_id, total_price, order_status, order_date, notes) 
        VALUES (?, ?, 'Pending', NOW(), ?)";

    $order_stmt = $conn->prepare($order_sql);
    $order_stmt->bind_param("ids", $customer_id, $totalPrice, $order_note);
    $order_stmt->execute();

    $order_id = $conn->insert_id;

    // 2. Add order items and update stock
    foreach ($_SESSION['cart'] as $item) {
        $product_id = (int)$item['product_id'];
        $quantity = (int)$item['quantity'];
        $unit_price = (float)$item['price'];
        $item_total = $unit_price * $quantity;

        // Check stock first
        $stock_sql = "SELECT stock FROM products WHERE product_id = ?";
        $stock_stmt = $conn->prepare($stock_sql);
        $stock_stmt->bind_param("i", $product_id);
        $stock_stmt->execute();
        $stock_result = $stock_stmt->get_result();
        $product = $stock_result->fetch_assoc();

        if (!$product || $product['stock'] < $quantity) {
            throw new Exception("Not enough stock for one of the products.");
        }

        // Insert into order_items
        $item_note = isset($item['note']) ? $item['note'] : "";

        $item_note = isset($item['note']) ? $item['note'] : "";

        $item_sql = "INSERT INTO order_items 
            (order_id, product_id, quantity, unit_price, item_total, item_note) 
            VALUES (?, ?, ?, ?, ?, ?)";

$item_stmt = $conn->prepare($item_sql);
$item_stmt->bind_param("iiidds", $order_id, $product_id, $quantity, $unit_price, $item_total, $item_note);
$item_stmt->execute();
        
        // Update stock
        $update_sql = "UPDATE products 
            SET stock = stock - ? 
            WHERE product_id = ?";

        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("ii", $quantity, $product_id);
        $update_stmt->execute();
    }

    // 3. Save changes
    $conn->commit();

    // 4. Clear cart
    unset($_SESSION['cart']);

   $_SESSION['success_message'] = "Purchase completed successfully!";
header("Location: ../pages/Checkout.php");
exit();

} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['error_message'] = "Error: " . $e->getMessage(); // أظهري رسالة خطأ حقيقية
    header("Location: ../pages/Checkout.php");
    exit();
}
exit();
?>