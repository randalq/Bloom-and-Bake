<?php
/**
 * Member: Reenad Alotaibi
 * Purpose: manage the buy action
 */
session_start();
include '../data/DbConnection.php';

// Ensure the request comes from the Buy button

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['confirm_purchase'])) {
    header("Location: ../pages/Checkout.php");
    exit();
}

// Allow only logged-in customers to complete purchases

if (!isset($_SESSION['customer_id'])) {
    echo "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Login Required - Bloom & Bake</title>
        <link rel='stylesheet' href='../assets/Style.css'>
        <style>
            .login-modal-overlay { position: fixed; inset: 0; background: rgba(0, 0, 0, 0.55); z-index: 999; display: flex; align-items: center; justify-content: center; padding: 1.5rem; }
            .login-modal { position: relative; width: min(560px, 100%); background: #ffffff; border-radius: 22px; padding: 1.75rem; box-shadow: 0 24px 60px rgba(0, 0, 0, 0.16); text-align: center; }
            .login-modal a { display: inline-block; background: #8B9E80; color: #ffffff; border-radius: 50px; padding: 0.75rem 2rem; text-decoration: none; font-weight: 600; margin-top: 20px; transition: 0.3s; }
            .login-modal a:hover { background: #c4897a; }
        </style>
    </head>
    <body>
        <div class='login-modal-overlay'>
            <div class='login-modal'>

                <h4>Login Required</h4>
                <p>You must be logged in to complete your purchase.</p>
                <a href='../pages/Login.php'>GO TO LOGIN</a>
            </div>
        </div>
    </body>
    </html>";
    exit();
}

// Prevent checkout if the cart is empty

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    $_SESSION['error_message'] = "Your cart is empty.";
    header("Location: ../pages/Checkout.php");
    exit();
}

$customer_id = (int)$_SESSION['customer_id'];

$totalPrice = 0;

// Calculate total order price

foreach ($_SESSION['cart'] as $item) {
    $totalPrice += (float)$item['price'] * (int)$item['quantity'];
}

// Start transaction for safe order processing

$conn->begin_transaction();

try {
    
    $order_sql = "INSERT INTO orders (customer_id, admin_id, total_price, order_date, order_status) 
                  VALUES (?, NULL, ?, NOW(), 'Pending')";
    $order_stmt = $conn->prepare($order_sql);
    $order_stmt->bind_param("id", $customer_id, $totalPrice);
    
    if (!$order_stmt->execute()) {
        throw new Exception("Order Creation Failed: " . $order_stmt->error);
    }

    $order_id = $conn->insert_id; 
  

    foreach ($_SESSION['cart'] as $item) {
        $product_id = (int)$item['product_id'];
        $quantity = (int)$item['quantity'];
        $unit_price = (float)$item['price'];
        $item_total = $unit_price * $quantity;
        $item_note = isset($item['note']) ? $item['note'] : "";

        
        $stock_sql = "SELECT stock FROM products WHERE product_id = ?";
        $stock_stmt = $conn->prepare($stock_sql);
        $stock_stmt->bind_param("i", $product_id);
        $stock_stmt->execute();
        $res = $stock_stmt->get_result();
        $product = $res->fetch_assoc();

        if (!$product || $product['stock'] < $quantity) {
            throw new Exception("Sorry, not enough stock for one of the items.");
        }



$item_sql = "INSERT INTO order_items (order_id, product_id, quantity, unit_price, item_total, item_note) 
                     VALUES (?, ?, ?, ?, ?, ?)";
        $item_stmt = $conn->prepare($item_sql);
        $item_stmt->bind_param("iiidds", $order_id, $product_id, $quantity, $unit_price, $item_total, $item_note);
        
        if (!$item_stmt->execute()) {
            throw new Exception("Failed to save order items: " . $item_stmt->error);
        }
        
        $update_sql = "UPDATE products SET stock = stock - ? WHERE product_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("ii", $quantity, $product_id);
        $update_stmt->execute();
    }


    $conn->commit();


    $_SESSION['success_message'] = "Your order #$order_id has been placed successfully!";

    if (isset($_SESSION['cart'])) {
        $past = [];
        foreach ($_SESSION['cart'] as $item) {
            $past[] = [
                'id' => $item['product_id'],
                'name' => $item['name'],
                'image' => $item['image'],
                'price' => $item['price']
            ];
        }
        
        $cookie_name = "past_purchases_" . $customer_id;
        setcookie($cookie_name, json_encode($past), time() + (86400 * 30), "/");
    }
    
    unset($_SESSION['cart']);
    
    header("Location: ../pages/Checkout.php");
    exit();

} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['error_message'] = "Transaction failed: " . $e->getMessage();
    header("Location: ../pages/Checkout.php");
    exit();
}
?>