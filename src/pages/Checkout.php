<?php
session_start();
if (empty($_SESSION['cart'])) {
    $_SESSION['cart'][1] = [
        'product_id' => 1,
        'product_name' => 'Red Rose Bouquet',
        'price' => 120,
        'image' => 'rose_bouquet.jpg',
        'quantity' => 2
    ];

    $_SESSION['cart'][2] = [
        'product_id' => 2,
        'product_name' => 'Chocolate Cake',
        'price' => 95,
        'image' => 'chocolate_cake.jpg',
        'quantity' => 1
    ];
}
include '../layouts/MainLayout.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['add_to_cart'])) {
        $id = (int)$_POST['product_id'];
        $name = $_POST['product_name'];
        $price = (float)$_POST['price'];
        $image = $_POST['image'];
        $qty = (int)$_POST['quantity'];

        if ($qty < 1) {
            $qty = 1;
        }

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] += $qty;
        } else {
            $_SESSION['cart'][$id] = [
                'product_id' => $id,
                'product_name' => $name,
                'price' => $price,
                'image' => $image,
                'quantity' => $qty
            ];
        }
    }

    if (isset($_POST['update_item'])) {
        $id = (int)$_POST['product_id'];
        $qty = (int)$_POST['quantity'];

        if ($qty > 0) {
            $_SESSION['cart'][$id]['quantity'] = $qty;
        } else {
            unset($_SESSION['cart'][$id]);
        }
    }

    if (isset($_POST['delete_item'])) {
        $id = (int)$_POST['product_id'];
        unset($_SESSION['cart'][$id]);
    }

    if (isset($_POST['clear_cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_POST['buy_now'])) {
        $_SESSION['cart'] = [];
        $msg = "Order placed successfully!";
    }
}

renderHeader("Checkout");
?>

<main>
    <h2>Checkout</h2>

    <?php if (isset($msg)) { ?>
        <p><b><?php echo $msg; ?></b></p>
    <?php } ?>

    <?php if (empty($_SESSION['cart'])) { ?>
        <p>Cart is empty.</p>
    <?php } else { ?>

        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <th>Image</th>
                <th>Product Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>

            <?php
            $total = 0;
            foreach ($_SESSION['cart'] as $item) {
                $subtotal = $item['price'] * $item['quantity'];
                $total += $subtotal;
            ?>
                <tr>
                    <td>
                        <img src="../images/<?php echo $item['image']; ?>" width="80" alt="<?php echo $item['product_name']; ?>">
                    </td>
                    <td><?php echo $item['product_name']; ?></td>
                    <td><?php echo $item['price']; ?> SAR</td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                            <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" required>
                            <button type="submit" name="update_item">Update</button>
                        </form>
                    </td>
                    <td><?php echo $subtotal; ?> SAR</td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                            <button type="submit" name="delete_item">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>

            <tr>
                <td colspan="4"><b>Total Price</b></td>
                <td colspan="2"><b><?php echo $total; ?> SAR</b></td>
            </tr>
        </table>

        <br>

        <form method="post" style="display:inline;">
            <button type="submit" name="clear_cart">Delete All</button>
        </form>

        <form method="post" style="display:inline;">
            <button type="submit" name="buy_now">Buy</button>
        </form>

    <?php } ?>
</main>

<?php renderFooter(); ?>
