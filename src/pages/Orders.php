<?php
/*
    Name: Dema Alghamdi
    Purpose: Displays the orders management page, retrieves orders data,
    updates order status, and deletes orders from the database.
*/

session_start();

include '../data/DbConnection.php';

if (!isset($_SESSION['admin_username'])) {
    header("Location: Login.php");
    exit();
}

/* Update order status */

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_order'])) {

    $order_id = $_POST['order_id'];
    $order_status = $_POST['order_status'];

    $update_sql = "UPDATE orders 
                   SET order_status = '$order_status'
                   WHERE order_id = $order_id";

    if ($conn->query($update_sql) === TRUE) {
        $_SESSION['order_message'] = "Order status updated successfully";
    } else {
        $_SESSION['order_message'] = "Failed to update order status";
    }

    header("Location: Orders.php");
    exit();
}

/* Delete order */

if (isset($_GET['delete'])) {

    $order_id = $_GET['delete'];

    $delete_sql = "DELETE FROM orders 
                   WHERE order_id = $order_id";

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
                    <th>Notes</th>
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
                    } elseif ($row['order_status'] == "Processing") {
                        $statusClass = "status-processing";
                    } elseif ($row['order_status'] == "Shipped") {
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
                            <form method='POST'>
                                <input 
                                    type='hidden' 
                                    name='order_id' 
                                    value='{$row['order_id']}'
                                >

                                <select 
                                    name='order_status' 
                                    class='$statusClass'
                                    required
                                >
                                    <option value='Pending' " . ($row['order_status'] == 'Pending' ? 'selected' : '') . ">
                                        Pending
                                    </option>

                                    <option value='Processing' " . ($row['order_status'] == 'Processing' ? 'selected' : '') . ">
                                        Processing
                                    </option>

                                    <option value='Shipped' " . ($row['order_status'] == 'Shipped' ? 'selected' : '') . ">
                                        Shipped
                                    </option>
                                </select>
                        </td>

                        <td>{$row['notes']}</td>

                        <td>
                                <button 
                                    type='submit' 
                                    name='update_order'
                                    class='primary-action'
                                >
                                    Update
                                </button>
                            </form>

                            <a 
                                href='Orders.php?delete={$row['order_id']}'
                                class='logout-button'
                                onclick=\"return confirm('Are you sure you want to delete this order?')\"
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

