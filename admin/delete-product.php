<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();

$product_id = $_GET['id'] ?? 0;
$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user confirmed deletion
    if (isset($_POST['confirm_delete']) && $_POST['confirm_delete'] === 'yes') {
        try {
            // Get product image before deletion
            $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Delete product from database
            $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
            if ($stmt->execute([$product_id])) {
                $success = true;
                
                // Delete product image if it's not default
                if ($product && $product['image'] !== 'default.jpg') {
                    $image_path = '../images/products/' . $product['image'];
                    if (file_exists($image_path)) {
                        unlink($image_path);
                    }
                }
                
                // Also delete from cart sessions (optional)
                if (isset($_SESSION['cart'][$product_id])) {
                    unset($_SESSION['cart'][$product_id]);
                }
            }
        } catch(PDOException $e) {
            $error = "Error deleting product: " . $e->getMessage();
        }
    } elseif (isset($_POST['cancel'])) {
        header('Location: products.php');
        exit;
    }
} else {
    // Get product details for confirmation message
    if ($product_id) {
        $stmt = $pdo->prepare("SELECT name, image FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$product) {
            header('Location: products.php');
            exit;
        }
    } else {
        header('Location: products.php');
        exit;
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="admin-nav">
    <a href="index.php">Dashboard</a>
    <a href="products.php">Manage Products</a>
    <a href="orders.php">Manage Orders</a>
    <a href="../logout.php" class="logout-btn">Logout</a>
</div>

<div class="delete-container">
    <?php if ($success): ?>
        <div class="success-message">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2>✅ Product Deleted Successfully!</h2>
            <p>The product has been permanently removed from the system.</p>
            <div class="success-actions">
                <a href="products.php" class="btn btn-primary">Back to Products</a>
                <a href="add-product.php" class="btn btn-secondary">Add New Product</a>
            </div>
        </div>
    <?php elseif ($error): ?>
        <div class="error-message">
            <div class="error-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <h2>❌ Error Deleting Product</h2>
            <p><?php echo htmlspecialchars($error); ?></p>
            <div class="error-actions">
                <a href="products.php" class="btn btn-primary">Back to Products</a>
                <a href="edit-product.php?id=<?php echo $product_id; ?>" class="btn btn-secondary">Edit Product Instead</a>
            </div>
        </div>
    <?php else: ?>
        <div class="confirmation-box">
            <div class="warning-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            
            <h2>⚠️ Confirm Deletion</h2>
            <p class="warning-text">Are you sure you want to delete this product?</p>
            
            <?php if ($product): ?>
                <div class="product-info">
                    <div class="product-image">
                        <img src="../images/products/<?php echo htmlspecialchars($product['image']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                    <div class="product-details">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p><strong>Product ID:</strong> #<?php echo $product_id; ?></p>
                        <p class="danger-note">
                            <i class="fas fa-exclamation-circle"></i>
                            This action cannot be undone. All product data will be permanently deleted.
                        </p>
                    </div>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="confirmation-form">
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="confirm_delete" value="yes" required>
                        <span>I understand that this action is permanent and cannot be undone.</span>
                    </label>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-danger" name="delete">
                        <i class="fas fa-trash"></i> Yes, Delete Permanently
                    </button>
                    <button type="submit" class="btn btn-secondary" name="cancel">
                        <i class="fas fa-times"></i> No, Cancel
                    </button>
                    <a href="edit-product.php?id=<?php echo $product_id; ?>" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Edit Instead
                    </a>
                </div>
            </form>
        </div>
    <?php endif; ?>
</div>

<style>
.delete-container {
    max-width: 800px;
    margin: 40px auto;
    padding: 20px;
}

.success-message,
.error-message,
.confirmation-box {
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    text-align: center;
}

.success-icon,
.error-icon,
.warning-icon {
    font-size: 80px;
    margin-bottom: 20px;
}

.success-icon {
    color: #27ae60;
}

.error-icon {
    color: #e74c3c;
}

.warning-icon {
    color: #f39c12;
}

.success-message h2,
.error-message h2,
.confirmation-box h2 {
    color: #2c3e50;
    margin-bottom: 15px;
}

.warning-text {
    font-size: 18px;
    color: #e74c3c;
    margin-bottom: 30px;
}

.product-info {
    display: flex;
    align-items: center;
    gap: 30px;
    margin: 30px 0;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
    text-align: left;
}

.product-image {
    width: 150px;
    height: 150px;
    flex-shrink: 0;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 8px;
    border: 3px solid #ddd;
}

.product-details h3 {
    margin: 0 0 10px 0;
    color: #2c3e50;
}

.product-details p {
    margin: 5px 0;
    color: #555;
}

.danger-note {
    background: #fee;
    color: #e74c3c;
    padding: 12px;
    border-radius: 5px;
    border-left: 4px solid #e74c3c;
    margin-top: 15px;
}

.danger-note i {
    margin-right: 8px;
}

.confirmation-form {
    margin-top: 30px;
}

.checkbox-label {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 20px;
    padding: 15px;
    background: #fff3cd;
    border: 1px solid #ffeaa7;
    border-radius: 5px;
    cursor: pointer;
}

.checkbox-label input {
    margin-top: 3px;
}

.form-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn {
    padding: 12px 25px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s;
}

.btn-primary {
    background: #3498db;
    color: white;
}

.btn-primary:hover {
    background: #2980b9;
}

.btn-secondary {
    background: #95a5a6;
    color: white;
}

.btn-secondary:hover {
    background: #7f8c8d;
}

.btn-danger {
    background: #e74c3c;
    color: white;
}

.btn-danger:hover {
    background: #c0392b;
}

.success-actions,
.error-actions {
    margin-top: 30px;
    display: flex;
    gap: 15px;
    justify-content: center;
}

@media (max-width: 768px) {
    .product-info {
        flex-direction: column;
        text-align: center;
    }
    
    .product-details {
        text-align: center;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<?php include '../includes/footer.php'; ?>