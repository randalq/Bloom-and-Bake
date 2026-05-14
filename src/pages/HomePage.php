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
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 22px rgba(0,0,0,0.12);
        }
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
    </style>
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
                    <figure class="image-card">
                        <a href="ProductDetails.php?id=521">
                            <img src="../assets/images/product-521.jpeg" alt="Red Rose Bouquet">
                        </a>
                        <button type="button" class="product-help-icon" aria-label="Product help">i</button>
                        <div class="product-help-popup">Bright and cheerful red roses, perfect for any occasion.</div>
                    </figure>
                    <div class="product-details">
                        <div class="name-price">
                            <h4 class="product-name">Red Rose Bouquet</h4>
                            <p class="product-price">150 SAR</p>
                        </div>
                        <a href="ProductDetails.php?id=521" class="secondary-button">VIEW DETAILS</a>
                    </div>
                </li>

                <li class="product-card">
                    <span class="best-seller">FEATURED</span>
                    <figure class="image-card">
                        <a href="ProductDetails.php?id=887">
                            <img src="../assets/images/product-887.jpeg" alt="Chocolate Cake">
                        </a>
                        <button type="button" class="product-help-icon" aria-label="Product help">i</button>
                        <div class="product-help-popup">Rich and decadent chocolate cake for any celebration.</div>
                    </figure>
                    <div class="product-details">
                        <div class="name-price">
                            <h4 class="product-name">Chocolate Cake</h4>
                            <p class="product-price">220 SAR</p>
                        </div>
                        <a href="ProductDetails.php?id=887" class="secondary-button">VIEW DETAILS</a>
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
                    <figure class="image-card">
                        <a href="ProductDetails.php?id=543">
                            <img src="../assets/images/product-543.jpeg" alt="Blush Peony Bouquet">
                        </a>
                        <button type="button" class="product-help-icon" aria-label="Product help">i</button>
                        <div class="product-help-popup">Beautiful blush peonies in a lovely bouquet.</div>
                    </figure>
                    <div class="product-details">
                        <div class="name-price">
                            <h4 class="product-name">Blush Peony Bouquet</h4>
                            <p class="product-price">220 SAR</p>
                        </div>
                        <a href="ProductDetails.php?id=543" class="secondary-button">VIEW DETAILS</a>
                    </div>
                </li>

                <li class="product-card">
                    <figure class="image-card">
                        <a href="ProductDetails.php?id=521">
                            <img src="../assets/images/product-521.jpeg" alt="Red Rose Bouquet">
                        </a>
                        <button type="button" class="product-help-icon" aria-label="Product help">i</button>
                        <div class="product-help-popup">Bright and cheerful red roses, perfect for any occasion.</div>
                    </figure>
                    <div class="product-details">
                        <div class="name-price">
                            <h4 class="product-name">Red Rose Bouquet</h4>
                            <p class="product-price">150 SAR</p>
                        </div>
                        <a href="ProductDetails.php?id=521" class="secondary-button">VIEW DETAILS</a>
                    </div>
                </li>

                <li class="product-card">
                    <figure class="image-card">
                        <a href="ProductDetails.php?id=577">
                            <img src="../assets/images/product-577.jpeg" alt="Peach Blossom Vase">
                        </a>
                        <button type="button" class="product-help-icon" aria-label="Product help">i</button>
                        <div class="product-help-popup">Elegant peach blossoms in a beautiful vase arrangement.</div>
                    </figure>
                    <div class="product-details">
                        <div class="name-price">
                            <h4 class="product-name">Peach Blossom Vase</h4>
                            <p class="product-price">670 SAR</p>
                        </div>
                        <a href="ProductDetails.php?id=577" class="secondary-button">VIEW DETAILS</a>
                    </div>
                </li>

                <li class="product-card">
                    <figure class="image-card">
                        <a href="ProductDetails.php?id=887">
                            <img src="../assets/images/product-887.jpeg" alt="Chocolate Cake">
                        </a>
                        <button type="button" class="product-help-icon" aria-label="Product help">i</button>
                        <div class="product-help-popup">Rich and decadent chocolate cake for any celebration.</div>
                    </figure>
                    <div class="product-details">
                        <div class="name-price">
                            <h4 class="product-name">Chocolate Cake</h4>
                            <p class="product-price">220 SAR</p>
                        </div>
                        <a href="ProductDetails.php?id=887" class="secondary-button">VIEW DETAILS</a>
                    </div>
                </li>

                <li class="product-card">
                    <figure class="image-card">
                        <a href="ProductDetails.php?id=226">
                            <img src="../assets/images/product-226.jpeg" alt="Caramel Wedding Cake">
                        </a>
                        <button type="button" class="product-help-icon" aria-label="Product help">i</button>
                        <div class="product-help-popup">Elegant caramel wedding cake perfect for special occasions.</div>
                    </figure>
                    <div class="product-details">
                        <div class="name-price">
                            <h4 class="product-name">Caramel Wedding Cake</h4>
                            <p class="product-price">650 SAR</p>
                        </div>
                        <a href="ProductDetails.php?id=226" class="secondary-button">VIEW DETAILS</a>
                    </div>
                </li>

                <li class="product-card">
                    <figure class="image-card">
                        <a href="ProductDetails.php?id=554">
                            <img src="../assets/images/product-554.jpeg" alt="Birthday Cake">
                        </a>
                        <button type="button" class="product-help-icon" aria-label="Product help">i</button>
                        <div class="product-help-popup">Colorful and fun birthday cake to make your day special.</div>
                    </figure>
                    <div class="product-details">
                        <div class="name-price">
                            <h4 class="product-name">Birthday Cake</h4>
                            <p class="product-price">150 SAR</p>
                        </div>
                        <a href="ProductDetails.php?id=554" class="secondary-button">VIEW DETAILS</a>
                    </div>
                </li>
            </ul>
        </section>

    </main>

    <?php include '../components/Footer.php'; ?>
    <script>
    document.querySelectorAll('.product-help-icon').forEach(button => {
        button.addEventListener('mouseenter', () => {
            button.nextElementSibling.style.display = 'block';
        });
        button.addEventListener('mouseleave', () => {
            button.nextElementSibling.style.display = 'none';
        });
    });
    </script>
</body>

</html>