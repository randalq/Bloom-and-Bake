<?php
/*
    Name: Dema Alghamdi
    Purpose: Updates products, users, or orders using one shared update page with validation messages.
*/

session_start();

include '../data/DbConnection.php';

if (!isset($_SESSION['admin_username'])) {
    header("Location: Login.php");
    exit();
}

$type = $_GET['type'];
$id = intval($_GET['id']);

$general_error = "";

$product_name_error = "";
$category_error = "";
$description_error = "";
$price_error = "";
$stock_error = "";
$image_error = "";
$best_seller_error = "";

$customer_name_error = "";
$phone_error = "";
$email_error = "";
$address_error = "";

$order_status_error = "";

/* =========================
   PRODUCTS
========================= */

if ($type == "product") {

    $sql = "SELECT * FROM products WHERE product_id = $id";
    $result = $conn->query($sql);
    $data = $result->fetch_assoc();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $product_name = trim($_POST['product_name']);
        $category = trim($_POST['category']);
        $description = trim($_POST['description']);
        $price = trim($_POST['price']);
        $stock = trim($_POST['stock']);
        $image = $data['image'];
        if (!empty($_FILES['image']['name'])) {
            $image = $_FILES['image']['name'];
        }
        $best_seller = trim($_POST['best_seller']);
        $admin_id = $data['admin_id'];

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
        } elseif (!ctype_digit($stock)) {
            $stock_error = "Stock must be a number only greater than 0.";
        }

        if (!empty($_FILES['image']['name'])) {
            if (!preg_match("/\.(jpg|jpeg|png|gif|webp)$/i", $image)) {
                $image_error = "Image file must end with .jpg, .jpeg, .png, .gif, or .webp";
            }
        }

        if ($best_seller !== "0" && $best_seller !== "1") {
            $best_seller_error = "Please select best seller value.";
        }

        if (
            empty($product_name_error) &&
            empty($category_error) &&
            empty($price_error) &&
            empty($stock_error) &&
            empty($image_error) &&
            empty($best_seller_error)
        ) {

            if (!empty($_FILES['image']['name'])) {
                $target_folder = "../assets/images/";
                $target_file = $target_folder . basename($image);
                move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
            }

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
            } else {
                $general_error = "Error: " . $conn->error;
            }

        } else {
            $data['product_name'] = $product_name;
            $data['category'] = $category;
            $data['description'] = $description;
            $data['price'] = $price;
            $data['stock'] = $stock;
            $data['image'] = $image;
            $data['best_seller'] = $best_seller;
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

        $customer_name = trim($_POST['customer_name']);
        $customer_phone = trim($_POST['customer_phone']);
        $customer_email = trim($_POST['customer_email']);
        $customer_address = trim($_POST['customer_address']);

        if (empty($customer_name)) {
            $customer_name_error = "Please enter customer name.";
        } elseif (!preg_match("/^[A-Za-z\s]+$/", $customer_name)) {
            $customer_name_error = "Customer name must contain alphabet letters only.";
        }

        if (empty($customer_phone)) {
            $phone_error = "Please enter phone number.";
        } elseif (!preg_match("/^05[0-9]{8}$/", $customer_phone)) {
            $phone_error = "Phone number must start with 05 and contain exactly 10 digits.";
        }

        if (empty($customer_email)) {
            $email_error = "Please enter email.";
        } elseif (!filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
            $email_error = "Please enter a valid email address.";
        }

        if (empty($customer_address)) {
            $address_error = "Please enter national address.";
        } elseif (!preg_match("/^[A-Za-z]{4}[0-9]{4}$/", $customer_address)) {
            $address_error = "National address must be 4 letters followed by 4 numbers. Example: AAAA1111";
        }

        if (
            empty($customer_name_error) &&
            empty($phone_error) &&
            empty($email_error) &&
            empty($address_error)
        ) {

            $check_sql = "SELECT * FROM customers
                          WHERE (customer_name = '$customer_name'
                          OR customer_email = '$customer_email')
                          AND customer_id != $id";

            $check_result = $conn->query($check_sql);

            if ($check_result->num_rows > 0) {

                $general_error = "Username or email already exists.";

            } else {

                $update_sql = "UPDATE customers SET
                    customer_name='$customer_name',
                    customer_phone='$customer_phone',
                    customer_email='$customer_email',
                    customer_address='$customer_address'
                    WHERE customer_id=$id";

                if ($conn->query($update_sql) === TRUE) {
                    header("Location: Users.php");
                    exit();
                } else {
                    $general_error = "Error: " . $conn->error;
                }
            }

        } else {
            $data['customer_name'] = $customer_name;
            $data['customer_phone'] = $customer_phone;
            $data['customer_email'] = $customer_email;
            $data['customer_address'] = $customer_address;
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

        $order_status = trim($_POST['order_status']);

        if (empty($order_status)) {
            $order_status_error = "Please select order status.";
        }

        if (empty($order_status_error)) {

            $update_sql = "UPDATE orders SET
                order_status='$order_status'
                WHERE order_id=$id";

            if ($conn->query($update_sql) === TRUE) {
                header("Location: Orders.php");
                exit();
            } else {
                $general_error = "Error: " . $conn->error;
            }

        } else {
            $data['order_status'] = $order_status;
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

        <?php if (!empty($general_error)) { ?>
            <p class="error-message"><?php echo $general_error; ?></p>
        <?php } ?>

        <!-- PRODUCT FORM -->
        <?php if ($type == "product"): ?>

        <form method="POST" class="login-form" enctype="multipart/form-data" novalidate>

            <div class="form-group">
                <label for="product_name">Product Name</label>
                <input type="text" id="product_name" name="product_name" value="<?php echo htmlspecialchars($data['product_name']); ?>">
                <p class="error-message"><?php echo $product_name_error; ?></p>
            </div>

            <div class="form-group">
                <label for="category">Category</label>
                <select id="category" name="category">
                    <option value="">Select category</option>
                    <option value="Cakes" <?php if ($data['category'] == "Cakes") echo "selected"; ?>>Cakes</option>
                    <option value="Flowers" <?php if ($data['category'] == "Flowers") echo "selected"; ?>>Flowers</option>
                </select>
                <p class="error-message"><?php echo $category_error; ?></p>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <input type="text" id="description" name="description" value="<?php echo htmlspecialchars($data['description']); ?>">
            </div>

            <div class="form-group">
                <label for="price">Price</label>
                <input type="number" id="price" name="price" value="<?php echo htmlspecialchars($data['price']); ?>">
                <p class="error-message"><?php echo $price_error; ?></p>
            </div>

            <div class="form-group">
                <label for="stock">Stock</label>
                <input type="number" id="stock" name="stock" value="<?php echo htmlspecialchars($data['stock']); ?>">
                <p class="error-message"><?php echo $stock_error; ?></p>
            </div>

            <div class="form-group">
                <label>Current Image</label>
                <input 
                    type="text" 
                    value="<?php echo htmlspecialchars($data['image']); ?>" 
                    readonly
                >
            </div>

            <div class="form-group">
                <label for="image">Upload New Image</label>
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
                    <option value="">Select value</option>
                    <option value="0" <?php if ($data['best_seller'] == 0) echo "selected"; ?>>No</option>
                    <option value="1" <?php if ($data['best_seller'] == 1) echo "selected"; ?>>Yes</option>
                </select>
                <p class="error-message"><?php echo $best_seller_error; ?></p>
            </div>

            <div class="form-group">
                <label for="admin_id">Admin ID</label>
                <input type="text" id="admin_id" name="admin_id" value="<?php echo htmlspecialchars($data['admin_id']); ?>" readonly>
            </div>

            <button type="submit">Update Product</button>

        </form>

        <?php endif; ?>


        <!-- USER FORM -->
        <?php if ($type == "user"): ?>

        <form method="POST" class="login-form" novalidate>

            <div class="form-group">
                <label for="customer_name">Customer Name</label>
                <input type="text" id="customer_name" name="customer_name" value="<?php echo htmlspecialchars($data['customer_name']); ?>">
                <p class="error-message"><?php echo $customer_name_error; ?></p>
            </div>

            <div class="form-group">
                <label for="customer_phone">Phone Number</label>
                <input type="text" id="customer_phone" name="customer_phone" placeholder="05XXXXXXXX" value="<?php echo htmlspecialchars($data['customer_phone']); ?>">
                <p class="error-message"><?php echo $phone_error; ?></p>
            </div>

            <div class="form-group">
                <label for="customer_email">Email</label>
                <input type="text" id="customer_email" name="customer_email" value="<?php echo htmlspecialchars($data['customer_email']); ?>">
                <p class="error-message"><?php echo $email_error; ?></p>
            </div>

            <div class="form-group">
                <label for="customer_address">National Address</label>
                <input type="text" id="customer_address" name="customer_address" placeholder="AAAA1111" value="<?php echo htmlspecialchars($data['customer_address']); ?>">
                <p class="error-message"><?php echo $address_error; ?></p>
            </div>

            <button type="submit">Update User</button>

        </form>

        <?php endif; ?>


        <!-- ORDER FORM -->
        <?php if ($type == "order"): ?>

        <form method="POST" class="login-form" novalidate>

            <div class="form-group">
                <label>Order ID</label>
                <input type="text" value="<?php echo htmlspecialchars($data['order_id']); ?>" readonly>
            </div>

            <div class="form-group">
                <label for="order_status">Order Status</label>
                <select id="order_status" name="order_status">
                    <option value="">Select status</option>
                    <option value="Pending" <?php if ($data['order_status'] == "Pending") echo "selected"; ?>>Pending</option>
                    <option value="Processing" <?php if ($data['order_status'] == "Processing") echo "selected"; ?>>Processing</option>
                    <option value="Shipped" <?php if ($data['order_status'] == "Shipped") echo "selected"; ?>>Shipped</option>
                </select>
                <p class="error-message"><?php echo $order_status_error; ?></p>
            </div>

            <button type="submit">Update Order</button>

        </form>

        <?php endif; ?>

    </section>

</main>

</body>
</html>