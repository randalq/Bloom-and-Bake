<?php
/*
    Name: Renad Ali Alqahtani - 2230004629
    Purpose: Display all products saved to the logged-in customer's wishlist.
    Wishlist items are loaded from the database and removed via AJAX.
*/

session_start();
require_once '../data/DbConnection.php';

// Sanitizes output to prevent XSS attacks
function clean($value) {
    return htmlspecialchars(trim(str_replace(["\r", "\n"], '', $value)), ENT_QUOTES, 'UTF-8');
}

// Returns the product image path, or a default image if not found
function imageUrl($image, $category) {
    $image = trim(str_replace(["\r", "\n"], '', $image));
    $file = __DIR__ . '/../assets/images/' . $image;
    if ($image && file_exists($file)) {
        return '../assets/images/' . rawurlencode($image);
    }
    return $category === 'Flowers' ? '../assets/images/flower-1.jpeg' : '../assets/images/cake-1.jpeg';
}

// Initialize page variables and fetch wishlist products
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
   
</head>

<body>
    <?php include '../components/Navbar.php'; ?>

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
                            // Extract and clean product fields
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

    <?php include '../components/Footer.php'; ?>
</body>

</html>