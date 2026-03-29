<?php
// cart.php (in main folder)
session_start();

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle quantity updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_quantity'])) {
    $product_id = $_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    
    if ($quantity > 0 && isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] = $quantity;
    } elseif ($quantity <= 0 && isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
}

// Handle remove item
if (isset($_GET['remove'])) {
    $product_id = $_GET['remove'];
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
    header('Location: cart.php');
    exit;
}

// Handle clear cart
if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    header('Location: cart.php');
    exit;
}

require_once(__DIR__ . '/../includes/config.php');
?>

<?php include (__DIR__.'/../includes/header.php'); ?>

<div class="cart-container">
    <h1><i class="fas fa-shopping-cart"></i> Your Shopping Cart</h1>
    
    <?php if (empty($_SESSION['cart'])): ?>
        <div class="empty-cart">
            <div class="empty-cart-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h2>Your cart is empty</h2>
            <p>Looks like you haven't added any items to your cart yet.</p>
            <a href="products.php" class="btn btn-primary">
                <i class="fas fa-shopping-bag"></i> Continue Shopping
            </a>
        </div>
    <?php else: ?>
        <div class="cart-content">
            <div class="cart-items">
                <div class="cart-header">
                    <div class="cart-actions">
                        <a href="?clear=1" class="btn btn-danger" onclick="return confirm('Clear all items from cart?')">
                            <i class="fas fa-trash"></i> Clear Cart
                        </a>
                    </div>
                </div>
                
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th width="60">Image</th>
                            <th>Product</th>
                            <th>Price</th>
                            <th width="120">Quantity</th>
                            <th>Total</th>
                            <th width="80">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $subtotal = 0;
                        $total_items = 0;
                        
                        foreach ($_SESSION['cart'] as $product_id => $cart_item):
                            // Get product details
                            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
                            $stmt->execute([$product_id]);
                            $product = $stmt->fetch(PDO::FETCH_ASSOC);
                            
                            if ($product):
                                $quantity = $cart_item['quantity'];
                                $price = $product['price'];
                                $item_total = $price * $quantity;
                                $subtotal += $item_total;
                                $total_items += $quantity;
                        ?>
                        <tr class="cart-item" id="cart-item-<?php echo $product_id; ?>">
                            <td>
                                <img src="images/products/<?php echo htmlspecialchars($product['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                                     class="cart-item-image">
                            </td>
                            <td class="cart-item-details">
                                <a href="product-detail.php?id=<?php echo $product_id; ?>" class="cart-item-name">
                                    <?php echo htmlspecialchars($product['name']); ?>
                                </a>
                                <p class="cart-item-category">
                                    <i class="fas fa-tag"></i> 
                                    <?php echo ucfirst($product['category']); ?>
                                </p>
                                <?php if ($product['stock'] <= 10): ?>
                                    <p class="stock-warning">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        Only <?php echo $product['stock']; ?> left in stock
                                    </p>
                                <?php endif; ?>
                            </td>
                            <td class="cart-item-price">
                                रू <?php echo number_format($price, 2); ?>
                            </td>
                            <td>
                                <form method="POST" class="quantity-form">
                                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                                    <div class="quantity-controls">
                                        <button type="button" class="qty-btn minus" onclick="updateQuantity(<?php echo $product_id; ?>, -1)">-</button>
                                        <input type="number" 
                                               name="quantity" 
                                               value="<?php echo $quantity; ?>" 
                                               min="1" 
                                               max="<?php echo $product['stock']; ?>"
                                               class="quantity-input"
                                               onchange="updateQuantityDirect(<?php echo $product_id; ?>, this.value)">
                                        <button type="button" class="qty-btn plus" onclick="updateQuantity(<?php echo $product_id; ?>, 1)">+</button>
                                    </div>
                                    <input type="hidden" name="update_quantity" value="1">
                                </form>
                            </td>
                            <td class="cart-item-total">
                                रू <?php echo number_format($item_total, 2); ?>
                            </td>
                            <td>
                                <a href="?remove=<?php echo $product_id; ?>" 
                                   class="btn-remove"
                                   onclick="return confirm('Remove this item from cart?')"
                                   title="Remove Item">
                                    <i class="fas fa-times"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endif; endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="cart-summary">
                <div class="summary-card">
                    <h3><i class="fas fa-receipt"></i> Order Summary</h3>
                    
                    <div class="summary-row">
                        <span>Items (<?php echo $total_items; ?>):</span>
                        <span>रू <?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Shipping:</span>
                        <span>
                            <?php if ($subtotal >= 1000): ?>
                                <span class="free-shipping">FREE</span>
                            <?php else: ?>
                                रू 100.00
                            <?php endif; ?>
                        </span>
                    </div>
                    
                    <?php
                    $shipping = ($subtotal >= 1000) ? 0 : 100;
                    $total = $subtotal + $shipping;
                    ?>
                    
                    <div class="summary-row total">
                        <span><strong>Total:</strong></span>
                        <span><strong>रू <?php echo number_format($total, 2); ?></strong></span>
                    </div>
                    
                    <?php if ($subtotal < 1000): ?>
                        <div class="free-shipping-note">
                            <i class="fas fa-truck"></i>
                            Add रू <?php echo number_format(1000 - $subtotal, 2); ?> more for free shipping!
                        </div>
                    <?php else: ?>
                        <div class="free-shipping-note success">
                            <i class="fas fa-check-circle"></i>
                            You qualify for free shipping!
                        </div>
                    <?php endif; ?>
                    
                    <div class="checkout-buttons">
                        <a href="products.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Continue Shopping
                        </a>
                        
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="checkout.php" class="btn btn-primary">
                                <i class="fas fa-lock"></i> Proceed to Checkout
                            </a>
                        <?php else: ?>
                            <a href="login.php?redirect=checkout" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt"></i> Login to Checkout
                            </a>
                        <?php endif; ?>
                    </div>
                    
                    <div class="payment-methods">
                        <p><i class="fas fa-shield-alt"></i> Secure checkout guaranteed</p>
                        <div class="payment-icons">
                            <i class="fab fa-cc-visa" title="Visa"></i>
                            <i class="fab fa-cc-mastercard" title="Mastercard"></i>
                            <i class="fab fa-cc-paypal" title="PayPal"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
