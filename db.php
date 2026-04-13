<?php
$conn = mysqli_connect("localhost", "root", "", "bloom_bake");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>