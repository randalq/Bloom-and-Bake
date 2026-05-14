<!-- Member: Shaden Alqahtani -->
<!-- This page introduces the website and shows featured products. -->

<?php 
session_start();
include '../data/DbConnection.php'; 
?>
<!DOCTYPE html>
<html lang="en">
 

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Bloom & Bake</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/Style.css">
    <script src="../assets/script.js" defer></script>
    <script src="../assets/accessibility.js" defer></script>
</head>

<body>

<?php include '../components/Header.php'; ?>

    <main>
        <section class="hero-section">
            <div class="hero-content">
                <span class="hero-subtitle">2026 Collection</span>
                <h2 class="hero-heading">Welcome to<br>Bloom &amp; Bake</h2>
                <p class="hero-description">Experience the perfect blend of beautiful blooms and delicious bakes. Elevate your celebrations with gifts that tell a story.</p>
                <div class="hero-buttons">
                    <a href="Flowers.php" class="primary-btn">Shop Flowers</a>
                    <a href="Cakes.php" class="secondary-btn-outline">Shop Cakes</a>
                </div>
            </div>
        </section>

        <section class="category-section">
            <header class="category-section-header">
                <h2 class="section-heading">Featured</h2>
            </header>

            <ul class="category-grid">
                <li class="product-card">
                    <span class="best-seller">FEATURED</span>
                    <figure>
                    <a href="ProductDetails.php?id=521">
                            <img src="../assets/images/product-521.jpeg" alt="Red Rose Bouquet">
                        </a>
                    </figure>
                    <div class="product-details">
                        <div class="name-price">
                            <h4 class="product-name">Red Rose Bouquet</h4>
                            <p class="product-price">150 SAR</p>
                        </div>
                        <button class="secondary-button">ADD TO CART</button>
                    </div>
                </li>

                <li class="product-card">
                    <span class="best-seller">FEATURED</span>
                    <figure>
                    <a href="ProductDetails.php?id=887">
                            <img src="../assets/images/product-887.jpeg" alt="Chocolate Cake">
                        </a>
                    </figure>
                    <div class="product-details">
                        <div class="name-price">
                            <h4 class="product-name">Chocolate Cake</h4>
                            <p class="product-price">220 SAR</p>
                        </div>
                        <button class="secondary-button">ADD TO CART</button>
                    </div>
                </li>
            </ul>
        </section>

        <section class="category-section">
            <header class="category-section-header">
                <h2 class="section-heading">Our Collection</h2>
                <p class="section-description">Hand-picked flowers and delicious cakes for your loved ones in KSA.</p>
            </header>

            <ul class="category-grid">
                <li class="product-card">
                    <figure>
                    <a href="ProductDetails.php?id=543">
                            <img src="../assets/images/product-543.jpeg" alt="Blush Peony Bouquet">
                        </a>
                    </figure>
                    <div class="product-details">
                        <div class="name-price">
                            <h4 class="product-name">Blush Peony Bouquet</h4>
                            <p class="product-price">220 SAR</p>
                        </div>
                        <button class="secondary-button">ADD TO CART</button>
                    </div>
                </li>

                <li class="product-card">
                    <figure>
                    <a href="ProductDetails.php?id=521">
                            <img src="../assets/images/product-521.jpeg" alt="Red Rose Bouquet">
                        </a>
                    </figure>
                    <div class="product-details">
                        <div class="name-price">
                            <h4 class="product-name">Red Rose Bouquet</h4>
                            <p class="product-price">150 SAR</p>
                        </div>
                        <button class="secondary-button">ADD TO CART</button>
                    </div>
                </li>

                <li class="product-card">
                    <figure>
                    <a href="ProductDetails.php?id=577">
                            <img src="../assets/images/product-577.jpeg" alt="Peach Blossom Vase">
                        </a>
                    </figure>
                    <div class="product-details">
                        <div class="name-price">
                            <h4 class="product-name">Peach Blossom Vase</h4>
                            <p class="product-price">670 SAR</p>
                        </div>
                        <button class="secondary-button">ADD TO CART</button>
                    </div>
                </li>

                <li class="product-card">
                    <figure>
                    <a href="ProductDetails.php?id=887">
                            <img src="../assets/images/product-887.jpeg" alt="Chocolate Cake">
                        </a>
                    </figure>
                    <div class="product-details">
                        <div class="name-price">
                            <h4 class="product-name">Chocolate Cake</h4>
                            <p class="product-price">220 SAR</p>
                        </div>
                        <button class="secondary-button">ADD TO CART</button>
                    </div>
                </li>

                <li class="product-card">
                    <figure>
                    <a href="ProductDetails.php?id=226">
                            <img src="../assets/images/product-226.jpeg" alt="Caramel Wedding Cake">
                        </a>
                    </figure>
                    <div class="product-details">
                        <div class="name-price">
                            <h4 class="product-name">Caramel Wedding Cake</h4>
                            <p class="product-price">650 SAR</p>
                        </div>
                        <button class="secondary-button">ADD TO CART</button>
                    </div>
                </li>

                <li class="product-card">
                    <figure>
                    <a href="ProductDetails.php?id=554">
                            <img src="../assets/images/product-554.jpeg" alt="Birthday Cake">
                        </a>
                    </figure>
                    <div class="product-details">
                        <div class="name-price">
                            <h4 class="product-name">Birthday Cake</h4>
                            <p class="product-price">150 SAR</p>
                        </div>
                        <button class="secondary-button">ADD TO CART</button>
                    </div>
                </li>
            </ul>
        </section>

    </main>

    <?php include '../components/Footer.php'; ?>
</body>

</html>

