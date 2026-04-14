<?php
// Member: Shaden Alqahtani
// FLOWERS PAGE:
// Displays all flower products.

include '../layouts/MainLayout.php';
renderHeader("Flowers");
?>

<main>
    <h2>Flowers Collection</h2>

    <div class="product">
        <h3>Red Rose Bouquet</h3>
        <p>120 SAR</p>
    </div>

    <div class="product">
        <h3>Tulip Basket</h3>
        <p>150 SAR</p>
    </div>

    <div class="product">
        <h3>Sunflower Box</h3>
        <p>110 SAR</p>
    </div>
</main>

<?php renderFooter(); ?>
