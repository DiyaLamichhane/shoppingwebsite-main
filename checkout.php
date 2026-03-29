<?php
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_to'] = 'checkout.php';
    header('Location: login.php');
    exit;
}

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}
?>

<h1>Checkout</h1>

<div class="checkout-container">
    <div class="checkout-form">
        <h2>Shipping Information</h2>
        <form action="process-order.php" method="POST">
            <div class="form-group">
                <label for="full_name">Full Name:</label>
                <input type="text" id="full_name" name="full_name" required>
            </div>
            <div class="form-group">
                <label for="address">Address:</label>
                <textarea id="address" name="address" required></textarea>
            </div>
            <div class="form-group">
                <label for="city">City:</label>
                <input type="text" id="city" name="city" required>
            </div>
            <div class="form-group">
                <label for="zip_code">ZIP Code:</label>
                <input type="text" id="zip_code" name="zip_code" required>
            </div>
            <div class="form-group">
                <label for="payment_method">Payment Method:</label>
                <select id="payment_method" name="payment_method" required>
                    <option value="credit_card">Credit Card</option>
                    <option value="paypal">Cash on Delivery</option>
                    <option value="bank_transfer">Bank Transfer</option>
                </select>
            </div>
            <button type="submit" class="btn">Place Order</button>
        </form>
    </div>
    
    <div class="order-summary">
        <h2>Order Summary</h2>
        <?php
        include 'includes/config.php';
        $total = 0;
        foreach ($_SESSION['cart'] as $product_id => $item) {
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($product) {
                $subtotal = $product['price'] * $item['quantity'];
                $total += $subtotal;
                echo "<p>{$product['name']} x {$item['quantity']}: Rs." . number_format($subtotal, 2) . "</p>";
            }
        }
        echo "<h3>Total: Rs." . number_format($total, 2) . "</h3>";
        ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>