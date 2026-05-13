
<?php
/**
 * Flowers.php
 * CIS423 Web-based Systems - Bloom & Bake Project
 * Author: Renad
 * 
 * Purpose: Display all flower products from the database with images, names, prices, and stock information.
 * Allows users to view product details, add items to cart, and manage their shopping experience.
 */

require_once '../data/DbConnection.php';

// ========== DATABASE QUERY ==========
// Fetch all products with category 'Flowers' from the database using prepared statement
$category = 'Flowers';
$stmt = $conn->prepare('SELECT * FROM products WHERE TRIM(category) = ?');
$stmt->bind_param('s', $category);
$stmt->execute();
$products = $stmt->get_result();

// ========== UTILITY FUNCTIONS ==========
/**
 * clean($value)
 * Sanitizes user-facing data by escaping HTML characters and removing extra whitespace
 * Prevents XSS attacks and ensures proper HTML rendering
 */
function clean($value) {
    return htmlspecialchars(trim(str_replace(["\r", "\n"], '', $value)), ENT_QUOTES, 'UTF-8');
}

/**
 * imageUrl($image, $category)
 * Constructs the proper image URL for product display
 * If the image file exists, returns the actual path; otherwise returns a default image based on category
 */
function imageUrl($image, $category) {
    $image = trim(str_replace(["\r", "\n"], '', $image));
    $file = __DIR__ . '/../assets/images/' . $image;
    if ($image && file_exists($file)) {
        return '../assets/images/' . rawurlencode($image);
    }
    return $category === 'Flowers' ? '../assets/images/flower-1.jpeg' : '../assets/images/cake-1.jpeg';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flowers</title>
    <link rel="stylesheet" href="../assets/Style.css">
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
    </style>
</head>

<body>

    <header>
        <h1>Bloom &amp; Bake</h1>

        <nav>
            <a href="HomePage.html">Home</a>
            <a href="Flowers.php" class="active">Flowers</a>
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


    <main>
        <section class="category-section" id="flowers">
            <header class="category-section-header">
                <h2 class="section-heading">Flowers</h2>
                <p class="section-description">Explore our curated collection of premium flowers for any occasion.</p>
            </header>

            <?php if ($products && $products->num_rows > 0): ?>
                <!-- ========== PRODUCT GRID DISPLAY ==========
                     Iterate through all fetched flower products and display each with:
                     - Best seller/sold out badge if applicable
                     - Product image (clickable to ProductDetails)
                     - Info button with description popup
                     - Product name, price, stock status
                     - Link to view full product details
                -->
                <ul class="category-grid">
                    <?php while ($product = $products->fetch_assoc()): ?>
                        <?php
                            // Extract and clean product data from database
                            $productId = (int) $product['product_id'];
                            $name = clean($product['product_name']);
                            $price = number_format((float) $product['price'], 2);
                            $description = clean($product['description']);
                            $stock = (int) $product['stock'];
                            $bestSeller = (int) $product['best_seller'];
                            $image = imageUrl($product['image'], $category);
                        ?>
                        <li class="product-card">
                            <?php if ($bestSeller == 1): ?>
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
                                <p class="description"><?= $description ?></p>
                                <p class="product-stock"><?= $stock > 0 ? 'In stock: ' . $stock : 'Out of stock' ?></p>
                                <a href="ProductDetails.php?id=<?= $productId ?>" class="secondary-button">VIEW DETAILS</a>
                            </div>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <div class="empty-message">
                    <p>We are updating our flower collection. Please check back soon.</p>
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

    <script>
        // ========== INFO BUTTON POPUP HANDLER ==========
        // When user hovers over the info (i) button, show the product description popup
        // Each popup is positioned relative to its product card and contains the product description
        document.querySelectorAll('.product-help-icon').forEach(button => {
            button.addEventListener('mouseenter', () => {
                const popup = button.nextElementSibling;
                if (!popup) return;
                // Show popup on hover
                popup.style.display = 'block';
            });
            button.addEventListener('mouseleave', () => {
                const popup = button.nextElementSibling;
                if (!popup) return;
                // Hide popup when mouse leaves
                popup.style.display = 'none';
            });
        });
    </script>
</body>

</html>
