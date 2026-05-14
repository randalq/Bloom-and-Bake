<?php
/*
    Name: Dema Alghamdi
    Purpose: Displays the products management page and 
    retrieves products data from the database.
*/

session_start();

include '../data/DbConnection.php';

if (!isset($_SESSION['admin_username'])) {
    header("Location: Login.php");
    exit();
}

$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Management</title>

    <link rel="stylesheet" href="../assets/Style.css">

    <script src="../assets/script.js" defer></script>
</head>

<body>
    <main class="management-page">

        <header class="management-header management-header-with-action">
            <div class="management-header-left">
                <a href="AdminDashboard.php" class="back-link">Back to Dashboard</a>
                <h1>Products Management</h1>
                <p>Manage your inventory of cakes and flowers</p>
            </div>

            <div class="management-header-right">
                <a href="AddProduct.php" class="primary-action">Add Product</a>
            </div>
        </header>

        <section class="management-toolbar">
            <div class="search-box">
                <input 
                    type="text" 
                    id="productSearchInput"
                    placeholder="Search products..."
                    onkeyup="searchProducts()"
                >
            </div>

            <div class="filter-buttons">
                <button type="button" onclick="filterProducts('all')">All</button>
                <button type="button" onclick="filterProducts('Cakes')">Cakes</button>
                <button type="button" onclick="filterProducts('Flowers')">Flowers</button>
            </div>
        </section>

        <section class="table-section">
            <table class="data-table" id="productsTable">
                <thead>
                    <tr>
                        <th>Product ID</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Image</th>
                        <th>Admin ID</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    if ($result->num_rows > 0) {

                        while ($row = $result->fetch_assoc()) {
                            echo "
                            <tr>
                                <td>{$row['product_id']}</td>
                                <td>{$row['product_name']}</td>
                                <td>{$row['category']}</td>
                                <td>{$row['price']}</td>
                                <td>{$row['stock']}</td>
                                <td>{$row['image']}</td>
                                <td>{$row['admin_id']}</td>
                            </tr>
                            ";
                        }

                    } else {
                        echo "
                        <tr>
                            <td colspan='7'>No products found</td>
                        </tr>
                        ";
                    }
                    ?>
                </tbody>
            </table>
        </section>

        <footer class="table-footer">
            <p>Showing products</p>
        </footer>

    </main>
</body>
</html>