<?php
session_start();
include '../data/DbConnection.php';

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
    $order_sql = "INSERT INTO orders 
        (customer_id, total_price, order_status, order_date) 
        VALUES (?, ?, 'Pending', NOW())";

    $order_stmt = $conn->prepare($order_sql);
    $order_stmt->bind_param("id", $customer_id, $totalPrice);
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
        $item_sql = "INSERT INTO order_items 
            (order_id, product_id, quantity, unit_price, item_total) 
            VALUES (?, ?, ?, ?, ?)";

        $item_stmt = $conn->prepare($item_sql);
        $item_stmt->bind_param("iiidd", $order_id, $product_id, $quantity, $unit_price, $item_total);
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

    echo "
    <script>
        alert('Purchase completed successfully!');
        window.location.href = '../pages/HomePage.php';
    </script>
    ";
    exit();

} catch (Exception $e) {
    $conn->rollback();

    echo "
    <script>
        alert('Purchase failed: " . $e->getMessage() . "');
        window.location.href = '../pages/Checkout.php';
    </script>
    ";
    exit();
}
?>