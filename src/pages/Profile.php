<?php
/*
    Author: Rand Alqarni
    Purpose: Profile display and order history tracking 
*/
session_start();
include '../data/DbConnection.php';

// Authentication: Ensure only logged-in customers can access
if (!isset($_SESSION['customer_id'])) {
    header("Location: Login.php");
    exit();
}

$customer_id = (int)$_SESSION['customer_id'];

// Data Retrieval: Fetch customer personal information
$user_sql = "SELECT customer_name, customer_email, customer_phone FROM customers WHERE customer_id = ?";
$user_stmt = $conn->prepare($user_sql);
$user_stmt->bind_param("i", $customer_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user = $user_result->fetch_assoc();

// Data Retrieval: Fetch order history sorted by latest date
$orders_sql = "SELECT order_id, total_price, order_date, order_status FROM orders WHERE customer_id = ? ORDER BY order_date DESC";
$orders_stmt = $conn->prepare($orders_sql);
$orders_stmt->bind_param("i", $customer_id);
$orders_stmt->execute();
$orders_result = $orders_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Bloom & Bake</title>
    <link rel="stylesheet" href="../assets/Style.css">
    <link rel="stylesheet" href="../assets/ProfileStyle.css?v=<?php echo time(); ?>">
</head>
<body>

<?php include '../components/Navbar.php'; ?>

<div class="profile-wrapper">
    
    <aside class="profile-sidebar">
        <img src="../assets/icons/personalized.png" alt="User Icon" class="user-avatar">
        <h3>Account Details</h3>
        
        <div class="info-group">
            <label>Full Name</label>
            <span><?= htmlspecialchars($user['customer_name'] ?? 'Guest') ?></span>
        </div>
        <div class="info-group">
            <label>Email Address</label>
            <span><?= htmlspecialchars($user['customer_email'] ?? 'N/A') ?></span>
        </div>
        <div class="info-group">
            <label>Phone Number</label>
            <span><?= htmlspecialchars($user['customer_phone'] ?? 'Not set') ?></span>
        </div>
        <br>
        <a href="HomePage.php" class="home-btn">GO TO HOME PAGE</a>
    </aside>

    <main class="orders-content">
        <h2>My Orders History</h2>
        <p class="section-desc">Track and review your recent orders below.</p>
        
        <?php if ($orders_result->num_rows > 0): ?>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Total Price</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $orders_result->fetch_assoc()): ?>
                        <tr>
                            <td><strong>#<?= $row['order_id'] ?></strong></td>
                            <td><?= date('M d, Y', strtotime($row['order_date'])) ?></td>
                            <td><?= number_format($row['total_price'], 2) ?> SAR</td>
                            <td>
                                <?php 
                                    $status = $row['order_status'];
                                    $statusClass = 'status-pending'; // Default case

                                    // Dynamic class assignment based on database value
                                    if ($status == 'Pending') {
                                        $statusClass = 'status-pending';
                                    } elseif ($status == 'Processing') {
                                        $statusClass = 'status-processing';
                                    } elseif ($status == 'Shipped') {
                                        $statusClass = 'status-shipped';
                                    }
                                ?>
                                <span class="status-tag <?= $statusClass ?>">
                                    <?= htmlspecialchars($status) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="text-align: center; padding: 40px;">
                <p style="color: #999;">You haven't placed any orders yet.</p>
                <a href="HomePage.php" class="home-btn" style="display: inline-block; width: auto; padding: 10px 30px;">SHOP NOW</a>
            </div>
        <?php endif; ?>
    </main>
</div>

</body>
</html>