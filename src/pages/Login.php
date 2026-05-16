<?php
/*
    Name: Dema Alghamdi
    Purpose: Displays one login page for both customers and 
    admins and redirects each user to the correct page.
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
    <div id="signup-success-overlay" style="
        display:flex;
        position:fixed;
        inset:0;
        background:rgba(0,0,0,0.35);
        z-index:9999;
        align-items:center;
        justify-content:center;
    ">
        <div style="
            background:#ffffff;
            border-radius:24px;
            padding:2.5rem 3rem;
            width:min(420px,90%);
            text-align:center;
            box-shadow:0 8px 32px rgba(123,104,93,0.15);
            display:flex;
            flex-direction:column;
            align-items:center;
            gap:1rem;
            border:1px solid #e7dfd5;
        ">
            <div style="
                width:60px;height:60px;
                background-color:#8B9E80;
                border-radius:50%;
                display:flex;
                align-items:center;
                justify-content:center;
                font-size:28px;
                color:#ffffff;
            ">✓</div>

            <h3 style="font-size:22px;font-weight:normal;color:#4a3a30;margin:0;">Account Created!</h3>

            <p style="font-size:14px;color:#7b685d;margin:0;line-height:1.6;">
                Your account has been created successfully.<br>You can now log in.
            </p>

            <button onclick="document.getElementById('signup-success-overlay').style.display='none'"
                style="
                    margin-top:0.5rem;
                    padding:11px 28px;
                    background-color:#8B9E80;
                    color:#ffffff;
                    border:none;
                    border-radius:999px;
                    font-size:14px;
                    font-weight:600;
                    font-family:Georgia,'Times New Roman',serif;
                    cursor:pointer;
                    letter-spacing:0.5px;
                    transition:background-color 0.3s;
                "
                onmouseover="this.style.backgroundColor='#788a70'"
                onmouseout="this.style.backgroundColor='#8B9E80'"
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