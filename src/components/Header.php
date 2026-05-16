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



<header>
    <h1>Bloom &amp; Bake</h1>

    <nav>
        <a href="HomePage.php" class="<?php echo $currentPage == 'HomePage.php' ? 'active' : ''; ?>">Home</a>
        <a href="Flowers.php"  class="<?php echo $currentPage == 'Flowers.php'  ? 'active' : ''; ?>">Flowers</a>
        <a href="Cakes.php"    class="<?php echo $currentPage == 'Cakes.php'    ? 'active' : ''; ?>">Cakes</a>
        <a href="../pages/Wishlist.php"    class="<?php echo $currentPage == 'Wishlist.php'    ? 'active' : ''; ?>">Wishlist</a>
    </nav>

    <div class="header-actions">

        <div class="cart-icon">
            <img src="../assets/icons/shopping-cart.png" alt="Cart">
            <a href="Checkout.php">Checkout</a>
        </div>

        <div class="user-icon">
            <img src="../assets/icons/user.png" alt="User Icon">
            <?php if (isset($_SESSION['customer_name'])): ?>
                <a href="Profile.php" class="login-link" style="text-decoration: none; font-weight: bold;">
                    Hi, <?php echo htmlspecialchars($_SESSION['customer_name']); ?>
                </a>
                <a href="../actions/Logout.php" class="customer-logout-btn">Logout</a>
            <?php else: ?>
                <a href="Login.php" class="login-link">Login</a>
            <?php endif; ?>
        </div>

    </div>
</header>