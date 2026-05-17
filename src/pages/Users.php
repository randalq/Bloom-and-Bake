<?php
/*
    Name: Dema Alghamdi
    Purpose: Displays the users management page and retrieves 
    customers data from the database.
*/

session_start();

include '../data/DbConnection.php';

// Delete user

if (isset($_GET['delete'])) {

    $customer_id = intval($_GET['delete']);

    // Remove customer wishlist items
    $conn->query("DELETE FROM wishlists WHERE customer_id = $customer_id");

    $conn->query("
        DELETE FROM cart_items 
        WHERE cart_id IN (
            SELECT cart_id FROM cart WHERE customer_id = $customer_id
        )
    ");

    $conn->query("DELETE FROM cart WHERE customer_id = $customer_id");

    // Retrieve customer orders
    $orders_sql = "SELECT order_id FROM orders WHERE customer_id = $customer_id";
    $orders_result = $conn->query($orders_sql);

    if ($orders_result && $orders_result->num_rows > 0) {

        while ($order = $orders_result->fetch_assoc()) {

            $order_id = $order['order_id'];

            // Delete items linked to each order
            $conn->query("DELETE FROM order_items WHERE order_id = $order_id");
        }
        // Delete customer orders
        $conn->query("DELETE FROM orders WHERE customer_id = $customer_id");
    }

    $delete_sql = "DELETE FROM customers WHERE customer_id = $customer_id";

    if ($conn->query($delete_sql) === TRUE) {

        $_SESSION['user_message'] = "User deleted successfully";

    } else {

        $_SESSION['user_message'] = "Failed to delete user: " . $conn->error;

    }

    header("Location: Users.php");
    exit();
}

if (!isset($_SESSION['admin_username'])) {
    header("Location: Login.php");
    exit();
}

$sql = "SELECT * FROM customers";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Management</title>

    <link rel="stylesheet" href="../assets/Style.css">

    <script src="../assets/script.js" defer></script>
    <script src="../assets/accessibility.js" defer></script>
</head>

<body>

    <main class="management-page">

        <header class="management-header">

            <a href="AdminDashboard.php" class="back-link">
                Back to Dashboard
            </a>

            <h1>Users Management</h1>

            <p>View and manage customer information</p>

        </header>

        <section class="management-toolbar">

            <div class="search-box">

                <input 
                    type="text" 
                    id="searchInput"
                    placeholder="Search by name or email..."
                    onkeyup="searchUsers()"
                >

            </div>

        </section>

        <section class="table-section">

            <table class="data-table" id="usersTable">

                <thead>

                    <tr>

                        <th>Customer ID</th>

                        <th>Customer Name</th>

                        <th>Customer Phone</th>

                        <th>Customer Email</th>

                        <th>Customer Address</th>

                        <th>Actions</th>

                    </tr>

                </thead>

                <tbody>

                <?php
                if ($result->num_rows > 0) {

                    while ($row = $result->fetch_assoc()) {

                        echo "
                        <tr>

                            <td>{$row['customer_id']}</td>

                            <td>{$row['customer_name']}</td>

                            <td>{$row['customer_phone']}</td>

                            <td>{$row['customer_email']}</td>

                            <td>{$row['customer_address']}</td>

                            <td>

                                <a 
                                    href='Update.php?type=user&id={$row['customer_id']}'
                                    class='primary-action'
                                >
                                    Update
                                </a>

                                <a 
                                    href='Users.php?delete={$row['customer_id']}'
                                    class='logout-button'
                                    onclick=\"return confirm('Are you sure you want to delete this user?')\"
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
                        <td colspan='6'>No users found</td>
                    </tr>
                    ";
                }
                ?>

                </tbody>

            </table>

        </section>

        <footer class="table-footer">

            <p>Showing users</p>

        </footer>

    </main>

</body>
</html>