function updateQuantity(productId, change) {
    const input = document.querySelector(`#cart-item-${productId} .quantity-input`);
    const currentValue = parseInt(input.value);
    const max = parseInt(input.max);
    const newValue = currentValue + change;
    
    if (newValue >= 1 && newValue <= max) {
        input.value = newValue;
        submitQuantityUpdate(productId, newValue);
    }
}

function updateQuantityDirect(productId, newValue) {
    const input = document.querySelector(`#cart-item-${productId} .quantity-input`);
    const max = parseInt(input.max);
    
    if (newValue >= 1 && newValue <= max) {
        submitQuantityUpdate(productId, newValue);
    } else {
        alert(`Quantity must be between 1 and ${max}`);
        input.value = input.defaultValue;
    }
}

function submitQuantityUpdate(productId, quantity) {
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);
    formData.append('update_quantity', '1');
    
    fetch('cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(() => {
        location.reload();
    })
    .catch(error => console.error('Error:', error));
}
</script>

<style>
.cart-container {
    max-width: 1200px;
    margin: 30px auto;
    padding: 0 20px;
}

.cart-container h1 {
    color: #2c3e50;
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.empty-cart {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}

.empty-cart-icon {
    font-size: 80px;
    color: #dee2e6;
    margin-bottom: 20px;
}

.empty-cart h2 {
    color: #2c3e50;
    margin-bottom: 10px;
}

.empty-cart p {
    color: #7f8c8d;
    margin-bottom: 30px;
    font-size: 18px;
}

.cart-content {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 30px;
}

@media (max-width: 992px) {
    .cart-content {
        grid-template-columns: 1fr;
    }
}

.cart-header {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 20px;
}

.cart-table {
    width: 100%;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    border-collapse: collapse;
}

.cart-table th {
    background: #f8f9fa;
    padding: 15px;
    text-align: left;
    font-weight: 600;
    color: #2c3e50;
    border-bottom: 2px solid #dee2e6;
}

.cart-table td {
    padding: 20px 15px;
    border-bottom: 1px solid #eee;
    vertical-align: middle;
}

.cart-item:hover {
    background: #f8f9fa;
}

.cart-item-image {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #eee;
}

.cart-item-details {
    min-width: 300px;
}

.cart-item-name {
    font-weight: 600;
    color: #2c3e50;
    text-decoration: none;
    display: block;
    margin-bottom: 5px;
}

.cart-item-name:hover {
    color: #3498db;
}

.cart-item-category {
    color: #7f8c8d;
    font-size: 14px;
    margin: 0;
}

.cart-item-category i {
    margin-right: 5px;
}

.stock-warning {
    color: #e67e22;
    font-size: 12px;
    margin: 5px 0 0 0;
}

.stock-warning i {
    margin-right: 5px;
}

.cart-item-price,
.cart-item-total {
    font-weight: 600;
    color: #27ae60;
    font-size: 16px;
}

.quantity-controls {
    display: flex;
    align-items: center;
    gap: 5px;
}

.qty-btn {
    width: 30px;
    height: 30px;
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.qty-btn:hover {
    background: #e9ecef;
}

.quantity-input {
    width: 50px;
    height: 30px;
    text-align: center;
    border: 1px solid #dee2e6;
    border-radius: 5px;
    font-size: 14px;
}

.quantity-input:focus {
    outline: none;
    border-color: #3498db;
}

.btn-remove {
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fee;
    color: #e74c3c;
    border-radius: 5px;
    text-decoration: none;
    transition: all 0.3s;
}

.btn-remove:hover {
    background: #fdd;
}

.cart-summary {
    position: sticky;
    top: 20px;
    height: fit-content;
}

.summary-card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

.summary-card h3 {
    color: #2c3e50;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px dashed #eee;
}

.summary-row.total {
    border-bottom: 2px solid #2c3e50;
    padding: 15px 0;
    font-size: 18px;
}

.free-shipping {
    color: #27ae60;
    font-weight: bold;
}

.free-shipping-note {
    background: #e3f2fd;
    color: #1565c0;
    padding: 12px;
    border-radius: 5px;
    margin: 15px 0;
    text-align: center;
    font-size: 14px;
}

.free-shipping-note.success {
    background: #d1fae5;
    color: #065f46;
}

.free-shipping-note i {
    margin-right: 8px;
}

.checkout-buttons {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin: 20px 0;
}

.btn {
    padding: 12px 20px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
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

.payment-methods {
    text-align: center;
    padding-top: 20px;
    border-top: 1px solid #eee;
    margin-top: 20px;
}

.payment-methods p {
    color: #7f8c8d;
    margin-bottom: 10px;
    font-size: 14px;
}

.payment-methods p i {
    margin-right: 8px;
}

.payment-icons {
    display: flex;
    justify-content: center;
    gap: 15px;
    font-size: 24px;
    color: #7f8c8d;
}

@media (max-width: 768px) {
    .cart-table {
        display: block;
        overflow-x: auto;
    }
    
    .cart-table th,
    .cart-table td {
        white-space: nowrap;
    }
}
</style>

<?php include(__DIR__ . '/../includes/footer.php'); ?>