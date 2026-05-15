<?php
/*
    Name: Dema Alghamdi
    Purpose: Displays the orders management page, retrieves orders data,
    shows order status, displays order details popup,
    and deletes orders from the database.
*/

session_start();

include '../data/DbConnection.php';

if (!isset($_SESSION['admin_username'])) {
    header("Location: Login.php");
    exit();
}

/* Delete order */

if (isset($_GET['delete'])) {

    $order_id = $_GET['delete'];

    $delete_items_sql = "DELETE FROM order_items WHERE order_id = $order_id";
    $conn->query($delete_items_sql);

    $delete_sql = "DELETE FROM orders WHERE order_id = $order_id";

    if ($conn->query($delete_sql) === TRUE) {
        $_SESSION['order_message'] = "Order deleted successfully";
    } else {
        $_SESSION['order_message'] = "Failed to delete order";
    }

    header("Location: Orders.php");
    exit();
}

/* Retrieve orders */

$sql = "SELECT * FROM orders";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders Management</title>

    <link rel="stylesheet" href="../assets/Style.css">

    <script src="../assets/script.js" defer></script>

    <script src="../assets/accessibility.js" defer></script>
</head>

<body>

<?php
if (isset($_SESSION['order_message'])) {

    echo "
    <script>
        alert('{$_SESSION['order_message']}');
    </script>
    ";

    unset($_SESSION['order_message']);
}
?>

<main class="management-page">

    <header class="management-header">

        <a href="AdminDashboard.php" class="back-link">
            Back to Dashboard
        </a>

        <h1>Orders Management</h1>

        <p>View and manage customer orders</p>

    </header>

    <section class="management-toolbar">

        <div class="search-box">

            <input 
                type="text" 
                id="orderSearchInput"
                placeholder="Search by order ID or customer..."
                onkeyup="searchOrders()"
            >

        </div>

        <div class="filter-buttons">

            <button type="button" onclick="filterOrders('all')">
                All
            </button>

            <button type="button" onclick="filterOrders('Pending')">
                Pending
            </button>

            <button type="button" onclick="filterOrders('Processing')">
                Processing
            </button>

            <button type="button" onclick="filterOrders('Shipped')">
                Shipped
            </button>

        </div>

    </section>

    <section class="table-section">

        <table class="data-table" id="ordersTable">

            <thead>

                <tr>

                    <th>Order ID</th>

                    <th>Customer ID</th>

                    <th>Admin ID</th>

                    <th>Total Price</th>

                    <th>Order Date</th>

                    <th>Order Status</th>

                    <th>Order Details</th>

                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

            <?php
            if ($result->num_rows > 0) {

                while ($row = $result->fetch_assoc()) {

                    $statusClass = "";

                    if ($row['order_status'] == "Pending") {
                        $statusClass = "status-pending";
                    }

                    elseif ($row['order_status'] == "Processing") {
                        $statusClass = "status-processing";
                    }

                    elseif ($row['order_status'] == "Shipped") {
                        $statusClass = "status-shipped";
                    }

                    echo "

                    <tr>

                        <td>{$row['order_id']}</td>

                        <td>{$row['customer_id']}</td>

                        <td>{$row['admin_id']}</td>

                        <td>{$row['total_price']}</td>

                        <td>{$row['order_date']}</td>

                        <td>
                            <span class='status-badge $statusClass'>
                                {$row['order_status']}
                            </span>
                        </td>

                        <td>

                            <button 
                                type='button'
                                class='primary-action'
                                onclick=\"openOrderDetails('orderDetails{$row['order_id']}')\"
                            >
                                View Order Details
                            </button>

                        </td>

                        <td>

                            <a 
                                href='Update.php?type=order&id={$row['order_id']}'
                                class='primary-action'
                            >
                                Update
                            </a>

                            <a 
                                href='Orders.php?delete={$row['order_id']}'
                                class='logout-button'
                                onclick=\"return confirm('Are you sure you want to delete this order?')\"
                            >
                                Delete
                            </a>

                        </td>

                    </tr>

                    <tr>

                        <td colspan='8'>

                            <div 
                                id='orderDetails{$row['order_id']}'
                                class='popup-window'
                            >

                                <div class='popup-content'>

                                    <h2>Order Details</h2>
                    ";

                    $order_id = $row['order_id'];

                    $details_sql = "SELECT products.product_name, order_items.quantity
                                    FROM order_items
                                    JOIN products 
                                    ON order_items.product_id = products.product_id
                                    WHERE order_items.order_id = $order_id";

                    $details_result = $conn->query($details_sql);

                    if ($details_result->num_rows > 0) {

                        while ($item = $details_result->fetch_assoc()) {

                            echo "
                            <p>

                                <strong>Product:</strong> {$item['product_name']}
                                <br>

                                <strong>Quantity:</strong> {$item['quantity']}

                            </p>

                            <hr>
                            ";
                        }

                    } else {

                        echo "
                        <p>No order items found.</p>
                        ";
                    }

                    echo "

                                    <p>

                                        <strong>Order Note:</strong>
                                        {$row['notes']}

                                    </p>

                                    <button 
                                        type='button'
                                        onclick=\"closeOrderDetails('orderDetails{$row['order_id']}')\"
                                        class='logout-button'
                                    >
                                        Close
                                    </button>

                                </div>

                            </div>

                        </td>

                    </tr>
                    ";
                }

            } else {

                echo "
                <tr>
                    <td colspan='8'>No orders found</td>
                </tr>
                ";
            }
            ?>

            </tbody>

        </table>

    </section>

    <footer class="table-footer">

        <p>Showing orders</p>

    </footer>

</main>

</body>
</html>