<?php
include '../data/DbConnection.php';

/*
    Name: Renad Ali Alqahtani - 2230004629
    Purpose: Display all flower products from the database with images, names, prices, and stock information.
    Allows users to view product details, add items to cart, and manage their shopping experience.
*/
session_start();
require_once '../data/DbConnection.php';

// Fetch all flower products from the database
$category = 'Flowers';
$stmt = $conn->prepare('SELECT * FROM products WHERE TRIM(category) = ?');
$stmt->bind_param('s', $category);
$stmt->execute();
$products = $stmt->get_result();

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
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flowers</title>
    <link rel="stylesheet" href="../assets/Style.css">
    <script src="../assets/script.js" defer></script>
    <script src="../assets/accessibility.js" defer></script>
    
</head>

<body>

<?php include '../components/Navbar.php'; ?>

    <main>
        <section class="category-section" id="flowers">
            <header class="category-section-header">
                <h2 class="section-heading">Flowers</h2>
                <p class="section-description">Explore our curated collection of premium flowers for any occasion.</p>
            </header>

            <?php if ($products && $products->num_rows > 0): ?>
                <ul class="category-grid">
                    <?php while ($product = $products->fetch_assoc()): ?>
                        <?php
                            // Extract and clean product fields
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
                            <?php endif; ?>
                            <figure class="image-card">
                                <a href="ProductDetails.php?id=<?= $productId ?>">
                                    <img src="<?= $image ?>" alt="<?= $name ?>">
                                </a>
                                <button type="button" class="product-help-icon" aria-label="Product help">ℹ</button>
                                <div class="product-help-popup"><?= $description ?></div>
                            </figure>
                            <div class="product-details">
                                <div class="name-price">
                                    <h4 class="product-name"><?= $name ?></h4>
                                    <p class="product-price"><?= $price ?> SAR</p>
                                </div>
                                <p class="description"><?= $description ?></p>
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

    <?php include '../components/Footer.php'; ?>

    
</body>

</html>