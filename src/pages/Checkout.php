<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="../assets/Style.css">
</head>
<body>

    <?php include('../components/Navbar.html'); ?>

    <main class="checkout-container">
        <h1>Checkout</h1>

        <table class="cart-table">
            <tr>
                <th>Product</th>
                <th>Image</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
            </tr>

            <tr>
                <td>Chocolate Cake</td>
                <td><img src="../images/cake1.jpg" alt="Chocolate Cake"></td>
                <td>120 SAR</td>
                <td><input type="number" value="1" min="1"></td>
                <td>120 SAR</td>
                <td><button class="delete-btn">Delete</button></td>
            </tr>

            <tr>
                <td>Rose Bouquet</td>
                <td><img src="../images/flower1.jpg" alt="Rose Bouquet"></td>
                <td>90 SAR</td>
                <td><input type="number" value="2" min="1"></td>
                <td>180 SAR</td>
                <td><button class="delete-btn">Delete</button></td>
            </tr>
        </table>

        <div class="summary">
            <h2>Order Summary</h2>
            <p>Total Items: 3</p>
            <p>Total Price: 300 SAR</p>

            <button class="update-btn">Update</button>
            <button class="clear-btn">Delete All</button>
            <button class="buy-btn">Buy Now</button>
        </div>
    </main>

</body>
</html>
