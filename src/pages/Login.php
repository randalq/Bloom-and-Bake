<?php
/*
    Name: Dema Alghamdi
    Purpose: Displays one login page for both customers and 
    admins and redirects each user to the correct page.
*/

session_start();

include '../data/DbConnection.php';

// Handle login form submission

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
                     OR customer_name='$username'";

    $customer_result = $conn->query($customer_sql);

    if ($customer_result->num_rows > 0) {
        $customer = $customer_result->fetch_assoc();

        if (password_verify($password, $customer['Password'])) {
            $_SESSION['customer_id'] = $customer['customer_id'];
            $_SESSION['customer_name'] = $customer['customer_name'];
            header("Location: HomePage.php");
            exit();
        } else {
            $error = "Invalid username or password";
        }
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bloom &amp; Bake - Login</title>
    <link rel="stylesheet" href="../assets/Style.css">
    <script src="../assets/script.js" defer></script>
    <script src="../assets/accessibility.js" defer></script>
</head>

<body>

    <?php if (isset($_SESSION['signup_success'])): ?>
    <div id="signup-success-overlay" class="signup-success-overlay">

        <div class="signup-success-box">

            <div class="signup-success-icon">✓</div>

            <h3 class="signup-success-title">
                Account Created!
            </h3>

            <p class="signup-success-text">
                Your account has been created successfully.<br>
                You can now log in.
            </p>

            <button 
                class="signup-success-btn"
                onclick="document.getElementById('signup-success-overlay').style.display='none'"
            >
                Continue to Login
            </button>

        </div>

    </div>
    <?php unset($_SESSION['signup_success']); endif; ?>

    <main class="login-page">
        <section class="login-card">

            <div class="login-logo">
                <img src="../assets/images/Blom&Bake.jpg" alt="Bloom and Bake Logo">
            </div>

            <div class="login-header">
                <h1>Bloom &amp; Bake</h1>
                <h2>Login</h2>
            </div>

            <form class="login-form" method="POST">

                <div class="form-group">
                    <label for="username">Username / Email</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Enter username or email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter password"
                        required
                    >
                </div>

                <button type="submit" class="secondary-button">Login</button>

                <?php if (isset($error)): ?>
                    <p class="error-message"><?php echo $error; ?></p>
                <?php endif; ?>

                <p>
                    Don't have an account?
                    <a href="Signup.php">Create Account</a>
                </p>

            </form>
        </section>
    </main>

</body>
</html>