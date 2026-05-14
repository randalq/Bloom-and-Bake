<?php
/**
 * Purpose: Display all products saved to the logged-in customer's wishlist.
 * Wishlist items are loaded from the database and removed via AJAX.
 */

session_start();
require_once '../data/DbConnection.php';

function clean($value) {
    return htmlspecialchars(trim(str_replace(["\r", "\n"], '', $value)), ENT_QUOTES, 'UTF-8');
}

function imageUrl($image, $category) {
    $image = trim(str_replace(["\r", "\n"], '', $image));
    $file = __DIR__ . '/../assets/images/' . $image;
    if ($image && file_exists($file)) {
        return '../assets/images/' . rawurlencode($image);
    }
    return $category === 'Flowers' ? '../assets/images/flower-1.jpeg' : '../assets/images/cake-1.jpeg';
}

$pageTitle = 'Wishlist - Bloom & Bake';
$customerId = isset($_SESSION['customer_id']) ? (int) $_SESSION['customer_id'] : null;
$products = [];
$loginMessage = null;

if ($customerId) {
    $stmt = $conn->prepare(
        'SELECT p.*
         FROM wishlists w
         INNER JOIN products p ON p.product_id = w.product_id
         WHERE w.customer_id = ?
         ORDER BY w.created_at DESC'
    );
    $stmt->bind_param('i', $customerId);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
} else {
    $loginMessage = 'Your wishlist is saved for logged-in customers. Please log in to access it.';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link rel="stylesheet" href="../assets/Style.css">
    <script src="../assets/script.js" defer></script>
<script src="../assets/accessibility.js" defer></script>
    <style>
        .image-card { position: relative; }
        .product-help-icon {
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            background: rgba(255,255,255,0.75);
            border: 1px solid rgba(255,255,255,0.9);
            color: #2c2c2c;
            font-weight: 700;
            font-size: 1rem;
            font-style: normal;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 22px rgba(0,0,0,0.12);
            transition: background 0.2s ease, transform 0.2s ease;
        }
        .product-help-icon:hover { background: rgba(255,255,255,0.95); transform: translateY(-1px); }
        .product-help-popup {
            position: absolute;
            top: 3rem;
            right: 0;
            width: 220px;
            background: rgba(255,255,255,0.98);
            border: 1px solid #e0e0e0;
            border-radius: 16px;
            padding: 0.85rem 1rem;
            box-shadow: 0 16px 32px rgba(0,0,0,0.10);
            color: #333333;
            font-size: 0.95rem;
            line-height: 1.4;
            display: none;
            z-index: 10;
        }
        .product-help-popup::before {
            content: '';
            position: absolute;
            top: -8px;
            right: 1rem;
            border-width: 0 8px 8px 8px;
            border-style: solid;
            border-color: transparent transparent #ffffff transparent;
        }
        .remove-button {
            width: 100%;
            background: #ffffff;
            color: #b07060;
            border: 1px solid #c4897a;
            border-radius: 50px;
            padding: 0.95rem 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease;
        }
        .remove-button:hover {
            background: #c4897a;
            color: #ffffff;
        }
    </style>
</head>

<body>
    <header>
        <h1>Bloom &amp; Bake</h1>

        <nav>
            <a href="HomePage.html">Home</a>
            <a href="Flowers.php">Flowers</a>
            <a href="Cakes.php">Cakes</a>
        </nav>

        <div class="header-actions">
            <div class="cart-icon">
                <img src="../assets/icons/shopping-cart.png" alt="Shopping Cart Icon">
                <a href="Checkout.html">Checkout</a>
            </div>
            <div class="user-icon">
                <img src="../assets/icons/user.png" alt="User Icon">
                <a href="Login.php" class="login-link">Login</a>
            </div>
        </div>
    </header>

    <main>
        <section class="category-section" id="wishlist">
            <header class="category-section-header">
                <h2 class="section-heading">Your Wishlist</h2>
                <p class="section-description">Review the products you've saved for later.</p>
            </header>

            <?php if (!$customerId): ?>
                <div class="empty-message">
                    <p><?= clean($loginMessage) ?></p>
                    <p><a href="Login.php" class="secondary-button">Log in to view your wishlist</a></p>
                </div>
            <?php elseif (!empty($products)): ?>
                <ul class="category-grid">
                    <?php foreach ($products as $product): ?>
                        <?php
                            $productId = (int) $product['product_id'];
                            $name = clean($product['product_name']);
                            $price = number_format((float) $product['price'], 2);
                            $description = clean($product['description']);
                            $image = imageUrl($product['image'], $product['category']);
                        ?>
                        <li class="product-card">
                            <figure class="image-card">
                                <a href="ProductDetails.php?id=<?= $productId ?>">
                                    <img src="<?= $image ?>" alt="<?= $name ?>">
                                </a>
                                <button type="button" class="product-help-icon" aria-label="Product help">i</button>
                                <div class="product-help-popup"><?= $description ?></div>
                            </figure>
                            <div class="product-details">
                                <div class="name-price">
                                    <h4 class="product-name"><?= $name ?></h4>
                                    <p class="product-price"><?= $price ?> SAR</p>
                                </div>
                                <p class="description"><?= $description ?></p>
                                <button type="button" class="remove-button" onclick="toggleWishlist(<?= $productId ?>, this)">Remove</button>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="empty-message">
                    <p>Your wishlist is empty. Browse our products and add favorites.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <div class="footer-container">
            <section class="footer-col">
                <h3>Shop</h3>
                <nav>
                    <a href="Flowers.php">Flowers</a>
                    <a href="Cakes.php">Cakes</a>
                </nav>
            </section>

            <section class="footer-col">
                <h3>Company</h3>
                <nav>
                    <a href="About.html">About</a>
                    <a href="Contact.html">Contact</a>
                    <a href="Contact.html">Help &amp; FAQs</a>
                    <a href="#">Terms of Service</a>
                </nav>
            </section>

            <section class="footer-col">
                <h3>Join Our Family</h3>
                <form action="#" class="subscribe-form">
                    <input type="email" placeholder="Enter your email address" required>
                    <button type="submit">Subscribe</button>
                </form>
            </section>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 Bloom &amp; Bake Gift Shop | Follow us on social media!</p>
        </div>
    </footer>
</body>

</html>

