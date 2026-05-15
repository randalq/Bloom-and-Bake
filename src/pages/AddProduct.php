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

$admin_username = $_SESSION['admin_username'];

/* Get admin ID automatically */

$admin_sql = "SELECT admin_id FROM admin 
              WHERE username='$admin_username'";

$admin_result = $conn->query($admin_sql);

$admin = $admin_result->fetch_assoc();

$admin_id = $admin['admin_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $image = $_POST['image'];
    $best_seller = $_POST['best_seller'];

    $sql = "INSERT INTO products 
    (product_id, product_name, category, description, price, stock, image, best_seller, admin_id)

    VALUES

    ('$product_id', '$product_name', '$category', '$description', '$price', '$stock', '$image', '$best_seller', '$admin_id')";

    if ($conn->query($sql) === TRUE) {

        $_SESSION['product_message'] = "Product added successfully";

        header("Location: Products.php");
        exit();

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

        <a href="Products.php" class="back-link">
            Back to Products
        </a>

        <h1>Add Product</h1>

        <p>Fill in the product information below</p>

    </header>

    <section class="table-section">

        <form class="login-form" method="POST">

            <div class="form-group">

                <label for="product_id">Product ID</label>

                <input 
                    type="number" 
                    id="product_id" 
                    name="product_id" 
                    placeholder="Example: 101"
                    required
                >

            </div>

            <div class="form-group">

                <label for="product_name">Product Name</label>

                <input 
                    type="text" 
                    id="product_name" 
                    name="product_name" 
                    placeholder="Example: Red Rose Bouquet"
                    pattern="[A-Za-z\s]+"
                    title="Product name must contain letters only"
                    required
                >

            </div>

            <div class="form-group">

                <label for="category">Category</label>

                <select id="category" name="category" required>

                    <option value="">
                        Select category
                    </option>

                    <option value="Cakes">
                        Cakes
                    </option>

                    <option value="Flowers">
                        Flowers
                    </option>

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

                    <option value="0">
                        No
                    </option>

                    <option value="1">
                        Yes
                    </option>

                </select>

            </div>

            <div class="form-group">

                <label>Admin ID</label>

                <input 
                    type="text"
                    value="<?php echo $admin_id; ?>"
                    readonly
                >

            </div>

            <button type="submit" class="secondary-button">
                Add Product
            </button>

        </form>

    </section>

</main>

</body>
</html>