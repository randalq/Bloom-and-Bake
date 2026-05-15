<!-- Member: Reenad Alotaibi
goal of this page is to make sure checkout goes smoothly and show every detail of the products inside the cart.  -->
<?php
session_start();

$cart = $_SESSION['cart'] ?? [];
$totalItems = 0;
$totalPrice = 0;
$successMessage = $_SESSION['success_message'] ?? '';
unset($_SESSION['success_message']);
?>

<!DOCTYPE html>

<html lang="en">

<head>
    <style>
.success-modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.55);
    z-index: 1000;
    align-items: center;
    justify-content: center;
    padding: 1.5rem;
}

.success-modal {
    position: relative;
    width: min(520px, 90%);
    background: #ffffff;
    border-radius: 28px;
    padding: 3rem 2.5rem;
    box-shadow: 0 28px 70px rgba(0, 0, 0, 0.18);
    color: #2c2c2c;
    text-align: center;
    border: 1px solid #e7dfd5;
}

.success-icon {
    width: 90px;
    height: 90px;
    margin: 0 auto 1.5rem;
    border-radius: 50%;
    background-color: #8B9E80;
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 46px;
    font-weight: bold;
}

.success-modal h4 {
    margin: 0 0 1rem;
    font-size: 2rem;
    color: #4a3a30;
}

.success-modal p {
    margin: 0 0 1.8rem;
    color: #7b685d;
    font-size: 1.1rem;
    line-height: 1.6;
}

.success-home-btn {
    display: inline-block;
    padding: 13px 32px;
    background-color: #8B9E80;
    color: #ffffff;
    border-radius: 999px;
    text-decoration: none;
    font-weight: 600;
    letter-spacing: 0.5px;
}

.success-home-btn:hover {
    background-color: #788a70;
}

.modal-close-btn {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: none;
    border: none;
    font-size: 1.6rem;
    color: #44423f;
    cursor: pointer;
}
</style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="../assets/Style.css">
    <script src="../assets/script.js" defer></script>
    <script src="../assets/accessibility.js" defer></script>
</head>

<body>

<?php include '../components/Header.php'; ?>

    <main class="checkout-page">
        <section class="checkout-header">
            <p class="checkout-tag">🛒 Your selected items</p>
            <h1>Checkout</h1>
            <p class="checkout-subtitle">Review your order before purchase.</p>
        </section>

        <section class="checkout-layout">
            <div class="checkout-table-box">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Remove</th>
                        </tr>
                    </thead>
                     <tbody>
<?php if (empty($cart)): ?>

    <tr>
        <td colspan="5">Your cart is empty.</td>
    </tr>

<?php else: ?>

    <?php foreach ($cart as $index => $item): ?>
        <?php
            $price = (float)$item['price'];
            $quantity = (int)$item['quantity'];
            $itemTotal = $price * $quantity;

            $totalItems += $quantity;
            $totalPrice += $itemTotal;
        ?>

        <tr>
            <td class="product-info">
                <div class="checkout-img-box">
                    <img src="../assets/images/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                </div>
                <span><?php echo $item['name']; ?></span>
            </td>

            <td><?php echo $price; ?> SAR</td>

            <td>
                <form method="POST" action="../actions/UpdateCart.php">
                    <input type="hidden" name="index" value="<?php echo $index; ?>">
                    <input type="number" name="quantity" value="<?php echo $quantity; ?>" min="1" class="qty-input">
                    <button type="submit" class="update-btn">Update</button>
                </form>
            </td>

            <td><?php echo $itemTotal; ?> SAR</td>

            <td>
                <form method="POST" action="../actions/RemoveItem.php">
                    <input type="hidden" name="index" value="<?php echo $index; ?>">
                    <button type="submit" class="delete-btn">Delete</button>
                </form>
            </td>
        </tr>

    <?php endforeach; ?>

<?php endif; ?>
</tbody>
                    
                </table>
            </div>

            <aside class="summary-card">
                <h2>Order Summary</h2>
                <p>Total Items: <span><?php echo $totalItems; ?></span></p>
                <p>Total Price: <span><?php echo $totalPrice; ?> SAR</span></p>
                
                <div class="summary-buttons">
                    <div class="shopping-actions">
                        <a href="HomePage.php" class="continue-link">Continue Shopping</a>
                        <form method="POST" action="../actions/ClearCart.php">
                            <button type="submit" class="clear-btn">Delete All</button>
                        </form>
                        <form method="POST" action="../actions/Buy.php">
                            <button type="submit" class="buy-btn">Buy Now</button>
                        </form>
                    </div>
                </div>
            </aside>
        </section>
    </main>
<div id="success-modal-overlay" class="success-modal-overlay">
    <div class="success-modal" role="dialog" aria-modal="true">
        <button type="button" class="modal-close-btn" aria-label="Close">&times;</button>

        <div class="success-icon">✓</div>

        <h4>Order Placed Successfully!</h4>

        <p>
            Thank you for shopping with Bloom & Bake.  
            Your order has been confirmed!
        </p>

        <a href="HomePage.php" class="success-home-btn">Back to Home</a>
    </div>
</div>
    <?php include '../components/Footer.php'; ?>
<script>
    const successModalOverlay = document.getElementById('success-modal-overlay');
    const successModalClose = document.querySelector('#success-modal-overlay .modal-close-btn');

    <?php if (!empty($successMessage)): ?>
        successModalOverlay.style.display = 'flex';
    <?php endif; ?>

    successModalClose?.addEventListener('click', () => {
        successModalOverlay.style.display = 'none';
    });

    successModalOverlay?.addEventListener('click', event => {
        if (event.target === successModalOverlay) {
            successModalOverlay.style.display = 'none';
        }
    });
</script>
</body>

</html>

