<?php
// Member: Shaden Alqahtani
// CAKES PAGE:
// Displays cake products.

include '../layouts/MainLayout.php';
renderHeader("Cakes");
?>

<main>
    <h2>Cakes Collection</h2>

    <div class="product">
        <h3>Chocolate Cake</h3>
        <p>95 SAR</p>
    </div>

    <div class="product">
        <h3>Vanilla Cake</h3>
        <p>85 SAR</p>
    </div>

    <div class="product">
        <h3>Strawberry Cake</h3>
        <p>105 SAR</p>
    </div>
</main>

<?php renderFooter(); ?>