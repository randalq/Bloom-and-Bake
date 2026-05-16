<?php
/*
    Name: Dema Alghamdi
    Purpose: Updates products, users, or orders using one shared update page.
*/

session_start();

include '../data/DbConnection.php';

if (!isset($_SESSION['admin_username'])) {
    header("Location: Login.php");
    exit();
}

$type = $_GET['type'];
$id = $_GET['id'];

/* =========================
   PRODUCTS
========================= */

if ($type == "product") {

    $sql = "SELECT * FROM products WHERE product_id = $id";
    $result = $conn->query($sql);
    $data = $result->fetch_assoc();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $product_name = $_POST['product_name'];
        $category     = $_POST['category'];
        $description  = $_POST['description'];
        $price        = $_POST['price'];
        $stock        = $_POST['stock'];
        $image        = $_POST['image'];
        $best_seller  = $_POST['best_seller'];
        $admin_id     = $_POST['admin_id'];

        $update_sql = "UPDATE products SET
            product_name='$product_name',
            category='$category',
            description='$description',
            price='$price',
            stock='$stock',
            image='$image',
            best_seller='$best_seller',
            admin_id='$admin_id'
            WHERE product_id=$id";

        if ($conn->query($update_sql) === TRUE) {
            header("Location: Products.php");
            exit();
        }
    }
}

/* =========================
   USERS
========================= */

elseif ($type == "user") {

    $sql = "SELECT * FROM customers WHERE customer_id = $id";
    $result = $conn->query($sql);
    $data = $result->fetch_assoc();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $customer_name    = $_POST['customer_name'];
        $password         = $_POST['password'];
        $customer_phone   = $_POST['customer_phone'];
        $customer_email   = $_POST['customer_email'];
        $customer_address = $_POST['customer_address'];

        $update_sql = "UPDATE customers SET
            customer_name='$customer_name',
            Password='$password',
            customer_phone='$customer_phone',
            customer_email='$customer_email',
            customer_address='$customer_address'
            WHERE customer_id=$id";

        if ($conn->query($update_sql) === TRUE) {
            header("Location: Users.php");
            exit();
        }
    }
}

/* =========================
   ORDERS
========================= */

elseif ($type == "order") {

    $sql = "SELECT * FROM orders WHERE order_id = $id";
    $result = $conn->query($sql);
    $data = $result->fetch_assoc();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $order_status = $_POST['order_status'];

        $update_sql = "UPDATE orders SET
            order_status='$order_status'
            WHERE order_id=$id";

        if ($conn->query($update_sql) === TRUE) {
            header("Location: Orders.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
    <link rel="stylesheet" href="../assets/Style.css">
</head>

<body>

<main class="management-page">

    <header class="management-header">
        <?php if ($type == "product"): ?>
            <a href="Products.php" class="back-link">Back to Products</a>
            <h1>Update Product</h1>
            <p>Edit the product information below</p>
        <?php elseif ($type == "user"): ?>
            <a href="Users.php" class="back-link">Back to Users</a>
            <h1>Update User</h1>
            <p>Edit the customer information below</p>
        <?php elseif ($type == "order"): ?>
            <a href="Orders.php" class="back-link">Back to Orders</a>
            <h1>Update Order</h1>
            <p>Edit the order status below</p>
        <?php endif; ?>
    </header>

    <section class="table-section">

        <!-- PRODUCT FORM -->
        <?php if ($type == "product"): ?>

        <form method="POST" class="login-form">

            <div class="form-group">
                <label for="product_name">Product Name</label>
                <input
                    type="text"
                    id="product_name"
                    name="product_name"
                    value="<?php echo htmlspecialchars($data['product_name']); ?>"
                    pattern="[A-Za-z\s]+"
                    title="Product name must contain letters only"
                    required
                >
            </div>

            <div class="form-group">
                <label for="category">Category</label>
                <select id="category" name="category" required>
                    <option value="Cakes"   <?php if ($data['category'] == "Cakes")   echo "selected"; ?>>Cakes</option>
                    <option value="Flowers" <?php if ($data['category'] == "Flowers") echo "selected"; ?>>Flowers</option>
                </select>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <input
                    type="text"
                    id="description"
                    name="description"
                    value="<?php echo htmlspecialchars($data['description']); ?>"
                >
            </div>

            <div class="form-group">
                <label for="price">Price</label>
                <input
                    type="number"
                    id="price"
                    name="price"
                    step="0.01"
                    min="1"
                    value="<?php echo $data['price']; ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="stock">Stock</label>
                <input
                    type="number"
                    id="stock"
                    name="stock"
                    min="0"
                    value="<?php echo $data['stock']; ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="image">Image File Name</label>
                <input
                    type="text"
                    id="image"
                    name="image"
                    value="<?php echo htmlspecialchars($data['image']); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="best_seller">Best Seller</label>
                <select id="best_seller" name="best_seller" required>
                    <option value="0" <?php if ($data['best_seller'] == 0) echo "selected"; ?>>No</option>
                    <option value="1" <?php if ($data['best_seller'] == 1) echo "selected"; ?>>Yes</option>
                </select>
            </div>

            <div class="form-group">
                <label for="admin_id">Admin ID</label>
                <input
                    type="text"
                    id="admin_id"
                    name="admin_id"
                    value="<?php echo $data['admin_id']; ?>"
                    readonly
                >
            </div>

            <button type="submit">Update Product</button>

        </form>

        <?php endif; ?>


        <!-- USER FORM -->
        <?php if ($type == "user"): ?>

        <form method="POST" class="login-form">

            <div class="form-group">
                <label for="customer_name">Customer Name</label>
                <input
                    type="text"
                    id="customer_name"
                    name="customer_name"
                    value="<?php echo htmlspecialchars($data['customer_name']); ?>"
                    pattern="[A-Za-z\s]+"
                    title="Full name must contain letters only"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="text"
                    id="password"
                    name="password"
                    value="<?php echo htmlspecialchars($data['Password']); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="customer_phone">Phone Number</label>
                <input
                    type="text"
                    id="customer_phone"
                    name="customer_phone"
                    value="<?php echo htmlspecialchars($data['customer_phone']); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="customer_email">Email</label>
                <input
                    type="email"
                    id="customer_email"
                    name="customer_email"
                    value="<?php echo htmlspecialchars($data['customer_email']); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="customer_address">National Address</label>
                <input
                    type="text"
                    id="customer_address"
                    name="customer_address"
                    value="<?php echo htmlspecialchars($data['customer_address']); ?>"
                    required
                >
            </div>

            <button type="submit">Update User</button>

        </form>

        <?php endif; ?>


        <!-- ORDER FORM -->
        <?php if ($type == "order"): ?>

        <form method="POST" class="login-form">

            <div class="form-group">
                <label>Order ID</label>
                <input type="text" value="<?php echo $data['order_id']; ?>" readonly>
            </div>

            <div class="form-group">
                <label for="order_status">Order Status</label>
                <select id="order_status" name="order_status" required>
                    <option value="Pending"    <?php if ($data['order_status'] == "Pending")    echo "selected"; ?>>Pending</option>
                    <option value="Processing" <?php if ($data['order_status'] == "Processing") echo "selected"; ?>>Processing</option>
                    <option value="Shipped"    <?php if ($data['order_status'] == "Shipped")    echo "selected"; ?>>Shipped</option>
                </select>
            </div>

            <button type="submit">Update Order</button>

        </form>

        <?php endif; ?>

    </section>

</main>

</body>
</html>