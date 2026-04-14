<?php
/*
    Member: Dema Alghamdi
    Purpose: Handles admin login by checking username and password from the 
    database and creating a session on success.
*/
session_start();
include '../data/DbConnection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['admin'] = $username;
        header("Location: AdminDashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<?php include '../layouts/MainLayout.php'; renderHeader("Admin Login"); ?>

<h2>Admin Login</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Login</button>
</form>

<?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<?php renderFooter(); ?>