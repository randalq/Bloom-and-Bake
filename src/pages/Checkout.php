<!-- Member: Reenad Alotaibi
goal of this page is to make sure checkout goes smoothly and show every detail of the products inside the cart. -->
<?php
session_start();

include '../data/DbConnection.php';

$cart = $_SESSION['cart'] ?? [];
$totalItems = 0;
$totalPrice = 0;

$successMessage = $_SESSION['success_message'] ?? '';
unset($_SESSION['success_message']);
?>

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

<?php include '../components/Navbar.php'; ?>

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
$product_id = (int)$item['product_id'];
$stock_sql = "SELECT stock FROM products WHERE product_id = $product_id";
$stock_result = $conn->query($stock_sql);
$stock_row = $stock_result->fetch_assoc();
$stock = (int)$stock_row['stock'];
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

<input 
type="number" 
name="quantity" 
value="<?php echo $quantity; ?>" 
min="1" 
max="<?= $stock ?>" 
class="qty-input">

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

<?php if (!empty($cart)): ?>      
<form method="POST" action="../actions/ClearCart.php">
    <button type="submit" class="clear-btn">Delete All</button>
</form>

<form method="POST" action="../actions/Buy.php">
    <button type="submit" name="confirm_purchase" class="buy-btn">Buy Now</button>
</form>

<?php endif; ?>
     </div>
   </div>
  </aside>
 </section>
</main>

<div 
id="success-modal-overlay" 
class="success-modal-overlay" 
style="<?php echo !empty($successMessage) ? 'display:flex;' : ''; ?>"
>
<div class="success-modal">
<button type="button" class="modal-close-btn">&times;</button>

<div class="success-icon">✓</div>

<h4>Order Placed Successfully!</h4>

<p>
Thank you for shopping with Bloom & Bake.<br>
Your order has been confirmed!
</p>

<a href="HomePage.php" class="success-home-btn">Back to Home</a>
 </div>
</div>

<?php include '../components/Footer.php'; ?>



</body>
</html>