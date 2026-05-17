<?php
/*
    Members: Rand Alqarni and Muneera Alkhaldi
*/
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "bloom_bake";
$conn = new mysqli($servername, $username, $password, $dbname, 3306);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?> 
