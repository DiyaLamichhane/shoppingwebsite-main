<?php include 'includes/header.php'; ?>

<h1>Shopping Cart</h1>

<?php
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<p>Your cart is empty. <a href='products.php'>Continue shopping</a></p>";
    include 'includes/footer.php';
    exit;
}

include 'includes/config.php';
$total = 0;
?>

<div class="cart-items">
    <?php foreach ($_SESSION['cart'] as $product_id => $item): ?>
        <?php
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($product) {
            $subtotal = $product['price'] * $item['quantity'];
            $total += $subtotal;
        ?>
        <div class="cart-item">
            <div class="item-info">
                <h3><?php echo $product['name']; ?></h3>
                <p>Price: Rs.<?php echo $product['price']; ?></p>
            </div>
            <div class="item-quantity">
                <form action="update-cart.php" method="POST" class="quantity-form">
                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                    <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $product['stock']; ?>">
                    <button type="submit" class="btn">Update</button>
                </form>
            </div>
            <div class="item-subtotal">
                Rs.<?php echo number_format($subtotal, 2); ?>
            </div>
            <div class="item-remove">
                <a href="remove-from-cart.php?product_id=<?php echo $product_id; ?>" class="btn btn-danger">Remove</a>
            </div>
        </div>
        <?php } ?>
    <?php endforeach; ?>
    
    <div class="cart-total">
        Total: Rs.<?php echo number_format($total, 2); ?>
    </div>
    
    <div class="cart-actions">
        <a href="products.php" class="btn">Continue Shopping</a>
        <a href="checkout.php" class="btn">Proceed to Checkout</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>