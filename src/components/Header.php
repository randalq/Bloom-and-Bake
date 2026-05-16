<!-- Member: Shaden Alqahtani -->
<!-- 
Header Section:
goal is to provide branding and navigation.
- Website name (Bloom & Bake)
- Navigation menu to move between pages
- Cart icon with checkout link
- User login / logout link
-->
<?php $currentPage = basename($_SERVER['PHP_SELF']); ?>

<link rel="stylesheet" href="/Bloom-Bake/src/assets/Style.css">

<header>
    <h1>Bloom &amp; Bake</h1>

    <nav>
        <a href="../pages/HomePage.php" class="<?php echo $currentPage == 'HomePage.php' ? 'active' : ''; ?>">Home</a>
        <a href="../pages/Flowers.php"  class="<?php echo $currentPage == 'Flowers.php'  ? 'active' : ''; ?>">Flowers</a>
        <a href="../pages/Cakes.php"    class="<?php echo $currentPage == 'Cakes.php'    ? 'active' : ''; ?>">Cakes</a>
        <a href="../pages/Wishlist.php"    class="<?php echo $currentPage == 'Wishlist.php'    ? 'active' : ''; ?>">Wishlist</a>
    </nav>

    <div class="header-actions">

        <div class="cart-icon">
            <img src="../assets/icons/shopping-cart.png" alt="">
            <a href="../pages/Checkout.php">Checkout</a>
        </div>

        <div class="user-icon">
            <img src="../assets/icons/user.png" alt="User Icon">
            <?php if (isset($_SESSION['customer_name'])): ?>
                <span class="login-link">Hi, <?php echo $_SESSION['customer_name']; ?></span>
                <a href="../actions/Logout.php" class="customer-logout-btn">Logout</a>
            <?php else: ?>
                <a href="../pages/Login.php" class="login-link">Login</a>
            <?php endif; ?>
        </div>

    </div>
</header>