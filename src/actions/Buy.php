<?php
session_start();
include '../data/DbConnection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['confirm_purchase'])) {
    header("Location: ../pages/Checkout.php");
    exit();
}

// If customer is not logged in, show styled modal and redirect to login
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
            .login-modal-overlay {
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.55);
                z-index: 999;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 1.5rem;
            }
            .login-modal {
                position: relative;
                width: min(560px, 100%);
                background: #ffffff;
                border-radius: 22px;
                padding: 1.75rem 1.75rem 1.5rem;
                box-shadow: 0 24px 60px rgba(0, 0, 0, 0.16);
                color: #2c2c2c;
                font-family: inherit;
                line-height: 1.6;
                text-align: center;
            }
            .login-modal h4 {
                margin-top: 0;
                margin-bottom: 1rem;
                font-size: 1.25rem;
            }
            .login-modal p {
                color: #4d4d4d;
                margin-bottom: 1.5rem;
            }
            .login-modal a {
                display: inline-block;
                background: var(--brand-green, #8B9E80);
                color: #ffffff;
                border-radius: 50px;
                padding: 0.75rem 2rem;
                text-decoration: none;
                font-weight: 600;
                font-size: 0.95rem;
                letter-spacing: 1px;
                text-transform: uppercase;
                transition: background 0.2s ease;
            }
            .login-modal a:hover {
                background: #c4897a;
            }
            .modal-close-btn {
                position: absolute;
                top: 0.75rem;
                right: 0.75rem;
                background: none;
                border: none;
                font-size: 1.4rem;
                color: #44423f;
                cursor: pointer;
                line-height: 1;
            }
            .modal-close-btn:hover { color: #000000; }
        </style>
    </head>
    <body>
        <div class='login-modal-overlay' id='login-modal-overlay'>
            <div class='login-modal'>
                <button class='modal-close-btn' onclick=\"window.history.back()\">&times;</button>
                <h4>Login Required</h4>
                <p>You must be logged in to complete your purchase.</p>
                <a href='../pages/Login.php'>GO TO LOGIN</a>
            </div>
        </div>
    </body>
    </html>
    ";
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

$customer_id = (int)$_SESSION['customer_id'];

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
    $_SESSION['error_message'] = "Error: " . $e->getMessage();
    header("Location: ../pages/Checkout.php");
    exit();
}
?>