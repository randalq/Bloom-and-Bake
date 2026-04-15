<?php
// Member: Shaden Alqahtani
// NavBar Component:
// The goal is to reuse it without repeating code.
?>

<!-- 
Header Section:
 goal is to provide branding and navigation.
- Website name (Bloom & Bake)
- Navigation menu to move between pages
- Cart icon with checkout link
-->

<header>
    <h1>Bloom & Bake</h1>

    <nav>
        <a href="/src/pages/HomePage.php">Home</a>
        <a href="/src/pages/Flowers.php">Flowers</a>
        <a href="/src/pages/Cakes.php">Cakes</a>
        <a href="/src/pages/About.php">About</a>
        <a href="/src/pages/Contact.php">Contact</a>
    </nav>

    <div class="cart-icon"> 🛒
        <a href="/src/pages/Checkout.php">Checkout</a>
    </div>
</header>