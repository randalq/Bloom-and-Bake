<!-- Member: Shaden Alqahtani -->
<!-- 
Header Section:
goal is to provide branding and navigation.
- Website name (Bloom & Bake)
- Navigation menu to move between pages
- Cart icon with checkout link
- User login / logout link
-->
<!-- Member: Shaden Alqahtani -->
<!-- 
Header Section:
goal is to provide branding and navigation.
- Website name (Bloom & Bake)
- Navigation menu to move between pages
- Cart icon with checkout link
- User login / logout link
-->

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$basePath = "/Bloom-Bake/src/pages/";
$actionPath = "/Bloom-Bake/src/actions/";
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<link rel="stylesheet" href="/Bloom-Bake/src/assets/Style.css">

<header>
    <h1>Bloom &amp; Bake</h1>

    <nav>
        <a href="<?php echo $basePath; ?>HomePage.php" class="<?= $currentPage == 'HomePage.php' ? 'active' : '' ?>">Home</a>
        <a href="<?php echo $basePath; ?>Flowers.php"  class="<?= $currentPage == 'Flowers.php'  ? 'active' : '' ?>">Flowers</a>
        <a href="<?php echo $basePath; ?>Cakes.php"    class="<?= $currentPage == 'Cakes.php'    ? 'active' : '' ?>">Cakes</a>
        <a href="<?php echo $basePath; ?>Wishlist.php" class="<?= $currentPage == 'Wishlist.php' ? 'active' : '' ?>">Wishlist</a>
    </nav>

    <div class="header-actions">
        <div class="cart-icon">
            <img src="/Bloom-Bake/src/assets/icons/shopping-cart.png" alt="Cart">
            <a href="<?php echo $basePath; ?>Checkout.php">Checkout</a>
        </div>

        <div class="user-icon">
            <img src="/Bloom-Bake/src/assets/icons/user.png" alt="User Icon">
            <?php if (isset($_SESSION['customer_name'])): ?>
                <a href="<?php echo $basePath; ?>Login.php" class="login-link">
                    Hi, <?= htmlspecialchars($_SESSION['customer_name']); ?>
                </a>
                <a href="/Bloom-Bake/src/actions/Logout.php" class="customer-logout-btn">Logout</a>
            <?php else: ?>
                <a href="<?php echo $basePath; ?>Login.php" class="login-link">Login</a>
            <?php endif; ?>
        </div>
    </div>
</header>