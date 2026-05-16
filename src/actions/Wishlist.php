<?php
/*
    Name: Renad Ali Alqahtani - 2230004629
    Purpose: Handle wishlist operations for the logged-in customer.
    Supports adding and removing products via POST, and fetching wishlist items via GET.
*/
session_start();
require_once '../data/DbConnection.php';

header('Content-Type: application/json; charset=UTF-8');

$customerId = isset($_SESSION['customer_id']) ? (int) $_SESSION['customer_id'] : null;
if (!$customerId) {
    echo json_encode([
        'success' => false,
        'error' => 'not_logged_in',
        'message' => 'Please log in to manage your wishlist.'
    ]);
    exit();
}

// Reads and parses JSON from the request body
function readJsonPayload() {
    $data = file_get_contents('php://input');
    if (!$data) {
        return [];
    }
    $parsed = json_decode($data, true);
    return is_array($parsed) ? $parsed : [];
}

$requestData = array_merge($_POST, readJsonPayload());

// Handle POST: add or remove a product from the wishlist
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = isset($requestData['product_id']) ? (int) $requestData['product_id'] : 0;
    if ($productId <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product selection.']);
        exit();
    }

    $stmt = $conn->prepare('SELECT wishlist_id FROM wishlists WHERE customer_id = ? AND product_id = ? LIMIT 1');
    $stmt->bind_param('ii', $customerId, $productId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $deleteStmt = $conn->prepare('DELETE FROM wishlists WHERE customer_id = ? AND product_id = ?');
        $deleteStmt->bind_param('ii', $customerId, $productId);
        $deleteStmt->execute();

        echo json_encode([
            'success' => true,
            'action' => 'removed',
            'message' => 'Item removed from your wishlist.'
        ]);
        exit();
    }

    $productStmt = $conn->prepare('SELECT category FROM products WHERE product_id = ? LIMIT 1');
    $productStmt->bind_param('i', $productId);
    $productStmt->execute();
    $productResult = $productStmt->get_result();
    $product = $productResult ? $productResult->fetch_assoc() : null;

    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Product could not be found.']);
        exit();
    }

    $productType = trim($product['category']);
    $insertStmt = $conn->prepare('INSERT INTO wishlists (customer_id, product_id, product_type) VALUES (?, ?, ?)');
    $insertStmt->bind_param('iis', $customerId, $productId, $productType);
    $insertStmt->execute();

    echo json_encode([
        'success' => true,
        'action' => 'added',
        'message' => 'Item added to your wishlist.'
    ]);
    exit();
}

// Handle GET: return all wishlist items for the customer
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $conn->prepare(
        'SELECT w.product_id, p.product_name, p.category AS product_type, w.created_at
         FROM wishlists w
         INNER JOIN products p ON p.product_id = w.product_id
         WHERE w.customer_id = ?
         ORDER BY w.created_at DESC'
    );
    $stmt->bind_param('i', $customerId);
    $stmt->execute();
    $result = $stmt->get_result();

    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = [
            'product_id' => (int) $row['product_id'],
            'product_name' => $row['product_name'],
            'product_type' => $row['product_type'],
            'created_at' => $row['created_at']
        ];
    }

    echo json_encode(['success' => true, 'wishlist' => $items]);
    exit();
}

http_response_code(405);
echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
exit();