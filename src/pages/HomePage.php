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
</main>

<?php renderFooter(); ?>