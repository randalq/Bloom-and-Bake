<?php
/**
 
 * Author: Renad Ali Alqahtani - 2230004629
 * 
 * Purpose: Display detailed information for a single product selected by the user.
 * Handles product information display, quantity selection, note addition, and cart management.
 * Uses PHP sessions to store user notes and shopping cart items with product details.
 */

session_start();
require_once '../data/DbConnection.php';

//  UTILITY FUNCTIONS 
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

function getStockStatusLabel($stock) {
    if ($stock <= 0) {
        return ['label' => 'Out of Stock', 'class' => 'status-out-of-stock'];
    }
    if ($stock <= 3) {
        return ['label' => 'Limited Stock', 'class' => 'status-limited-stock'];
    }
    if ($stock <= 8) {
        return ['label' => 'Moving Fast', 'class' => 'status-moving-fast'];
    }
    return ['label' => 'Available Now', 'class' => 'status-available'];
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

//  INITIALIZE PAGE VARIABLES 
// Get product ID from URL query parameter, validate as integer
$productId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$postProductId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
$product = null;
$messages = [];
$quantity = 1;
$orderNote = '';
$customerId = isset($_SESSION['customer_id']) ? (int) $_SESSION['customer_id'] : null;
$isWishlisted = false;

// Get note for current product if it exists
if ($productId) {
    $orderNote = $_SESSION['order_note'][$productId] ?? '';
}

//  HANDLE FORM SUBMISSIONS 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $postProductId) {
    // Fetch the product from database
    $product = loadProduct($conn, $postProductId);
    
    //  SAVE ORDER NOTE 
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
        
        if (isset($_POST['add_to_cart'])) {
            $stock = (int) $product['stock'];
            $orderNote = $_SESSION['order_note'][$postProductId] ?? '';
            
            // Validate quantity before adding to cart
            if ($quantity < 1) {
                $messages[] = ['type' => 'error', 'text' => 'Please choose at least one item to add to cart.'];
            } elseif ($quantity > $stock) {
                $messages[] = ['type' => 'error', 'text' => 'Requested quantity not available.'];
            } else {

                $unitPrice = (float) $product['price'];

                // Initialize cart array if it doesn't exist
                if (!isset($_SESSION['cart'])) {
                    $_SESSION['cart'] = [];
                }
                
                // Check if product already exists in cart and update quantity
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
                        'price' => $unitPrice,
                        'image' => $product['image'],
                        'quantity' => $quantity,
                        'note' => $orderNote
                    ];
                }
                $customer_id = isset($_SESSION['customer_id']) ? (int)$_SESSION['customer_id'] : 1;
$product_id = (int)$product['product_id'];
if (!isset($_SESSION['customer_id'])) {
    header("Location: Login.php");
    exit();
}
$cart_sql = "SELECT cart_id FROM cart WHERE customer_id = ?";
$cart_stmt = $conn->prepare($cart_sql);
$cart_stmt->bind_param("i", $customer_id);
$cart_stmt->execute();
$cart_result = $cart_stmt->get_result();

if ($cart_result->num_rows > 0) {
    $cart_row = $cart_result->fetch_assoc();
    $cart_id = $cart_row['cart_id'];
} else {
    $create_cart_sql = "INSERT INTO cart (customer_id) VALUES (?)";
    $create_cart_stmt = $conn->prepare($create_cart_sql);
    $create_cart_stmt->bind_param("i", $customer_id);
    $create_cart_stmt->execute();
    $cart_id = $conn->insert_id;
}

$check_item_sql = "SELECT cart_item_id, quantity FROM cart_items WHERE cart_id = ? AND product_id = ?";
$check_item_stmt = $conn->prepare($check_item_sql);
$check_item_stmt->bind_param("ii", $cart_id, $product_id);
$check_item_stmt->execute();
$check_item_result = $check_item_stmt->get_result();

if ($check_item_result->num_rows > 0) {
    $item_row = $check_item_result->fetch_assoc();
    $new_quantity = $item_row['quantity'] + $quantity;

    $update_item_sql = "UPDATE cart_items SET quantity = ? WHERE cart_item_id = ?";
    $update_item_stmt = $conn->prepare($update_item_sql);
    $update_item_stmt->bind_param("ii", $new_quantity, $item_row['cart_item_id']);
    $update_item_stmt->execute();
} else {
    $insert_item_sql = "INSERT INTO cart_items (cart_id, product_id, quantity) VALUES (?, ?, ?)";
    $insert_item_stmt = $conn->prepare($insert_item_sql);
    $insert_item_stmt->bind_param("iii", $cart_id, $product_id, $quantity);
    $insert_item_stmt->execute();
}
                

                $_SESSION['cart_success'] = true;
                header('Location: ProductDetails.php?id=' . $postProductId);
                exit;
            }
        }

    }
}

