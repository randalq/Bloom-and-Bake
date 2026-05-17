<?php
/*
    Name: Dema Alghamdi
    Purpose: Displays the main admin dashboard with navigation 
    to Users, Orders, and Products pages.
*/

session_start();

// Make sure only logged-in admins can access the dashboard

if (!isset($_SESSION['admin_username'])) {
    header("Location: Login.php");
    exit();
}

// Get the logged-in admin username from the session

$adminName = $_SESSION['admin_username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="../assets/Style.css">

    <script src="../assets/script.js" defer></script>
    <script src="../assets/accessibility.js" defer></script>
</head>

<body>

    <main class="dashboard-page">

        <header class="dashboard-header">

            <div class="dashboard-header-text">

                <h1>
                    Welcome, <?php echo $adminName; ?>
                </h1>

                <p>Bloom &amp; Bake Admin Panel</p>

            </div>
            
            <!-- Logout button for ending the admin session -->
            <div class="dashboard-header-action">
                <a href="/Bloom-Bake/src/actions/Logout.php" class="customer-logout-btn">Logout</a>
            </div>

        </header>

        <!-- Dashboard navigation cards -->
        <section class="dashboard-sections">

            <a href="Users.php" class="dashboard-card">
                <h2>Users</h2>
            </a>

            <a href="Orders.php" class="dashboard-card">
                <h2>Orders</h2>
            </a>

            <a href="Products.php" class="dashboard-card">
                <h2>Products</h2>
            </a>

        </section>

    </main>

</body>
</html>

