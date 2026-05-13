<?php
/*
    Name: Dema Alghamdi
    Purpose: Displays the orders management page and retrieves 
    orders data from the database.
*/

session_start();

include '../data/DbConnection.php';

// Protect page
if (!isset($_SESSION['admin_username'])) {
    header("Location: Login.php");
    exit();
}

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
</head>

<body>
    <main class="management-page">
        <header class="management-header">
            <a href="AdminDashboard.php" class="back-link">Back to Dashboard</a>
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
                        <th>Customer ID</th>
                        <th>Admin ID</th>
                        <th>Total Price</th>
                        <th>Order Date</th>
                        <th>Order Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "
                            <tr>
                                <td>{$row['order_id']}</td>
                                <td>{$row['customer_id']}</td>
                                <td>{$row['admin_id']}</td>
                                <td>{$row['total_price']}</td>
                                <td>{$row['order_date']}</td>
                                <td>{$row['order_status']}</td>
                            </tr>
                            ";
                        }
                    } else {
                        echo "
                        <tr>
                            <td colspan='6'>No orders found</td>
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