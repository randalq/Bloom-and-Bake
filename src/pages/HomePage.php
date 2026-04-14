<?php
// Member: Shaden Alqahtani
// This page introduces the website and shows featured products.

include '../layouts/MainLayout.php';
renderHeader("Home");
?>

<main>
    <h2>Welcome to Bloom & Bake</h2>
    <p>Your destination for flowers and cakes in KSA.</p>

    <!-- Featured products -->
    <div class="product">
        <h3>Red Rose Bouquet</h3>
        <p>120 SAR</p>
    </div>

    <div class="product">
        <h3>Chocolate Cake</h3>
        <p>95 SAR</p>
    </div>

    <!-- 
    Full collection section:
    The goal is to showcase all available products (flowers and cakes) in an organized way for users to browse easily.
    -->

    <h2>Our Collection</h2>
    <p>Hand-picked flowers and delicious cakes for your loved ones in KSA.</p>

    <!-- FLOWERS -->

    <div class="product">
        <img src="/src/assets/rose_bouquet.jpg" alt="Red Rose Bouquet">
        <h3>Red Rose Bouquet</h3>
        <p>120 SAR</p>
    </div>

    <div class="product">
        <img src="/src/assets/tulip_basket.jpg" alt="Tulip Basket">
        <h3>Tulip Basket</h3>
        <p>150 SAR</p>
    </div>

    <div class="product">
        <img src="/src/assets/sunflower_box.jpg" alt="Sunflower Box">
        <h3>Sunflower Box</h3>
        <p>110 SAR</p>
    </div>

    <!-- CAKES -->

    <div class="product">
        <img src="/src/assets/chocolate_cake.jpg" alt="Chocolate Cake">
        <h3>Chocolate Cake</h3>
        <p>95 SAR</p>
    </div>

    <div class="product">
        <img src="/src/assets/vanilla_cake.jpg" alt="Vanilla Cake">
        <h3>Vanilla Cake</h3>
        <p>85 SAR</p>
    </div>

    <div class="product">
        <img src="/src/assets/strawberry_cake.jpg" alt="Strawberry Cake">
        <h3>Strawberry Cake</h3>
        <p>105 SAR</p>
    </div>

</main>

<?php renderFooter(); ?>