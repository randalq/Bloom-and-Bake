<?php
/*
    Name: Dema Alghamdi
    Purpose: Allows the admin to add a new product to the database.
*/

session_start();

include '../data/DbConnection.php';

if (!isset($_SESSION['admin_username'])) {
    header("Location: Login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_name = $_POST['product_name'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $image = $_POST['image'];
    $best_seller = $_POST['best_seller'];
    $admin_id = $_POST['admin_id'];

    $sql = "INSERT INTO products 
    (product_name, category, description, price, stock, image, best_seller, admin_id)
    VALUES
    ('$product_name', '$category', '$description', '$price', '$stock', '$image', '$best_seller', '$admin_id')";

    if ($conn->query($sql) === TRUE) {
        echo "
        <script>
            alert('Product added successfully');
            window.location.href = 'Products.php';
        </script>
        ";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>

    <link rel="stylesheet" href="../assets/Style.css">
    <script src="../assets/script.js" defer></script>
</head>

<body>

<main class="management-page">

    <header class="management-header">
        <a href="Products.php" class="back-link">Back to Products</a>
        <h1>Add Product</h1>
        <p>Fill in the product information below</p>
    </header>

    <section class="table-section">

        <form class="login-form" method="POST">

            <div class="form-group">
                <label for="product_name">Product Name</label>
                <input 
                    type="text" 
                    id="product_name" 
                    name="product_name" 
                    placeholder="Example: Red Rose Bouquet"
                    required
                >
            </div>

            <div class="form-group">
                <label for="category">Category</label>
                <select id="category" name="category" required>
                    <option value="">Select category</option>
                    <option value="Cakes">Cakes</option>
                    <option value="Flowers">Flowers</option>
                </select>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <input 
                    type="text" 
                    id="description" 
                    name="description" 
                    placeholder="Short product description"
                >
            </div>

            <div class="form-group">
                <label for="price">Price</label>
                <input 
                    type="number" 
                    id="price" 
                    name="price" 
                    placeholder="Example: 120"
                    min="1"
                    step="0.01"
                    required
                >
            </div>

            <div class="form-group">
                <label for="stock">Stock</label>
                <input 
                    type="number" 
                    id="stock" 
                    name="stock" 
                    placeholder="Example: 10"
                    min="0"
                    required
                >
            </div>

            <div class="form-group">
                <label for="image">Image File Name</label>
                <input 
                    type="text" 
                    id="image" 
                    name="image" 
                    placeholder="Example: rose_bouquet.jpg"
                    required
                >
            </div>

            <div class="form-group">
                <label for="best_seller">Best Seller</label>
                <select id="best_seller" name="best_seller" required>
                    <option value="0">No</option>
                    <option value="1">Yes</option>
                </select>
            </div>

            <div class="form-group">
                <label for="admin_id">Admin ID</label>
                <input 
                    type="number" 
                    id="admin_id" 
                    name="admin_id" 
                    placeholder="Example: 223555"
                    required
                >
            </div>

            <button type="submit" class="secondary-button">Add Product</button>

        </form>

    </section>

</main>

</body>
</html>