

<?php 
// Member : Shaden ALqahtani
//This is the PHP opening tag.
//It allows us to write server-side logic later 
// Right now it’s empty, but it's prepared for future functionality

function renderHeader($title) {
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="style.css">

</head>

<body>
   <!-- 
    This is the Header section.
    Its goal is to provide navigation and branding.
    - Our website name (Bloom & Bake)
    - Navigation menu to move between pages
    - Cart icon and checkout link for shopping functionality
    -->

    <header>
        <h1>Bloom & Bake</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="flowers.php">Flowers</a>
            <a href="cakes.php">Cakes</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
        </nav>
        <div class="cart-icon">
            🛒
            <a href="checkout.php" class="checkout-link">Checkout</a>
        </div>
    </header>
    <?php
}

function renderFooter() {
?>
<!-- 
    This is the Main section.
    It contains the main content of the page.
    Goal: is to showcase products (flowers and cakes) to users.
    -->

<main>
    <h2>Our Collection</h2>
    <p> Hand picked flowers and delicious cakes for your loved ones in KSA.</p>

 <!-- 
    Each product div represents a single item, It includes:
     Image ,Product's name, Price ,Button to view more details
    Goal: give users a quick overview and allow navigation to detailed pages
    -->

    <!--This section below display diffierent types of flowers. -->
    <div class="product">
        <img src="rose_bouquet.jpg" alt="Red Rose Bouquet">
        <h3>Red Rose Bouquet</h3>
        <p>120.00 SAR</p> 
        <button onclick="window.location.href='product-roses.php'">View Details</button>
    </div>

    <div class="product">
        <img src="tulip_basket.jpg" alt="Tulip Basket">
        <h3>Tulip Basket</h3>
        <p>150.00 SAR</p>
        <button onclick="window.location.href='product-tulips.php'">View Details</button>
    </div>

    <div class="product">
        <img src="sunflower_box.jpg" alt="Sunflower Box">
        <h3>Sunflower Box</h3>
        <p>110.00 SAR</p>
        <button onclick="window.location.href='product-sunflowers.php'">View Details</button>
    </div>

 <!-- 
    These sections below display different cake options.
    Goal: provide variety of products for users to choose from.
    -->

    <div class="product">
        <div class="product">
            <img src="chocolate_cake.jpg" alt="Chocolate Cake">
            <h3>Chocolate Cake</h3>
            <p>95.00 SAR</p>
            <button onclick="window.location.href='product-choc-cake.php'">View Details</button>
        </div>
    </div>

   
 <div class="product">
        <img src="vanilla_cake.jpg" alt="Vanilla Cake">
        <h3>Vanilla Cake</h3>
        <p>85.00 SAR</p>
        <button onclick="window.location.href='product-vanilla-cake.php'">View Details</button>
    </div>

    <div class="product">
        <img src="strawberry_cake.jpg" alt="Strawberry Cake">
        <h3>Strawberry Cake</h3>
        <p>105.00 SAR</p>
        <button onclick="window.location.href='product-strawberry-cake.php'">View Details</button>
    </div>
</main>

<!--
 This is the Footer section.
The goal is to show basic information like:
- Copyright
- Branding
- Social media reference
It appears at the bottom of the page.
-->

<footer>
    <p> &copy 2026 Bloom & Bake Gift Shop | Follow us on social media! </p>
</footer>

</body>
</html>

<?php
}
?>
