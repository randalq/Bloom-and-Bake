<?php
/*
    Name: Dema Alghamdi
    Purpose: Allows the admin to add a new product to the database with validation messages.
*/

session_start();

include '../data/DbConnection.php';

// Make sure only logged-in admins can access this page

if (!isset($_SESSION['admin_username'])) {
    header("Location: Login.php");
    exit();
}

$admin_username = $_SESSION['admin_username'];

// Get the current admin ID automatically from the database

$admin_sql = "SELECT admin_id FROM admin 
              WHERE username='$admin_username'";

$admin_result = $conn->query($admin_sql);
$admin = $admin_result->fetch_assoc();
$admin_id = $admin['admin_id'];

// Prepare default values for the form fields and error messages

$product_id = "";
$product_name = "";
$category = "";
$description = "";
$price = "";
$stock = "";
$image = "";
$best_seller = "0";

$product_id_error = "";
$product_name_error = "";
$category_error = "";
$price_error = "";
$stock_error = "";
$image_error = "";
$best_seller_error = "";
$general_error = "";

// Handle form submission and validate all product inputs

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_id = trim($_POST['product_id']);
    $product_name = trim($_POST['product_name']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $stock = trim($_POST['stock']);
    $image = $_FILES['image']['name'];
    $best_seller = trim($_POST['best_seller']);

    if (empty($product_id)) {
        $product_id_error = "Please enter product ID.";
    } elseif (!ctype_digit($product_id)) {
        $product_id_error = "Product ID must contain numbers only.";
    }

    if (empty($product_name)) {
        $product_name_error = "Please enter product name.";
    } elseif (!preg_match("/^[A-Za-z\s]+$/", $product_name)) {
        $product_name_error = "Product name must contain alphabet letters only.";
    }

    if (empty($category)) {
        $category_error = "Please select category.";
    }

    if (empty($price)) {
        $price_error = "Please enter product price.";
    } elseif (!is_numeric($price) || $price <= 0) {
        $price_error = "Price must be a number greater than 0.";
    }

    if ($stock === "") {
        $stock_error = "Please enter stock quantity.";
    } elseif (!ctype_digit($stock) || $stock <= 0) {
        $stock_error = "Stock must be a number only greater than 0.";
    }

    if (empty($image)) {
        $image_error = "Please enter image file name.";
    } elseif (!preg_match("/\.(jpg|jpeg|png|gif|webp)$/i", $image)) {
        $image_error = "Image file must end with .jpg, .jpeg, .png, .gif, or .webp.";
    }

    if ($best_seller !== "0" && $best_seller !== "1") {
        $best_seller_error = "Please select best seller value.";
    }

    if (
        empty($product_id_error) &&
        empty($product_name_error) &&
        empty($category_error) &&
        empty($price_error) &&
        empty($stock_error) &&
        empty($image_error) &&
        empty($best_seller_error)
    ) {
        $check_sql = "SELECT * FROM products WHERE product_id = '$product_id'";
        $check_result = $conn->query($check_sql);

        if ($check_result->num_rows > 0) {

            $general_error = "Product ID already exists.";

        } else {
            $target_folder = "../assets/images/";
            $target_file = $target_folder . basename($image);
            move_uploaded_file($_FILES['image']['tmp_name'], $target_file);

            $sql = "INSERT INTO products 
            (product_id, product_name, category, description, price, stock, image, best_seller, admin_id)

            VALUES

            ('$product_id', '$product_name', '$category', '$description', '$price', '$stock', '$image', '$best_seller', '$admin_id')";

            if ($conn->query($sql) === TRUE) {

                $_SESSION['product_message'] = "Product added successfully";

                header("Location: Products.php");
                exit();

            } else {

                $general_error = "Error: " . $conn->error;

            }
        }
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

        <?php if (!empty($general_error)) { ?>
            <p class="error-message"><?php echo $general_error; ?></p>
        <?php } ?>

        <form class="login-form" method="POST" enctype="multipart/form-data" novalidate>

            <div class="form-group">

                <label for="product_id">Product ID</label>

                <input 
                    type="number" 
                    id="product_id" 
                    name="product_id" 
                    placeholder="Example: 101"
                    value="<?php echo htmlspecialchars($product_id); ?>"
                >

                <p class="error-message"><?php echo $product_id_error; ?></p>

            </div>

            <div class="form-group">

                <label for="product_name">Product Name</label>

                <input 
                    type="text" 
                    id="product_name" 
                    name="product_name" 
                    placeholder="Example: Red Rose Bouquet"
                    value="<?php echo htmlspecialchars($product_name); ?>"
                >

                <p class="error-message"><?php echo $product_name_error; ?></p>

            </div>

            <div class="form-group">

                <label for="category">Category</label>

                <select id="category" name="category">

                    <option value="">
                        Select category
                    </option>

                    <option value="Cakes" <?php if ($category == "Cakes") echo "selected"; ?>>
                        Cakes
                    </option>

                    <option value="Flowers" <?php if ($category == "Flowers") echo "selected"; ?>>
                        Flowers
                    </option>

                </select>

                <p class="error-message"><?php echo $category_error; ?></p>

            </div>

            <div class="form-group">

                <label for="description">Description</label>

                <input 
                    type="text" 
                    id="description" 
                    name="description" 
                    placeholder="Short product description"
                    value="<?php echo htmlspecialchars($description); ?>"
                >

            </div>

            <div class="form-group">

                <label for="price">Price</label>

                <input 
                    type="number" 
                    id="price" 
                    name="price" 
                    placeholder="Example: 120"
                    value="<?php echo htmlspecialchars($price); ?>"
                >

                <p class="error-message"><?php echo $price_error; ?></p>

            </div>

            <div class="form-group">

                <label for="stock">Stock</label>

                <input 
                    type="number" 
                    id="stock" 
                    name="stock" 
                    placeholder="Example: 10"
                    value="<?php echo htmlspecialchars($stock); ?>"
                >

                <p class="error-message"><?php echo $stock_error; ?></p>

            </div>

            <div class="form-group">

                <label for="image">Upload Product Image</label>

                <input 
                    type="file" 
                    id="image" 
                    name="image"
                    accept=".jpg,.jpeg,.png,.gif,.webp"
                >

                <p class="error-message"><?php echo $image_error; ?></p>

            </div>

            <div class="form-group">

                <label for="best_seller">Best Seller</label>

                <select id="best_seller" name="best_seller">

                    <option value="0" <?php if ($best_seller == "0") echo "selected"; ?>>
                        No
                    </option>

                    <option value="1" <?php if ($best_seller == "1") echo "selected"; ?>>
                        Yes
                    </option>

                </select>

                <p class="error-message"><?php echo $best_seller_error; ?></p>

            </div>

            <div class="form-group">

                <label>Admin ID</label>

                <input 
                    type="text"
                    value="<?php echo htmlspecialchars($admin_id); ?>"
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