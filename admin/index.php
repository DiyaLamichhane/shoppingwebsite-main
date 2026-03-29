<?php
// admin/index.php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';


// Require admin access
requireAdmin();

// Get admin statistics
try {
    $products_count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    $orders_count = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    $users_count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $revenue = $pdo->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status = 'delivered'")->fetchColumn();
} catch(PDOException $e) {
    error_log("Dashboard error: " . $e->getMessage());
}
?>

<?php include (__DIR__.'/../includes/header.php'); ?>

   <link rel="stylesheet" href="../css/style.css">

<div class="admin-nav">
    <div class="admin-user">
        <i class="fas fa-user-shield"></i>
        <span><?php echo htmlspecialchars($_SESSION['username']); ?> (Admin)</span>
    </div>
    <div class="admin-links">
        <a href="index.php" class="active">Dashboard</a>
        <a href="products.php">Manage Products</a>
        <a href="orders.php">Manage Orders</a>
        <a href="users.php">Manage Users</a>
        <!-- <a href="../logout.php" class="logout-btn">Logout</a> -->
    </div>
</div>

<div class="admin-dashboard">
    <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
    <p class="admin-welcome">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>! You have admin privileges.</p>
    
    <!-- Statistics Cards -->
    <div class="stats-grid">
        <!-- ... existing stats code ... -->
    </div>
    
    <!-- Admin Controls -->
    <div class="admin-controls">
        <h2><i class="fas fa-cogs"></i> Quick Actions</h2>
        <div class="quick-actions">
            <a href="products.php" class="quick-action">
                <i class="fas fa-box"></i>
                <span>Manage Products</span>
            </a>
            <a href="orders.php" class="quick-action">
                <i class="fas fa-shopping-cart"></i>
                <span>Manage Orders</span>
            </a>
            <a href="users.php" class="quick-action">
                <i class="fas fa-users"></i>
                <span>Manage Users</span>
            </a>
            <a href="add-product.php" class="quick-action">
                <i class="fas fa-plus-circle"></i>
                <span>Add New Product</span>
            </a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>