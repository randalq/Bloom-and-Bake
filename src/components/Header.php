<!-- Member: Shaden Alqahtani -->
<!-- 
Header Section:
goal is to provide branding and navigation.
- Website name (Bloom & Bake)
- Navigation menu to move between pages
- Cart icon with checkout link
- User login / logout link
-->
<link rel="stylesheet" href="/Bloom-Bake/src/assets/Style.css">
<header>
    <h1>Bloom & Bake</h1>

    <nav>
        <a href="../pages/HomePage.php" class="active">Home</a>
        <a href="../pages/Flowers.php">Flowers</a>
        <a href="../pages/Cakes.php">Cakes</a>
    </nav>

    <div class="header-actions">

        <div class="cart-icon">
            <img src="../assets/icons/shopping-cart.png" alt="">
            <a href="../pages/Checkout.php">Checkout</a>
        </div>

        <!-- 
        Authentication Link:
        goal is to allow the user to login or logout.
        - Shows "Login" if user is not logged in
        - Changes to "Logout" after successful login
        -->
        <div class="user-icon">
            <img src="../assets/icons/user.png" alt="User Icon">
            <a href="../pages/Login.php" id="authLink">Login</a>
        </div>
    </div>
</header>

<!-- 
Authentication Script:
goal is to control login state using localStorage.
- Checks if user is logged in
- Changes link text from Login to Logout
- Handles logout action and redirects user
-->
<script>
    const authLink = document.getElementById("authLink");

    // Check login state
    if (localStorage.getItem("isLoggedIn") === "true") {
        authLink.textContent = "Logout";
        authLink.href = "#";

        authLink.onclick = function() {
            localStorage.removeItem("isLoggedIn");
            alert("Logged out successfully");
            window.location.href = "../pages/HomePage.php";
        };
    }
</script>