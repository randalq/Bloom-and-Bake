<?php
include 'DbConnection.php';

// Function to get all products from the database
function getAllProducts($conn) {
    $sql = "SELECT * FROM products";
    $result = $conn->query($sql);
    return $result;
}

// Function to get a specific product by ID
function getProductById($conn, $id) {
    $sql = "SELECT * FROM products WHERE product_id = $id";
    $result = $conn->query($sql);
    return $result->fetch_assoc();
}

// Function to get products by category (Flowers, Cakes, etc.)
function getProductsByCategory($conn, $category) {
    $sql = "SELECT * FROM products WHERE category = '$category'";
    $result = $conn->query($sql);
    return $result;
}
?>