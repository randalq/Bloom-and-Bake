<?php
/*
    Name: Dema Alghamdi
    Purpose: Allows customers to create a new account and stores their
    information in the database with validation messages.
*/

session_start();
include '../data/DbConnection.php';

// Prepare default values for form fields and error messages

$customer_name = "";
$password = "";
$customer_phone = "";
$customer_email = "";
$customer_address = "";

$name_error = "";
$password_error = "";
$phone_error = "";
$email_error = "";
$address_error = "";
$general_error = "";

// Handle signup form submission and validate customer inputs

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_name = trim($_POST['customer_name']);
    $password = trim($_POST['password']);
    $customer_phone = trim($_POST['customer_phone']);
    $customer_email = trim($_POST['customer_email']);
    $customer_address = trim($_POST['customer_address']);

    if (empty($customer_name)) {
        $name_error = "Please enter your full name.";
    } elseif (!preg_match("/^[A-Za-z\s]+$/", $customer_name)) {
        $name_error = "Full name must contain alphabet letters only.";
    }

    if (empty($password)) {
        $password_error = "Please enter a password.";
    } elseif (strlen($password) < 6) {
        $password_error = "Password must be at least 6 characters.";
    }

    if (empty($customer_phone)) {
        $phone_error = "Please enter your phone number.";
    } elseif (!preg_match("/^05[0-9]{8}$/", $customer_phone)) {
        $phone_error = "Phone number must start with 05 and contain exactly 10 digits.";
    }

    if (empty($customer_email)) {
        $email_error = "Please enter your email.";
    } elseif (!filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
        $email_error = "Please enter a valid email address.";
    }

    if (empty($customer_address)) {
        $address_error = "Please enter your national address.";
    } elseif (!preg_match("/^[A-Za-z]{4}[0-9]{4}$/", $customer_address)) {
        $address_error = "National address must be 4 letters followed by 4 numbers. Example: AAAA1111";
    }

    if (
        empty($name_error) &&
        empty($password_error) &&
        empty($phone_error) &&
        empty($email_error) &&
        empty($address_error)
    ) {

        $check_sql = "SELECT * FROM customers
                      WHERE customer_name = '$customer_name'
                      OR customer_email = '$customer_email'";

        $check_result = $conn->query($check_sql);

        if ($check_result->num_rows > 0) {

            $general_error = "Username or email already exists.";

        } else {

           $hashed_password = password_hash($password, PASSWORD_DEFAULT);

         $sql = "INSERT INTO customers 
         (customer_name, Password, customer_phone, customer_email, customer_address)

         VALUES 

         ('$customer_name', '$hashed_password', '$customer_phone', '$customer_email', '$customer_address')";

            if ($conn->query($sql) === TRUE) {

           $_SESSION['signup_success'] = true;
            header("Location: Login.php");
            exit();

            } else {

                $general_error = "Error: " . $conn->error;

            }
        }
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

        <?php if (!empty($general_error)) { ?>
            <p class="error-message"><?php echo $general_error; ?></p>
        <?php } ?>

        <form class="login-form" method="POST" novalidate>

            <div class="form-group">

                <label for="customer_name">Full Name</label>

                <input 
                    type="text" 
                    id="customer_name" 
                    name="customer_name" 
                    placeholder="Your name"
                    value="<?php echo $customer_name; ?>"
                >

                <p class="error-message"><?php echo $name_error; ?></p>

            </div>

            <div class="form-group">

                <label for="password">Password</label>

                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="At least 6 characters"
                    value="<?php echo $password; ?>"
                >

                <p class="error-message"><?php echo $password_error; ?></p>

            </div>

            <div class="form-group">

                <label for="customer_phone">Phone Number</label>

                <input 
                    type="tel" 
                    id="customer_phone" 
                    name="customer_phone" 
                    placeholder="05XXXXXXXX"
                    value="<?php echo $customer_phone; ?>"
                >

                <p class="error-message"><?php echo $phone_error; ?></p>

            </div>

            <div class="form-group">

                <label for="customer_email">Email</label>

                <input 
                    type="email" 
                    id="customer_email" 
                    name="customer_email" 
                    placeholder="example@email.com"
                    value="<?php echo $customer_email; ?>"
                >

                <p class="error-message"><?php echo $email_error; ?></p>

            </div>

            <div class="form-group">

                <label for="customer_address">National Address</label>

                <input 
                    type="text" 
                    id="customer_address" 
                    name="customer_address" 
                    placeholder="AAAA1111"
                    value="<?php echo $customer_address; ?>"
                >

                <p class="error-message"><?php echo $address_error; ?></p>

            </div>

            <button type="submit" class="secondary-button">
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