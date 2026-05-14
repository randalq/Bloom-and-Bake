<!-- Member: Reenad Alotaibi
goal of this page is to make sure checkout goes smoothly and show every detail of the products inside the cart.  -->
<!DOCTYPE html>

<html lang="en">

<head>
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
                        <tr>
                            <td class="product-info">
                                <div class="checkout-img-box">
                                    <img src="../assets/images/flower-1.jpeg" alt="Blush Peony Bouquet">
                                </div>
                                <span>Blush Peony Bouquet</span>
                            </td>
                            <td>220 SAR</td>
                            <td>
                                <input type="number" value="1" min="1" class="qty-input">
                                <button class="update-btn">Update</button>
                            </td>
                            <td>220 SAR</td>
                            <td>
                                <button class="delete-btn">Delete</button>
                            </td>
                        </tr>

                        <tr>
                            <td class="product-info">
                                <div class="checkout-img-box">
                                    <img src="../assets/images/cake-1.jpeg" alt="Birthday Cake">
                                </div>
                                <span>Birthday Cake</span>
                            </td>
                            <td>150 SAR</td>
                            <td>
                                <input type="number" value="2" min="1" class="qty-input">
                                <button class="update-btn">Update</button>
                            </td>
                            <td>300 SAR</td>
                            <td>
                                <button class="delete-btn">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <aside class="summary-card">
                <h2>Order Summary</h2>
                <p>Total Items: <span>3</span></p>
                <p>Total Price: <span>520 SAR</span></p>

                <div class="summary-buttons">
                    <div class="shopping-actions">
                        <a href="Cakes.html" class="continue-link">Continue Shopping</a>
                        <button class="clear-btn">Delete All</button>
                    </div>
                    <button class="buy-btn">Buy Now</button>
                </div>
            </aside>
        </section>
    </main>

    <?php include '../components/Footer.php'; ?>

</body>

</html>

