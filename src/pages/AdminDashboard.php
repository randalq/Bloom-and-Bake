<?php
/*
    Member: Dema Alghamdi
    Purpose: Displays the admin dashboard and restricts access to 
    logged-in admins using sessions.
*/
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: AdminLogin.php");
    exit();
}
?>

<?php include '../layouts/MainLayout.php'; renderHeader("Admin Dashboard"); ?>

<h2>Welcome Admin 👑</h2>

<p>You are successfully logged in.</p>

<a href="logout.php">Logout</a>

<?php renderFooter(); ?>