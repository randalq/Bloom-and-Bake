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
        $category = $_POST['category'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $stock = $_POST['stock'];
        $image = $_POST['image'];
        $best_seller = $_POST['best_seller'];
        $admin_id = $_POST['admin_id'];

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

        $customer_name = $_POST['customer_name'];
        $password = $_POST['password'];
        $customer_phone = $_POST['customer_phone'];
        $customer_email = $_POST['customer_email'];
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
        <h1>Update Page</h1>
    </header>

    <section class="table-section">

        <!-- PRODUCT FORM -->

        <?php if ($type == "product") { ?>

        <form method="POST" class="login-form">

            <input type="text" name="product_name"
            value="<?php echo $data['product_name']; ?>" required>

            <input type="text" name="category"
            value="<?php echo $data['category']; ?>" required>

            <input type="text" name="description"
            value="<?php echo $data['description']; ?>">

            <input type="number" step="0.01" name="price"
            value="<?php echo $data['price']; ?>" required>

            <input type="number" name="stock"
            value="<?php echo $data['stock']; ?>" required>

            <input type="text" name="image"
            value="<?php echo $data['image']; ?>" required>

            <input type="number" name="best_seller"
            value="<?php echo $data['best_seller']; ?>" required>

            <input type="number" name="admin_id"
            value="<?php echo $data['admin_id']; ?>" required>

            <button type="submit">Update Product</button>

        </form>

        <?php } ?>

        <!-- USER FORM -->

        <?php if ($type == "user") { ?>

        <form method="POST" class="login-form">

            <input type="text" name="customer_name"
            value="<?php echo $data['customer_name']; ?>" required>

            <input type="text" name="password"
            value="<?php echo $data['Password']; ?>" required>

            <input type="text" name="customer_phone"
            value="<?php echo $data['customer_phone']; ?>" required>

            <input type="email" name="customer_email"
            value="<?php echo $data['customer_email']; ?>" required>

            <input type="text" name="customer_address"
            value="<?php echo $data['customer_address']; ?>" required>

            <button type="submit">Update User</button>

        </form>

        <?php } ?>

        <!-- ORDER FORM -->

        <?php if ($type == "order") { ?>

        <form method="POST" class="login-form">

            <p>Order ID: <?php echo $data['order_id']; ?></p>

            <select name="order_status" required>

                <option value="Pending"
                <?php if ($data['order_status'] == "Pending") echo "selected"; ?>>
                    Pending
                </option>

                <option value="Processing"
                <?php if ($data['order_status'] == "Processing") echo "selected"; ?>>
                    Processing
                </option>

                <option value="Shipped"
                <?php if ($data['order_status'] == "Shipped") echo "selected"; ?>>
                    Shipped
                </option>

            </select>

            <button type="submit">Update Order</button>

        </form>

        <?php } ?>

    </section>

</main>

</body>
</html>