<?php
/*
    Name: Dema Alghamdi
    Purpose: Displays one login page for both customers and admins and redirects each user to the correct page.
*/

session_start();

include '../data/DbConnection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check admin login
    $admin_sql = "SELECT * FROM admin 
                  WHERE username='$username' 
                  AND password='$password'";

    $admin_result = $conn->query($admin_sql);

    if ($admin_result->num_rows > 0) {
        $_SESSION['admin_username'] = $username;
        header("Location: AdminDashboard.php");
        exit();
    }

    // Check customer login
    $customer_sql = "SELECT * FROM customers 
                     WHERE customer_email='$username' 
                     AND customer_phone='$password'";

    $customer_result = $conn->query($customer_sql);

    if ($customer_result->num_rows > 0) {
        $customer = $customer_result->fetch_assoc();

        $_SESSION['customer_id'] = $customer['customer_id'];
        $_SESSION['customer_name'] = $customer['customer_name'];

        header("Location: HomePage.php");
        exit();
    }

    $error = "Invalid username or password";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bloom &amp; Bake - Login</title>
    <link rel="stylesheet" href="../assets/Style.css">

    <script>
        function loginUser(event) {
            event.preventDefault();

            var username = document.getElementById("username").value;
            var password = document.getElementById("password").value;

            var admins = [
                { username: "Muneera", password: "12345" },
                { username: "Shaden", password: "1111" },
                { username: "Ranad", password: "1212" },
                { username: "Layan", password: "121233" },
                { username: "Reema", password: "5544212" },
                { username: "Dema", password: "667732" },
                { username: "Renad", password: "656542" },
                { username: "Rand", password: "676788" }
            ];

            var isValid = false;

            for (var i = 0; i < admins.length; i++) {
                if (username === admins[i].username && password === admins[i].password) {
                    isValid = true;
                    break;
                }
            }

            if (isValid) {
                localStorage.setItem("isLoggedIn", "true");
                localStorage.setItem("adminName", username);

                window.location.href = "AdminDashboard.html";
            } else {
                alert("Invalid username or password");
            }
        }
    </script>
</head>

<body>
    <main class="login-page">
        <section class="login-card">
            <div class="login-logo">
                <img src="../assets/images/Blom&Bake.jpg" alt="Bloom and Bake Logo">
            </div>

            <div class="login-header">
                <h1>Bloom &amp; Bake</h1>
                <h2>Login</h2>
            </div>

            <form class="login-form" onsubmit="loginUser(event)">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Enter username">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter password">
                </div>

                <button type="submit" class="secondary-button">Login</button>
                <p>
                    Don’t have an account?
                    <a href="Signup.php">Create Account</a>
                </p>
            </form>
        </section>
    </main>
</body>

</html>