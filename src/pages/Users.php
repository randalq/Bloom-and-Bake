<?php
/*
    Name: Dema Alghamdi
    Purpose: Displays the users management page and retrieves 
    customers data from the database.
*/

session_start();

include '../data/DbConnection.php';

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
                            </tr>
                            ";
                        }

                    } else {

                        echo "
                        <tr>
                            <td colspan='5'>No users found</td>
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