<?php
session_start();
include '../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

$order_id = $_GET['id'] ?? 0;

// Get order details
$stmt = $pdo->prepare("
    SELECT o.*, u.username, u.email 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    WHERE o.id = ?
");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header('Location: orders.php');
    exit();
}

// Get order items with product details
$items_stmt = $pdo->prepare("
    SELECT oi.*, p.name, p.image 
    FROM order_items oi 
    LEFT JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$items_stmt->execute([$order_id]);
$items = $items_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../includes/header.php'; ?>

<div class="admin-container">
    <div class="admin-nav">
        <a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="products.php"><i class="fas fa-box"></i> Manage Products</a>
        <a href="orders.php" class="active"><i class="fas fa-shopping-cart"></i> Manage Orders</a>
        <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="admin-content">
        <div class="order-header">
            <h1><i class="fas fa-file-invoice"></i> Order #<?php echo $order['id']; ?></h1>
            <a href="orders.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Orders
            </a>
        </div>

        <!-- Customer Information Card -->
        <div class="info-card">
            <h3><i class="fas fa-user"></i> Customer Information</h3>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Customer:</span>
                    <span class="info-value"><?php echo htmlspecialchars($order['username']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Email:</span>
                    <span class="info-value"><?php echo htmlspecialchars($order['email']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Order Date:</span>
                    <span class="info-value"><?php echo date('F j, Y g:i A', strtotime($order['created_at'])); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Status:</span>
                    <span class="status-badge status-<?php echo $order['status']; ?>">
                        <?php echo ucfirst($order['status']); ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Order Items Card -->
        <div class="info-card">
            <h3><i class="fas fa-shopping-cart"></i> Order Items</h3>
            
            <div class="table-responsive">
                <table class="order-items-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th class="text-center">Quantity</th>
                            <th class="text-right">Unit Price</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $subtotal = 0;
                        foreach ($items as $item): 
                            $item_total = $item['price'] * $item['quantity'];
                            $subtotal += $item_total;
                        ?>
                        <tr>
                            <td class="product-info">
                                <div class="product-details">
                                    <?php if ($item['image']): ?>
                                        <img src="../images/products/<?php echo $item['image']; ?>" 
                                             alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                             class="product-thumbnail">
                                    <?php else: ?>
                                        <div class="product-thumbnail placeholder">
                                            <i class="fas fa-box"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="product-name">
                                        <?php echo htmlspecialchars($item['name']); ?>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center quantity-cell">
                                <span class="quantity-badge"><?php echo $item['quantity']; ?></span>
                            </td>
                            <td class="text-right price-cell">
                                Rs. <?php echo number_format($item['price'], 2); ?>
                            </td>
                            <td class="text-right total-cell">
                                <strong>Rs. <?php echo number_format($item_total, 2); ?></strong>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="subtotal-row">
                            <td colspan="3" class="text-right">Subtotal:</td>
                            <td class="text-right">Rs. <?php echo number_format($subtotal, 2); ?></td>
                        </tr>
                        <tr class="shipping-row">
                            <td colspan="3" class="text-right">Shipping:</td>
                            <td class="text-right">Rs. <?php echo number_format(0, 2); ?></td>
                        </tr>
                        <tr class="total-row">
                            <td colspan="3" class="text-right"><strong>Total:</strong></td>
                            <td class="text-right total-amount">
                                <strong>Rs. <?php echo number_format($order['total'], 2); ?></strong>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-section">
            <form method="POST" action="update-order-status.php" class="status-update-form">
                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                <select name="status" class="status-select status-<?php echo $order['status']; ?>">
                    <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>⏳ Pending</option>
                    <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>⚙️ Processing</option>
                    <option value="shipped" <?php echo $order['status'] == 'shipped' ? 'selected' : ''; ?>>🚚 Shipped</option>
                    <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>✅ Delivered</option>
                    <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>❌ Cancelled</option>
                </select>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-sync-alt"></i> Update Status
                </button>
            </form>
            
            <button onclick="window.print()" class="btn btn-secondary">
                <i class="fas fa-print"></i> Print Invoice
            </button>
        </div>
    </div>
</div>

<style>
/* Order View Specific Styles */
.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}

.order-header h1 {
    margin: 0;
    color: #2c3e50;
}

/* Info Cards */
.info-card {
    background: white;
    border-radius: 10px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.info-card h3 {
    margin-top: 0;
    margin-bottom: 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #ecf0f1;
    color: #2c3e50;
}

.info-card h3 i {
    color: #3498db;
    margin-right: 0.5rem;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

.info-item {
    display: flex;
    flex-direction: column;
}

.info-label {
    font-size: 0.85rem;
    color: #7f8c8d;
    margin-bottom: 0.25rem;
}

.info-value {
    font-size: 1.1rem;
    font-weight: 500;
    color: #2c3e50;
}

.status-badge {
    display: inline-block;
    padding: 0.4rem 1rem;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: bold;
    text-align: center;
    width: fit-content;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-processing {
    background: #cce5ff;
    color: #004085;
}

.status-shipped {
    background: #d1ecf1;
    color: #0c5460;
}

.status-delivered {
    background: #d4edda;
    color: #155724;
}

.status-cancelled {
    background: #f8d7da;
    color: #721c24;
}

/* Order Items Table */
.order-items-table {
    width: 100%;
    border-collapse: collapse;
}

.order-items-table th {
    background: #f8f9fa;
    padding: 1rem;
    font-weight: 600;
    color: #2c3e50;
    border-bottom: 2px solid #dee2e6;
}

.order-items-table td {
    padding: 1rem;
    border-bottom: 1px solid #ecf0f1;
    vertical-align: middle;
}

.order-items-table tbody tr:hover {
    background: #f8f9fa;
}

/* Product Info with Image */
.product-info {
    min-width: 250px;
}

.product-details {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.product-thumbnail {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 5px;
    background: #ecf0f1;
}

.product-thumbnail.placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #ecf0f1;
    color: #95a5a6;
    font-size: 1.5rem;
}

.product-name {
    font-weight: 500;
    color: #2c3e50;
}

/* Quantity Badge */
.quantity-cell {
    width: 100px;
}

.quantity-badge {
    display: inline-block;
    padding: 0.3rem 0.8rem;
    background: #3498db;
    color: white;
    border-radius: 20px;
    font-weight: bold;
    min-width: 40px;
}

/* Price Columns */
.text-right {
    text-align: right;
}

.text-center {
    text-align: center;
}

.price-cell {
    width: 120px;
    font-family: 'Courier New', monospace;
    color: #2c3e50;
}

.total-cell {
    width: 150px;
    font-family: 'Courier New', monospace;
}

.total-cell strong {
    color: #27ae60;
}

/* Table Footer */
.order-items-table tfoot tr {
    background: #f8f9fa;
}

.order-items-table tfoot td {
    padding: 0.75rem 1rem;
    border-bottom: none;
}

.subtotal-row, .shipping-row {
    color: #7f8c8d;
}

.total-row {
    font-size: 1.1rem;
    border-top: 2px solid #dee2e6;
}

.total-amount {
    color: #27ae60;
    font-size: 1.2rem;
}

/* Action Section */
.action-section {
    display: flex;
    gap: 1rem;
    justify-content: space-between;
    align-items: center;
    margin-top: 2rem;
    padding: 1.5rem;
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.status-update-form {
    display: flex;
    gap: 1rem;
    align-items: center;
    flex: 1;
}

.status-update-form .status-select {
    padding: 0.5rem;
    border-radius: 5px;
    border: 1px solid #ddd;
    flex: 1;
    max-width: 200px;
}

/* Print Styles */
@media print {
    .admin-nav,
    .action-section,
    .btn,
    footer {
        display: none !important;
    }
    
    .admin-content {
        margin: 0;
        padding: 0;
    }
    
    .info-card {
        box-shadow: none;
        border: 1px solid #ddd;
    }
    
    .order-items-table {
        border: 1px solid #ddd;
    }
}

/* Responsive */
@media (max-width: 768px) {
    .product-details {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .action-section {
        flex-direction: column;
    }
    
    .status-update-form {
        width: 100%;
        flex-direction: column;
    }
    
    .status-update-form .status-select {
        max-width: 100%;
        width: 100%;
    }
    
    .order-items-table {
        font-size: 0.9rem;
    }
    
    .order-items-table td {
        padding: 0.75rem 0.5rem;
    }
}
</style>

<?php include '../includes/footer.php'; ?>