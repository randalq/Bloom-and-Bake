<?php
/*
    Members: Rand Alqarni and Muneera Alkhaldi
*/
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bloom_bake";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?> 
