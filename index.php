<?php include 'includes/header.php'; ?>

<section class="hero">
    <h1>Welcome to ShopEasy</h1>
    <p>Discover amazing products at great prices</p>
    <a href="products.php" class="btn">Shop Now</a>
</section>

<section class="featured-products">
    <h2>Featured Products</h2>
    <div class="products-grid">
        <?php
        include 'includes/config.php';
        $stmt = $pdo->query("SELECT * FROM products LIMIT 4");
        while ($product = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "
            <div class='product-card'>
                <img src='images/products/{$product['image']}' alt='{$product['name']}' class='product-image'>
                <h3>{$product['name']}</h3>
                <p class='product-price'>Rs.{$product['price']}</p>
                <p>{$product['description']}</p>
                <a href='product-detail.php?id={$product['id']}' class='btn'>View Details</a>
            </div>";
        }
        ?>
    </div>
</section>

<section class="features">
    <div class="features-grid">
        <div class="feature">
            <h3>🚚 Free Shipping</h3>
            <p>Free shipping on orders over Rs.1000</p>
        </div>
        <div class="feature">
            <h3>💳 Secure Payment</h3>
            <p>Your payment information is safe with us</p>
        </div>
        <div class="feature">
            <h3>↩️ Easy Returns</h3>
            <p>30-day return policy</p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>