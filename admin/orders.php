<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

// Require admin access
requireAdmin();

?>

<?php include '../includes/header.php'; ?>
 <link rel="stylesheet" href="../css/style.css">

<div class="admin-nav">
    <a href="index.php">Dashboard</a>
    <a href="products.php">Manage Products</a>
    <a href="orders.php">Manage Orders</a>
</div>

<h1>Manage Orders</h1>

<table class="orders-table">
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $stmt = $pdo->query("
            SELECT o.*, u.username 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            ORDER BY o.created_at DESC
        ");
        
        while ($order = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $status_class = '';
            switch ($order['status']) {
                case 'pending': $status_class = 'status-pending'; break;
                case 'shipped': $status_class = 'status-shipped'; break;
                case 'delivered': $status_class = 'status-delivered'; break;
                case 'cancelled': $status_class = 'status-cancelled'; break;
            }
            
            echo "
            <tr>
                <td>#{$order['id']}</td>
                <td>{$order['username']}</td>
                <td>Rs.{$order['total']}</td>
                <td><span class='status {$status_class}'>{$order['status']}</span></td>
                <td>{$order['created_at']}</td>
                <td>
                    <a href='view-order.php?id={$order['id']}' class='btn'>View</a>
                    <form action='update-order-status.php' method='POST' style='display: inline;'>
                        <input type='hidden' name='order_id' value='{$order['id']}'>
                        <select name='status' onchange='this.form.submit()'>
                            <option value='pending' " . ($order['status'] == 'pending' ? 'selected' : '') . ">Pending</option>
                            <option value='shipped' " . ($order['status'] == 'shipped' ? 'selected' : '') . ">Shipped</option>
                            <option value='delivered' " . ($order['status'] == 'delivered' ? 'selected' : '') . ">Delivered</option>
                            <option value='cancelled' " . ($order['status'] == 'cancelled' ? 'selected' : '') . ">Cancelled</option>
                        </select>
                    </form>
                </td>
            </tr>";
        }
        ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>