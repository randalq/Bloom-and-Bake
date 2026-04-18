
<!-- -- Members: Muneera Alkhaldi , Rand Alqarni
-- Purpose: Initialize the database structure and support dynamic inventory management. -->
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

function addProduct($conn, $name, $category, $description, $price, $stock, $imageName) {
    $sql = "INSERT INTO products (product_name, category, description, price, stock, image) 
            VALUES ('$name', '$category', '$description', $price, $stock, '$imageName')";
    return $conn->query($sql);
}

// 2. Function to Delete a product (Member 6 - Task 2)
function deleteProduct($conn, $id) {
    $sql = "DELETE FROM products WHERE product_id = $id";
    return $conn->query($sql);
}

// 3. Function to Update product details (Member 6 - Task 1)
function updateProduct($conn, $id, $name, $category, $description, $price, $stock, $imageName) {
    $sql = "UPDATE products SET 
            product_name='$name', category='$category', description='$description', 
            price=$price, stock=$stock, image='$imageName' 
            WHERE product_id=$id";
    return $conn->query($sql);
}
?>