<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bloom_bake";
<<<<<<< HEAD
$port = 3306;
=======
$conn = new mysqli($servername, $username, $password, $dbname, 3307);
>>>>>>> 92e709cc904944fcce74294c61769b9f740ecad2

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
<<<<<<< HEAD

?> 
=======
?>
>>>>>>> 92e709cc904944fcce74294c61769b9f740ecad2
