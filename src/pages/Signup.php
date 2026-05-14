<?php
/*
    Name: Dema Alghamdi
    Purpose: Allows customers to create a new account and stores their
    information in the database.
*/

include '../data/DbConnection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_name = $_POST['customer_name'];
    $password = $_POST['password'];
    $customer_phone = $_POST['customer_phone'];
    $customer_email = $_POST['customer_email'];
    $customer_address = $_POST['customer_address'];

    $sql = "INSERT INTO customers 
    (customer_name, Password, customer_phone, customer_email, customer_address)

    VALUES 

    ('$customer_name', '$password', '$customer_phone', '$customer_email', '$customer_address')";

    if ($conn->query($sql) === TRUE) {

        echo "
        <script>
            alert('Account created successfully');
            window.location.href='Login.php';
        </script>
        ";

    } else {

        echo "Error: " . $conn->error;

    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>

    <link rel="stylesheet" href="../assets/Style.css">
    <script src="../assets/script.js" defer></script>
    <script src="../assets/accessibility.js" defer></script>
</head>

<body>

<main class="login-page">

    <section class="login-card">

        <div class="login-logo">
            <img src="../assets/images/Blom&Bake.jpg" alt="Bloom & Bake Logo">
        </div>

        <div class="login-header">
            <h1>Bloom &amp; Bake</h1>
            <h2>Create Account</h2>
        </div>

        <form class="login-form" method="POST">

            <div class="form-group">

                <label for="customer_name">Full Name</label>

                <input 
                    type="text" 
                    id="customer_name" 
                    name="customer_name" 
                    placeholder="Your name"
                    required
                >

            </div>

            <div class="form-group">

                <label for="password">Password</label>

                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="At least 6 characters"
                    minlength="6"
                    required
                >

            </div>

            <div class="form-group">

                <label for="customer_phone">Phone Number</label>

                <input 
                    type="tel" 
                    id="customer_phone" 
                    name="customer_phone" 
                    placeholder="05XXXXXXXX"
                    pattern="05[0-9]{8}"
                    required
                >

            </div>

            <div class="form-group">

                <label for="customer_email">Email</label>

                <input 
                    type="email" 
                    id="customer_email" 
                    name="customer_email" 
                    placeholder="example@email.com"
                    required
                >

            </div>

            <div class="form-group">

                <label for="customer_address">Address</label>

                <input 
                    type="text" 
                    id="customer_address" 
                    name="customer_address" 
                    placeholder="City, District, Street"
                    required
                >

            </div>

            <button type="submit">
                Sign Up
            </button>

            <p>
                Already have an account?
                <a href="Login.php">Login</a>
            </p>

        </form>

    </section>

</main>

</body>
</html>

