<?php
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

function loadProduct($conn, $id) {
    $stmt = $conn->prepare('SELECT * FROM products WHERE product_id = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result ? $result->fetch_assoc() : null;
}

$productId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$postProductId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
$product = null;
$messages = [];
$quantity = 1;
$orderNote = $_SESSION['order_note'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $postProductId) {
    $product = loadProduct($conn, $postProductId);
    if (isset($_POST['order_note'])) {
        $_SESSION['order_note'] = trim($_POST['order_note']);
    }
    $orderNote = $_SESSION['order_note'] ?? '';
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
    $quantity = $quantity && $quantity > 0 ? $quantity : 1;

    if (!$product) {
        $messages[] = ['type' => 'error', 'text' => 'Product not found.'];
    } else {
        if (isset($_POST['add_to_cart'])) {
            $stock = (int) $product['stock'];
            $existing = isset($_SESSION['cart'][$product['product_id']]) ? (int) $_SESSION['cart'][$product['product_id']] : 0;
            if ($quantity < 1) {
                $messages[] = ['type' => 'error', 'text' => 'Please choose at least one item to add to cart.'];
            } elseif ($existing + $quantity > $stock) {
                $messages[] = ['type' => 'error', 'text' => 'Requested quantity exceeds available stock.'];
            } else {
                $_SESSION['cart'][$product['product_id']] = $existing + $quantity;
                $messages[] = ['type' => 'success', 'text' => 'Added to cart successfully.'];
            }
        }
        if (isset($_POST['add_to_wishlist'])) {
            if (!isset($_SESSION['wishlist'])) {
                $_SESSION['wishlist'] = [];
            }
            if (!in_array($product['product_id'], $_SESSION['wishlist'], true)) {
                $_SESSION['wishlist'][] = $product['product_id'];
                $messages[] = ['type' => 'success', 'text' => 'Added to your wishlist.'];
            } else {
                $messages[] = ['type' => 'info', 'text' => 'This item is already in your wishlist.'];
            }
        }
        if (isset($_POST['save_note'])) {
            $messages[] = ['type' => 'success', 'text' => 'Your note has been saved for checkout.'];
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
                        <div class="image-card">
                            <img id="main-img" src="<?= $image ?>" alt="<?= $name ?>">
                        </div>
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

                    <div id="help-panel" class="help-panel" style="display: none; margin-top: 1rem;">
                        <h4>How to use this page</h4>
                        <ul>
                            <li>Use the quantity buttons to choose how many items you want.</li>
                            <li>Click Add to Cart to save this product in your shopping cart.</li>
                            <li>Wishlist keeps favorites for later while you continue browsing.</li>
                            <li>Delivery is free on orders over 150 SAR and same-day for morning orders.</li>
                        </ul>
                    </div>
                </article>

            </div>

            <section class="tabs-section">
                <section class="tab-content">
                    <h3 class="tab-heading">Specifications</h3>
                    <table class="specs-table">
                        <tr>
                            <td class="spec-label"><?= $specLabel ?></td>
                            <td><?= $specValue ?></td>
                        </tr>
                        <tr>
                            <td class="spec-label">Dimensions</td>
                            <td>Approx. 30 cm tall, 25 cm wide</td>
                        </tr>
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
                                <button type="button" class="product-help-icon" aria-label="Product help">ℹ</button>
                                    <div class="product-help-popup">Click View Details to see more info and add to cart.</div>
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
        const helpPanel = document.getElementById('help-panel');

        function updateQuantity(value) {
            let quantity = parseInt(qtyInput.value, 10) || 1;
            quantity = Math.max(1, quantity + value);
            qtyInput.value = quantity;
            qtyDisplay.textContent = quantity;
        }

        decreaseButton?.addEventListener('click', () => updateQuantity(-1));
        increaseButton?.addEventListener('click', () => updateQuantity(1));

        helpToggle?.addEventListener('click', () => {
            if (!helpPanel) return;
            helpPanel.style.display = helpPanel.style.display === 'block' ? 'none' : 'block';
        });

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
