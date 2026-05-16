<?php
/*
    Name: Rand Alqarni
    Purpose: To track orders and profile information display
*/
session_start();
include '../data/DbConnection.php';


if (!isset($_SESSION['customer_id'])) {
    header("Location: Login.php");
    exit();
}

$customer_id = (int)$_SESSION['customer_id'];


$user_sql = "SELECT customer_name, customer_email, customer_phone FROM customers WHERE customer_id = ?";
$user_stmt = $conn->prepare($user_sql);
$user_stmt->bind_param("i", $customer_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user = $user_result->fetch_assoc();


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
    <style>
        .profile-wrapper {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 30px;
        }

       
        .profile-sidebar {
            background: #fff;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            height: fit-content;
            text-align: center;
        }

        .profile-sidebar img {
            width: 100px;
            margin-bottom: 15px;
            opacity: 0.7;
        }

        .profile-sidebar h3 { color: #555; margin-bottom: 20px; }
        .info-group { text-align: left; margin-bottom: 15px; border-bottom: 1px solid #f9f9f9; padding-bottom: 10px; }
        .info-group label { display: block; font-size: 12px; color: #999; text-transform: uppercase; }
        .info-group span { font-size: 15px; color: #333; font-weight: 500; }

       
        .orders-content {
            background: #fff;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .orders-content h2 { color: var(--brand-green, #8B9E80); margin-bottom: 25px; font-size: 24px; }

        .orders-table { width: 100%; border-collapse: collapse; }
        .orders-table th { text-align: left; padding: 15px; color: #aaa; font-weight: 500; border-bottom: 2px solid #f5f5f5; }
        .orders-table td { padding: 15px; border-bottom: 1px solid #f9f9f9; color: #444; }

        .status-tag {
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-pending { background: #fff8e1; color: #ffa000; }
        .status-completed { background: #e8f5e9; color: #2e7d32; }
        .status-cancelled { background: #ffebee; color: #c62828; }

        @media (max-width: 768px) {
            .profile-wrapper { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<?php include '../components/Navbar.php'; ?>

<div class="profile-wrapper">
   <aside class="profile-sidebar">
    <img src="../assets/icons/personalized.png" alt="User Icon">
    <h3>Account Informations</h3>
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
    <a href="HomePage.php" class="secondary-button" style="text-decoration: none; display: block; background-color: var(--brand-green, #8B9E80); color: white; border: none;">
        GO TO HOME PAGE
    </a>
</aside>

    <main class="orders-content">
        <h2>My Orders History</h2>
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
                                    $statusClass = 'status-pending';
                                    if ($row['order_status'] == 'Completed') $statusClass = 'status-completed';
                                    if ($row['order_status'] == 'Cancelled') $statusClass = 'status-cancelled';
                                ?>
                                <span class="status-tag <?= $statusClass ?>">
                                    <?= htmlspecialchars($row['order_status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="text-align: center; padding: 40px;">
                <p style="color: #999;">You haven't placed any orders yet.</p>
                <a href="HomePage.php" class="secondary-button" style="display: inline-block; margin-top: 15px;">SHOP NOW</a>
            </div>
        <?php endif; ?>
    </main>
</div>

</body>
</html>