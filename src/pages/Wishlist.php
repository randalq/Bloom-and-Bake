<?php
/**
 * Wishlist.php
 * CIS423 Web-based Systems - Bloom & Bake Project
 * Author: Renad Alqahtani
 *
 * Purpose: Display all products the user has added to their wishlist.
 * Fetches product details from the database using IDs stored in session.
 */

session_start();
require_once '../data/DbConnection.php';

// ========== UTILITY FUNCTIONS ==========
// Functions for data sanitization, image URL generation, and database queries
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

function loadProduct($conn, $id) {
    $stmt = $conn->prepare('SELECT * FROM products WHERE product_id = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result ? $result->fetch_assoc() : null;
}

// ========== HANDLE REMOVE ACTION ==========
// Process form submission to remove items from wishlist
$messages = [];
$wishlistIds = $_SESSION['wishlist'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_id'])) {
    $removeId = filter_input(INPUT_POST, 'remove_id', FILTER_VALIDATE_INT);
    if ($removeId !== null && $removeId !== false && isset($_SESSION['wishlist'])) {
        $_SESSION['wishlist'] = array_values(array_filter($_SESSION['wishlist'], function ($itemId) use ($removeId) {
            return $itemId !== $removeId;
        }));
    }
    header('Location: Wishlist.php');
    exit();
}

// ========== LOAD WISHLIST PRODUCTS ==========
// Fetch product details for all items in the user's wishlist
$products = [];
foreach ($wishlistIds as $id) {
    $product = loadProduct($conn, (int)$id);
    if ($product) {
        $products[] = $product;
    }
}

$pageTitle = 'Wishlist - Bloom & Bake';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link rel="stylesheet" href="../assets/Style.css">
    <style>
        /* Custom styles for wishlist page elements */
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
        .remove-form {
            margin-top: 1rem;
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
    <!-- ========== HEADER SECTION ========== -->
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
                <a href="Login.html" class="login-link">Login</a>
            </div>
        </div>
    </header>

    <!-- ========== MAIN CONTENT ========== -->
    <main>
        <section class="category-section" id="wishlist">
            <header class="category-section-header">
                <h2 class="section-heading">Your Wishlist</h2>
                <p class="section-description">Review the products you've saved for later.</p>
            </header>

            <?php if (!empty($products)): ?>
                <!-- ========== WISHLIST PRODUCTS GRID ========== -->
                <ul class="category-grid">
                    <?php foreach ($products as $product): ?>
                        <?php
                            $productId = (int) $product['product_id'];
                            $name = clean($product['product_name']);
                            $price = number_format((float) $product['price'], 2);
                            $description = clean($product['description']);
                            $stock = (int) $product['stock'];
                            $bestSeller = (int) $product['best_seller'];
                            $image = imageUrl($product['image'], $product['category']);
                        ?>
                        <li class="product-card">
                            <?php if ($bestSeller === 1): ?>
                                <span class="best-seller">BEST SELLER</span>
                            <?php elseif ($stock <= 0): ?>
                                <span class="out-of-stock">SOLD OUT</span>
                            <?php endif; ?>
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
                                <p class="product-stock"><?= $stock > 0 ? 'In stock: ' . $stock : 'Out of stock' ?></p>
                                <form method="post" class="remove-form">
                                    <input type="hidden" name="remove_id" value="<?= $productId ?>">
                                    <button type="submit" class="remove-button">Remove</button>
                                </form>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <!-- ========== EMPTY WISHLIST MESSAGE ========== -->
                <div class="empty-message">
                    <p>Your wishlist is empty. Browse our products and add favorites.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <!-- ========== FOOTER SECTION ========== -->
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

    <!-- ========== JAVASCRIPT FOR INTERACTIVITY ========== -->
    <script>
        // Handle info button popup toggling
        document.querySelectorAll('.product-help-icon').forEach(button => {
            button.addEventListener('click', () => {
                const popup = button.nextElementSibling;
                if (!popup) return;
                popup.style.display = popup.style.display === 'block' ? 'none' : 'block';
            });
        });
    </script>
</body>

</html>
