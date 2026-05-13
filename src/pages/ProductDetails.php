<?php
/**
 * ProductDetails.php
 * CIS423 Web-based Systems - Bloom & Bake Project
 * Author: Renad
 * 
 * Purpose: Display detailed information for a single product selected by the user.
 * Handles product information display, quantity selection, note addition, and cart management.
 * Uses PHP sessions to store user notes and shopping cart items with product details.
 */

session_start();
require_once '../data/DbConnection.php';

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

/**
 * loadProduct($conn, $id)
 * Fetches a single product from the database by ID using prepared statement
 * Returns the product array on success, null if not found
 */
function loadProduct($conn, $id) {
    $stmt = $conn->prepare('SELECT * FROM products WHERE product_id = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result ? $result->fetch_assoc() : null;
}

// ========== INITIALIZE PAGE VARIABLES ==========
// Get product ID from URL query parameter, validate as integer
$productId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$postProductId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
$product = null;
$messages = [];
$quantity = 1;
$orderNote = '';

// Get note for current product if it exists
if ($productId) {
    $orderNote = $_SESSION['order_note'][$productId] ?? '';
}

// ========== HANDLE FORM SUBMISSIONS ==========
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $postProductId) {
    // Fetch the product from database
    $product = loadProduct($conn, $postProductId);
    
    // ========== SAVE ORDER NOTE ==========
    // Ensure notes are stored per product ID and not as a single shared string
    if (!isset($_SESSION['order_note']) || !is_array($_SESSION['order_note'])) {
        $_SESSION['order_note'] = [];
    }
    if (isset($_POST['order_note'])) {
        $_SESSION['order_note'][$postProductId] = trim($_POST['order_note']);
    }
    $orderNote = $_SESSION['order_note'][$postProductId] ?? '';
    
    // Validate and set quantity (must be at least 1)
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
    $quantity = $quantity && $quantity > 0 ? $quantity : 1;

    if (!$product) {
        $messages[] = ['type' => 'error', 'text' => 'Product not found.'];
    } else {
        // ========== ADD TO CART HANDLER ==========
        // Validates quantity against available stock and adds product to session cart
        if (isset($_POST['add_to_cart'])) {
            $stock = (int) $product['stock'];
            $orderNote = $_SESSION['order_note'][$postProductId] ?? '';
            
            // Validate quantity before adding to cart
            if ($quantity < 1) {
                $messages[] = ['type' => 'error', 'text' => 'Please choose at least one item to add to cart.'];
            } elseif ($quantity > $stock) {
                $messages[] = ['type' => 'error', 'text' => 'Requested quantity exceeds available stock.'];
            } else {
                // Create order in database with the note
                require_once '../data/Queries.php';
                $customerId = 1; // Use dummy customer ID for anonymous users
                
                // Check if customer exists, if not create a guest customer
                $checkCustomer = $conn->query("SELECT customer_id FROM customers WHERE customer_id = $customerId");
                if ($checkCustomer->num_rows == 0) {
                    // Create guest customer
                    $conn->query("INSERT INTO customers (customer_id, customer_name, customer_phone, customer_email, customer_address) 
                                 VALUES ($customerId, 'Guest User', '0000000000', 'guest@example.com', 'N/A')");
                }
                
                $unitPrice = (float) $product['price'];
                $itemTotal = $quantity * $unitPrice;
                
                $orderId = createOrder($conn, $customerId, $itemTotal, $orderNote);
                if ($orderId) {
                    // Add order item
                    addOrderItem($conn, $orderId, $product['product_id'], $quantity, $unitPrice);
                }
                
                // Initialize cart array if it doesn't exist
                if (!isset($_SESSION['cart'])) {
                    $_SESSION['cart'] = [];
                }
                
                // Check if product already exists in cart and update quantity, or add as new item
                $found = false;
                foreach ($_SESSION['cart'] as &$item) {
                    if (isset($item['product_id']) && $item['product_id'] == $product['product_id']) {
                        $item['quantity'] += $quantity;
                        if ($orderNote) {
                            $item['note'] = $orderNote;
                        }
                        $found = true;
                        break;
                    }
                }
                
                // Add product as new cart item if not already in cart
                if (!$found) {
                    $_SESSION['cart'][] = [
                        'product_id' => (int)$product['product_id'],
                        'name' => $product['product_name'],
                        'price' => number_format($unitPrice, 2),
                        'image' => $product['image'],
                        'quantity' => $quantity,
                        'note' => $orderNote
                    ];
                }
                
                // Don't unset the order_note since it's now per-product
                $messages[] = ['type' => 'success', 'text' => 'Added to cart successfully.'];
                $_SESSION['cart_success'] = true;
            }
        }
        if (isset($_POST['add_to_wishlist'])) {
            if (!isset($_SESSION['wishlist'])) {
                $_SESSION['wishlist'] = [];
            }
            if (!in_array($product['product_id'], $_SESSION['wishlist'], true)) {
                $_SESSION['wishlist'][] = $product['product_id'];
            }
            header('Location: Wishlist.php');
            exit();
        }
        if (isset($_POST['save_note'])) {
            $messages[] = ['type' => 'success', 'text' => 'Your note has been saved for checkout.'];
            $_SESSION['note_success'] = true;
        }
    }
}

if (!$product && $productId) {
    $product = loadProduct($conn, $productId);
}

if (!$product) {
    $pageTitle = 'Product not found - Bloom & Bake';
} else {
    $pageTitle = clean($product['product_name']) . ' - Bloom & Bake';
}

function getRecommendations($conn, $currentId, $category) {
    $stmt = $conn->prepare('SELECT product_id, product_name, price, image, category, description FROM products WHERE product_id != ? AND category = ? ORDER BY RAND() LIMIT 4');
    $stmt->bind_param('is', $currentId, $category);
    $stmt->execute();
    return $stmt->get_result();
}

$recommendations = [];
if ($product) {
    $recommendations = getRecommendations($conn, (int)$product['product_id'], $product['category']);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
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
            background: rgba(255,255,255,0.78);
            border: 1px solid rgba(255,255,255,0.92);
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
        .help-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: 999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .help-modal {
            position: relative;
            width: min(560px, 100%);
            background: #ffffff;
            border-radius: 22px;
            padding: 1.75rem 1.75rem 1.5rem;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.16);
            color: #2c2c2c;
            font-family: inherit;
            line-height: 1.6;
        }
        .help-modal h4 {
            margin-top: 0;
            margin-bottom: 1rem;
            font-size: 1.25rem;
        }
        .help-modal ul {
            margin: 0;
            padding-left: 1.25rem;
            color: #4d4d4d;
        }
        .help-modal li {
            margin-bottom: 0.75rem;
        }
        .help-modal-close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            width: 2.25rem;
            height: 2.25rem;
            border: none;
            border-radius: 50%;
            background: #f4f4f4;
            color: #333333;
            font-size: 1.25rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .help-modal-close:hover {
            background: #e9e9e9;
        }

        /* Success Modal Styles */
        .success-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .success-modal {
            position: relative;
            width: min(400px, 100%);
            background: #ffffff;
            border-radius: 22px;
            padding: 2rem 1.75rem 1.5rem;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.16);
            color: #2c2c2c;
            font-family: inherit;
            line-height: 1.6;
            text-align: center;
        }
        .success-modal h4 {
            margin-top: 0;
            margin-bottom: 1rem;
            font-size: 1.25rem;
            color: #8B9E80;
        }
        .success-modal p {
            margin: 0;
            color: #4d4d4d;
            font-size: 1rem;
        }
        .success-modal-close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            width: 2.25rem;
            height: 2.25rem;
            border: none;
            border-radius: 50%;
            background: #f4f4f4;
            color: #333333;
            font-size: 1.25rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .success-modal-close:hover {
            background: #e9e9e9;
        }

        .note-label {
            display: block;
            margin: 1.5rem 0 0.5rem;
            font-weight: 600;
            color: #333333;
        }
        .note-input-group {
            position: relative;
            margin-bottom: 1rem;
        }
        .note-textarea {
            width: 100%;
            min-height: 160px;
            border: 1px solid #d4d4d4;
            border-radius: 14px;
            padding: 1rem;
            padding-bottom: 4.5rem;
            background: #fafafa;
            color: #333333;
            font-family: inherit;
            font-size: 0.95rem;
            line-height: 1.6;
            resize: vertical;
            box-shadow: inset 0 1px 2px rgba(0,0,0,0.04);
        }
        .note-submit-button {
            position: absolute;
            right: 1rem;
            bottom: 1rem;
            background: #ffffff;
            color: #b07060;
            border: 1px solid #c4897a;
            border-radius: 50px;
            padding: 0.95rem 1.2rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease;
        }
        .note-submit-button:hover {
            background: #c4897a;
            color: #ffffff;
        }
        .quantity-stock-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 1rem;
            margin-top: 0.75rem;
        }
        .product-stock {
            margin: 0;
            font-size: 0.95rem;
            color: #666666;
        }
        .product-actions {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: 1.25rem;
            align-items: stretch;
        }
        .product-actions > button {
            background: #ffffff;
            color: #b07060;
            border: 1px solid transparent;
            border-radius: 50px;
            padding: 0.95rem 1.2rem;
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            box-shadow: none;
            transition: background 0.2s ease, color 0.2s ease;
        }
        .product-actions > button:hover {
            background: #c4897a;
            color: #ffffff;
        }
        .product-actions > button.add-to-cart {
            background: var(--brand-green);
            color: #ffffff;
        }
        .product-actions > button.add-to-cart:hover {
            background: #c4897a;
            color: #ffffff;
        }
        .product-actions > button:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }
        .secondary-action,
        .help-action,
        .primary-button {
            flex: none;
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
        <div class="cart-icon">
            <img src="../assets/icons/shopping-cart.png" alt="Cart Icon" class="trust-icon">
            <a href="Checkout.html">Checkout</a>
        </div>
    </header>

    <section class="section">

        <?php if (!$product): ?>
            <div class="product-not-found">
                <h2>Product not found</h2>
                <p>We could not locate that product. Please return to <a href="Cakes.php">Cakes</a> or <a href="Flowers.php">Flowers</a> to continue browsing.</p>
            </div>
        <?php else: ?>
            <?php
                $name = clean($product['product_name']);
                $price = number_format((float) $product['price'], 2);
                $description = nl2br(clean($product['description']));
                $stock = (int) $product['stock'];
                $image = imageUrl($product['image'], $product['category']);
                $specLabel = $product['category'] === 'Flowers' ? 'Stem Count' : 'Serving Size';
                $specValue = $product['category'] === 'Flowers' ? '12 premium long-stem picks' : 'Serves 8–10 people';
                $careHeading = $product['category'] === 'Flowers' ? 'Flowers Care' : 'Cake Care';
                $careItems = $product['category'] === 'Flowers' ? [
                    'Trim 2–3 cm from stems at a diagonal before placing in water.',
                    'Place in a clean vase with fresh, cool water.',
                    'Change water every two days and re-trim stems.',
                    'Keep away from direct sunlight and heat sources.',
                    'Remove wilted petals promptly to extend bloom life.'
                ] : [
                    'Store cake in a cool, dry place away from direct sunlight.',
                    'Keep refrigerated if your cake contains cream or fresh fruit.',
                    'Bring cake to room temperature before serving for best flavor.',
                    'Consume within 2 days for maximum freshness.',
                    'Avoid heavy decorations until just before serving.'
                ];
            ?>

            <?php if (!empty($messages)): ?>
                <div class="message-list">
                    <?php foreach ($messages as $message): ?>
                        <div class="message <?= $message['type'] ?>"><?= htmlspecialchars($message['text'], ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="product-layout">

                <figure class="product-images">
                    <div class="main-img-box">
                        <img id="main-img" src="<?= $image ?>" alt="<?= $name ?>">
                    </div>
                    <figcaption><?= $product['category'] === 'Flowers' ? 'Premium Fresh Flowers' : 'Delicious Bakery Special' ?></figcaption>
                </figure>

                <article class="product-info">
                    <h2 class="product-title"><?= $name ?></h2>
                    <h3 class="product-price"><?= $price ?> SAR</h3>
                    <p class="section-description"><?= $description ?></p>

                    <form method="post" class="product-form">
                        <input type="hidden" name="product_id" value="<?= (int)$product['product_id'] ?>">
                        <label for="order-notes" class="note-label">Notes for your order</label>
                        <div class="note-input-group">
                            <textarea id="order-notes" name="order_note" class="note-textarea" placeholder="Add a personal note or special request..."><?= htmlspecialchars($orderNote ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                            <button type="submit" name="save_note" class="note-submit-button">Save</button>
                        </div>

                        <div class="quantity-stock-row">
                            <div class="qty-control">
                                <button type="button" class="qty-btn" id="decrease-qty">−</button>
                                <span class="qty-display" id="qty-display"><?= $quantity ?></span>
                                <button type="button" class="qty-btn" id="increase-qty">+</button>
                            </div>
                            <p class="product-stock"><?= $stock > 0 ? 'In stock: ' . $stock : 'Out of stock' ?></p>
                        </div>

                        <div class="product-actions">
                            <button type="submit" name="add_to_cart" class="secondary-button add-to-cart" <?= $stock <= 0 ? 'disabled' : '' ?>>ADD TO CART</button>
                            <button type="submit" name="add_to_wishlist" class="secondary-button">ADD TO WISHLIST</button>
                            <button type="button" id="help-toggle" class="secondary-button">Help ?</button>
                        </div>
                        <input type="hidden" id="quantity-input" name="quantity" value="<?= $quantity ?>">
                    </form>

                    <div class="trust-row">
                        <div class="trust-item">
                            <img src="../assets/icons/free-delivery.png" alt="Delivery icon" class="trust-icon">
                            <div class="trust-text">
                                <strong>Free Delivery</strong>
                                <p>On orders over 150 SAR</p>
                            </div>
                        </div>
                        <div class="trust-item">
                            <img src="../assets/icons/flowers.png" alt="Freshness icon" class="trust-icon">
                            <div class="trust-text">
                                <strong>Fresh Daily</strong>
                                <p><?= $product['category'] === 'Flowers' ? 'Arranged same day' : 'Baked fresh daily' ?></p>
                            </div>
                        </div>
                        <div class="trust-item">
                            <img src="../assets/icons/personalized.png" alt="Custom orders icon" class="trust-icon">
                            <div class="trust-text">
                                <strong>Custom Orders</strong>
                                <p>Personalised for any occasion</p>
                            </div>
                        </div>
                    </div>

                    <div id="help-modal-overlay" class="help-modal-overlay" style="display: none;">
                        <div class="help-modal" role="dialog" aria-modal="true" aria-labelledby="help-modal-title">
                            <button type="button" class="help-modal-close" aria-label="Close help">×</button>
                            <h4 id="help-modal-title">How to use this page</h4>
                            <ul>
                                <li>Use the quantity buttons to choose how many items you want.</li>
                                <li>Click Add to Cart to save this product in your shopping cart.</li>
                                <li>Wishlist keeps favorites for later while you continue browsing.</li>
                                <li>Delivery is free on orders over 150 SAR and same-day for morning orders.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Success Modal for Cart and Notes -->
                    <div id="success-modal-overlay" class="success-modal-overlay" style="display: none;">
                        <div class="success-modal" role="dialog" aria-modal="true" aria-labelledby="success-modal-title">
                            <button type="button" class="success-modal-close" aria-label="Close">×</button>
                            <h4 id="success-modal-title">Success!</h4>
                            <p id="success-modal-message"></p>
                        </div>
                    </div>
                </article>

            </div>

            <section class="tabs-section">
                <section class="tab-content">
                    <h3 class="tab-heading">Specifications</h3>
                    <table class="specs-table">
                        <tr>
                            <td class="spec-label">Shelf Life</td>
                            <td><?= $product['category'] === 'Flowers' ? '7–10 days with proper care' : '2–3 days refrigerated' ?></td>
                        </tr>
                        <tr>
                            <td class="spec-label">Origin</td>
                            <td>Locally sourced, sustainably selected</td>
                        </tr>
                        <tr>
                            <td class="spec-label">Packaging</td>
                            <td><?= $product['category'] === 'Flowers' ? 'Kraft paper wrap with satin ribbon' : 'Decorative cake box' ?></td>
                        </tr>
                    </table>
                </section>

                <section class="tab-content">
                    <h3 class="tab-heading"><?= $careHeading ?></h3>
                    <ul class="tab-list">
                        <?php foreach ($careItems as $item): ?>
                            <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </section>

                <section class="tab-content">
                    <h3 class="tab-heading">Shipping &amp; Returns</h3>
                    <ul class="tab-list">
                        <li>Free delivery on orders over 150 SAR</li>
                        <li>Same-day delivery available for orders placed before 12 pm</li>
                        <li>Due to product freshness, returns are not accepted</li>
                        <li>Contact us quickly if your order arrives damaged</li>
                    </ul>
                </section>
            </section>

            <section>
                <h2 class="section-heading">You May Also Like</h2>

                <?php if ($recommendations && $recommendations->num_rows > 0): ?>
                    <ul class="category-grid">
                        <?php while ($related = $recommendations->fetch_assoc()): ?>
                            <?php
                                $relatedId = (int) $related['product_id'];
                                $relatedName = clean($related['product_name']);
                                $relatedPrice = number_format((float) $related['price'], 2);
                                $relatedImage = imageUrl($related['image'], $related['category']);
                                $relatedDescription = clean($related['description']);
                            ?>
                            <li class="product-card">
                                <figure class="image-card">
                                    <a href="ProductDetails.php?id=<?= $relatedId ?>">
                                        <img src="<?= $relatedImage ?>" alt="<?= $relatedName ?>">
                                    </a>
                                <button type="button" class="product-help-icon" aria-label="Product help">i</button>
                                    <div class="product-help-popup"><?= $relatedDescription ?></div>
                                </figure>
                                <div class="product-details">
                                    <div class="name-price">
                                        <h4 class="product-name"><?= $relatedName ?></h4>
                                        <p class="product-price"><?= $relatedPrice ?> SAR</p>
                                    </div>
                                    <p class="description"><?= $relatedDescription ?></p>
                                    <a href="ProductDetails.php?id=<?= $relatedId ?>" class="secondary-button">VIEW DETAILS</a>
                                </div>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <p class="empty-message">No additional recommendations are available right now.</p>
                <?php endif; ?>
            </section>
        <?php endif; ?>

    </section>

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
        const decreaseButton = document.getElementById('decrease-qty');
        const increaseButton = document.getElementById('increase-qty');
        const qtyDisplay = document.getElementById('qty-display');
        const qtyInput = document.getElementById('quantity-input');
        const helpToggle = document.getElementById('help-toggle');
        const helpModalOverlay = document.getElementById('help-modal-overlay');
        const helpModalClose = document.querySelector('.help-modal-close');
        const productForm = document.querySelector('.product-form');
        const maxStock = <?= isset($product) ? (int)$product['stock'] : 0 ?>;

        function updateQuantity(value) {
            let quantity = parseInt(qtyInput.value, 10) || 1;
            quantity = Math.max(1, quantity + value);
            qtyInput.value = quantity;
            qtyDisplay.textContent = quantity;
        }

        decreaseButton?.addEventListener('click', () => updateQuantity(-1));
        increaseButton?.addEventListener('click', () => updateQuantity(1));

        // Validate quantity only for Add to Cart submissions using client-side JavaScript
        productForm?.addEventListener('submit', event => {
            const submitter = event.submitter || document.activeElement;
            if (!submitter || submitter.name !== 'add_to_cart') {
                return;
            }

            const quantity = parseInt(qtyInput.value, 10) || 0;
            if (quantity < 1 || quantity > maxStock) {
                event.preventDefault();
                alert(`Quantity must be at least 1 and no more than ${maxStock}.`);
            }
        });

        // Show the help modal when the Help ? button is clicked
        helpToggle?.addEventListener('click', () => {
            if (!helpModalOverlay) return;
            helpModalOverlay.style.display = 'flex';
        });

        // Close the help modal when the close button is clicked
        helpModalClose?.addEventListener('click', () => {
            if (!helpModalOverlay) return;
            helpModalOverlay.style.display = 'none';
        });

        // Close modal when clicking outside the modal content
        helpModalOverlay?.addEventListener('click', event => {
            if (event.target === helpModalOverlay) {
                helpModalOverlay.style.display = 'none';
            }
        });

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

        // Success modal handling
        const successModalOverlay = document.getElementById('success-modal-overlay');
        const successModalClose = document.querySelector('.success-modal-close');
        const successModalMessage = document.getElementById('success-modal-message');

        // Show success modal if session indicates success
        <?php if (isset($_SESSION['cart_success']) && $_SESSION['cart_success']): ?>
            successModalMessage.textContent = 'Added to cart successfully';
            successModalOverlay.style.display = 'flex';
            <?php unset($_SESSION['cart_success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['note_success']) && $_SESSION['note_success']): ?>
            successModalMessage.textContent = 'Your note has been saved for checkout';
            successModalOverlay.style.display = 'flex';
            <?php unset($_SESSION['note_success']); ?>
        <?php endif; ?>

        // Close success modal when close button is clicked
        successModalClose?.addEventListener('click', () => {
            if (!successModalOverlay) return;
            successModalOverlay.style.display = 'none';
        });

        // Close success modal when clicking outside the modal content
        successModalOverlay?.addEventListener('click', event => {
            if (event.target === successModalOverlay) {
                successModalOverlay.style.display = 'none';
            }
        });
    </script>
</body>

</html>
