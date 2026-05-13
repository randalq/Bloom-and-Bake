
<!-- -- Members: Muneera Alkhaldi , Rand Alqarni
-- Purpose: Initialize the database structure and support dynamic inventory management. -->
<?php
$servername = "localhost";
$username = "root";
$password = ""; // Default XAMPP password is empty
$dbname = "bloom_bake";
$port = 3307;

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>