if (!$product && $productId) {
    $product = loadProduct($conn, $productId);
}

if ($product && $customerId) {
    $wishStmt = $conn->prepare('SELECT 1 FROM wishlists WHERE customer_id = ? AND product_id = ? LIMIT 1');
    $wishStmt->bind_param('ii', $customerId, $product['product_id']);
    $wishStmt->execute();
    $wishResult = $wishStmt->get_result();
    $isWishlisted = $wishResult && $wishResult->num_rows > 0;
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

$showCartSuccess = isset($_SESSION['cart_success']) && $_SESSION['cart_success'];
$showNoteSuccess = isset($_SESSION['note_success']) && $_SESSION['note_success'];
unset($_SESSION['cart_success'], $_SESSION['note_success']);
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
        .modal-close-btn {
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            background: none;
            border: none;
            font-size: 1.4rem;
            color: #44423f;
            cursor: pointer;
            line-height: 1;
        }
        .modal-close-btn:hover {
            color: #000000;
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

<?php include '../components/navbar.php'; ?>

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
                $specValue = $product['category'] === 'Flowers' ? '12 premium long-stem picks' : 'Serves 8-10 people';
                $careHeading = $product['category'] === 'Flowers' ? 'Flowers Care' : 'Cake Care';
                $careItems = $product['category'] === 'Flowers' ? [
                    'Trim 2-3 cm from stems at a diagonal before placing in water.',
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
                                <button type="button" class="qty-btn" id="decrease-qty">&#8722;</button>                                <span class="qty-display" id="qty-display"><?= $quantity ?></span>
                                <button type="button" class="qty-btn" id="increase-qty">+</button>
                            </div>
                            <?php $stockStatus = getStockStatusLabel((int)$product['stock']); ?>
                            <p class="product-status-label <?= $stockStatus['class'] ?>"><?= $stockStatus['label'] ?></p>
                        </div>

                        <div class="product-actions">
                            <button type="submit" name="add_to_cart" class="secondary-button add-to-cart" <?= $stock <= 0 ? 'disabled' : '' ?>>ADD TO CART</button>
                            <button type="button" id="wishlistToggleButton" class="secondary-button <?= $isWishlisted ? 'wishlist-active' : '' ?>" onclick="toggleWishlist(<?= (int)$product['product_id'] ?>, this)"><?= $isWishlisted ? 'REMOVE FROM WISHLIST' : 'ADD TO WISHLIST' ?></button>
                            <button type="button" id="help-toggle" class="secondary-button">Help ?</button>
                            <a href="HomePage.php" class="secondary-button">Back to Homepage</a>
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
                            <button type="button" class="modal-close-btn" aria-label="Close">&times;</button>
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
                            <button type="button" class="modal-close-btn" aria-label="Close">&times;</button>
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
                            <td><?= $product['category'] === 'Flowers' ? '7-10 days with proper care' : '2-3 days refrigerated' ?></td>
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
        const helpModalClose = document.querySelector('#help-modal-overlay .modal-close-btn');
        const productForm = document.querySelector('.product-form');
        const maxStock = <?= isset($product) ? (int)$product['stock'] : 0 ?>;

        function updateQuantity(value) {

            let quantity = parseInt(qtyInput.value, 10) || 1;

            quantity = quantity + value;

            if (quantity < 1) {
                quantity = 1;
            }

            if (quantity > maxStock) {
                quantity = maxStock;

                showInfoModal('You cannot add more than the available stock.');
            }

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
                showInfoModal('Quantity must be between 1 and the available stock.');            }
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
        const successModalClose = document.querySelector('#success-modal-overlay .modal-close-btn');
        const successModalMessage = document.getElementById('success-modal-message');

        // Show success modal if session indicates success
        <?php if ($showCartSuccess): ?>
            successModalMessage.textContent = 'Added to cart successfully';
            successModalOverlay.style.display = 'flex';
        <?php endif; ?>

        <?php if ($showNoteSuccess): ?>
            successModalMessage.textContent = 'Your note has been saved for checkout';
            successModalOverlay.style.display = 'flex';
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


