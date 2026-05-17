<?php
/*
    Name: Dema Alghamdi
    Purpose: Order management with functional popups and structured table rows.
*/

session_start();
include '../data/DbConnection.php';

// Allow only logged-in admins to access the orders page

if (!isset($_SESSION['admin_username'])) {
    header("Location: Login.php");
    exit();
}

// Delete selected order and its related order items

if (isset($_GET['delete'])) {
    $order_id = intval($_GET['delete']);
    
    $conn->query("DELETE FROM order_items WHERE order_id = $order_id");
    
    if ($conn->query("DELETE FROM orders WHERE order_id = $order_id")) {
        $_SESSION['order_message'] = "Order deleted successfully";
    } else {
        $_SESSION['order_message'] = "Error deleting order";
    }

    header("Location: Orders.php");
    exit();
}

// Retrieve all orders from the database

$sql = "SELECT * FROM orders";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Orders Management</title>
    <link rel="stylesheet" href="../assets/Style.css">
    <script src="../assets/script.js" defer></script>
</head>

<body>

<?php
// Show success or error messages after deleting orders

if (isset($_SESSION['order_message'])) {
    echo "<script>alert('" . htmlspecialchars($_SESSION['order_message']) . "');</script>";
    unset($_SESSION['order_message']);
}
?>

<main class="management-page">

    <header class="management-header">
        <a href="AdminDashboard.php" class="back-link">Back to Dashboard</a>
        <h1>Orders Management</h1>
    </header>

    <section class="management-toolbar">
        
        <div class="filter-buttons">
            <button type="button" onclick="filterOrders('all')">All</button>
            <button type="button" onclick="filterOrders('Pending')">Pending</button>
            <button type="button" onclick="filterOrders('Processing')">Processing</button>
            <button type="button" onclick="filterOrders('Shipped')">Shipped</button>
        </div>

    </section>

    <section class="table-section">

        <table class="data-table" id="ordersTable">

            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Total Price</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Details</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php
            // Display all orders inside the table

            if ($result && $result->num_rows > 0) {

                while ($row = $result->fetch_assoc()) {

                    $order_id = $row['order_id'];
                    $statusClass = "status-" . strtolower($row['order_status']);
                    
                    echo "
                    <tr>
                        <td>{$order_id}</td>

                        <td>{$row['customer_id']}</td>

                        <td>{$row['total_price']}</td>

                        <td>{$row['order_date']}</td>

                        <td>
                            <span class='status-badge $statusClass'>
                                {$row['order_status']}
                            </span>
                        </td>

                        <td>
                            <button 
                                class='primary-action' 
                                onclick=\"openOrderDetails('orderDetails{$order_id}')\"
                            >
                                View Details
                            </button>
                            
                            <div 
                                id='orderDetails{$order_id}' 
                                class='popup-window' 
                                style='display:none;'
                            >
                                <div class='popup-content'>

                                    <h2>Order #{$order_id} Items</h2>

                                    <hr>
                    ";

                    // Retrieve order items and notes for each order
                    $items_sql = "SELECT p.product_name, oi.quantity, oi.item_note
                                  FROM order_items oi 
                                  JOIN products p 
                                  ON oi.product_id = p.product_id 
                                  WHERE oi.order_id = $order_id";

                    $items_res = $conn->query($items_sql);

                    if ($items_res && $items_res->num_rows > 0) {

                        while ($item = $items_res->fetch_assoc()) {

                            $item_note = !empty($item['item_note']) ? $item['item_note'] : "No item note";

                            echo "
                            <p>
                                <strong>" . htmlspecialchars($item['product_name']) . "</strong> 
                                x {$item['quantity']}
                                <br>
                                <strong>Item Note:</strong> " . htmlspecialchars($item_note) . "
                            </p>

                            <hr>
                            ";
                        }

                    } else {

                        echo "
                        <p>No items found.</p>
                        ";
                    }

                    // Popup close button and action buttons
                    echo "
                                    <button 
                                        class='logout-button' 
                                        onclick=\"closeOrderDetails('orderDetails{$order_id}')\"
                                    >
                                        Close
                                    </button>

                                </div>
                            </div>
                        </td>

                        <td>
                            <a 
                                href='Update.php?type=order&id={$order_id}' 
                                class='update-btn'
                            >
                                Update
                            </a>

                            <a 
                                href='Orders.php?delete={$order_id}' 
                                class='delete-btn' 
                                onclick=\"return confirm('Delete?')\"
                            >
                                Delete
                            </a>
                        </td>

                    </tr>
                    ";
                }

            } else {

                echo "
                <tr>
                    <td colspan='7'>No orders found</td>
                </tr>
                ";
            }
            ?>

            </tbody>

        </table>

    </section>

</main>

</body>
</html>