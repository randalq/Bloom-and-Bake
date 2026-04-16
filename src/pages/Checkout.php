<?php
session_start();
$cart = $_SESSION['cart'] ?? [];

$totalItems = 0;
$grandTotal = 0;
foreach ($cart as $item) {
    $totalItems += $item['quantity'];
    $grandTotal += $item['price'] * $item['quantity'];
}
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Checkout</title>
        <link rel="stylesheet" href="/Bloom-Bake/src/assets/Style.css?v=10">
    </head>

    <body>

        <?php include('../components/Navbar.html'); ?>

        <main class="checkout-page">
            <section class="checkout-header">
                <p class="checkout-tag">🛒 Your selected items</p>
                <h1>Checkout</h1>
                <p class="checkout-subtitle">Review your order before purchase.</p>
            </section>

            <section class="checkout-layout">
                <div class="checkout-table-box">
                    <table class="cart-table">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Remove</th>
                        </tr>

                        <?php if (empty($cart)) { ?>
                        <tr>
                            <td colspan="5">Your cart is empty.</td>
                        </tr>
                        <?php } else { ?>
                        <?php foreach ($cart as $index => $item) { ?>
                        <tr>
                            <td class="product-info">
                                <img src="../assets/images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                <span><?php echo htmlspecialchars($item['name']); ?></span>
                            </td>

                            <td>
                                <?php echo $item['price']; ?> SAR</td>

                            <td>
                                <form action="UpdateCart.php" method="post">
                                    <input type="hidden" name="index" value="<?php echo $index; ?>">
                                    <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" class="qty-input">
                                    <button type="submit" class="update-btn small-btn">Update</button>
                                </form>
                            </td>

                            <td>
                                <?php echo $item['price'] * $item['quantity']; ?> SAR</td>

                            <td>
                                <form action="RemoveItem.php" method="post">
                                    <input type="hidden" name="index" value="<?php echo $index; ?>">
                                    <button type="submit" class="delete-btn">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php } ?>
                        <?php } ?>
                    </table>
                </div>

                <aside class="summary-card">
                    <h2>Order Summary</h2>
                    <p>Total Items: <span><?php echo $totalItems; ?></span></p>
                    <p>Total Price: <span><?php echo $grandTotal; ?> SAR</span></p>

                    <div class="summary-buttons">
                        <div class="left-buttons">
                            <a href="Cakes.php" class="continue-btn">Continue Shopping</a>

                            <form action="ClearCart.php" method="post">
                                <button type="submit" class="clear-btn">Delete All</button>
                            </form>
                        </div>

                        <div class="right-buttons">
                            <form action="Buy.php" method="post">
                                <button type="submit" class="buy-btn">Buy Now</button>
                            </form>
                        </div>
                    </div>
                </aside>
            </section>
        </main>
        <footer>
            <p>&copy 2026 Bloom & Bake Gift Shop | Follow us on social media!</p>
        </footer>
    </body>

    </html>