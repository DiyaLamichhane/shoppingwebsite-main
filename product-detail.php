<?php
include 'includes/header.php';
include 'includes/config.php';

if (!isset($_GET['id'])) {
    header('Location: products.php');
    exit;
}

$product_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo "Product not found.";
    include 'includes/footer.php';
    exit;
}
?>

<div class="product-detail">
    <div class="product-images">
        <img src="images/products/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="main-image">
    </div>
    <div class="product-info">
        <h1><?php echo $product['name']; ?></h1>
        <p class="product-price">Rs.<?php echo $product['price']; ?></p>
        <p class="product-description"><?php echo $product['description']; ?></p>
        <p class="product-stock">In Stock: <?php echo $product['stock']; ?> items</p>
        
        <form action="add-to-cart.php" method="POST" class="add-to-cart-form">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            <div class="form-group">
                <label for="quantity">Quantity:</label>
                <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
            </div>
            <button type="submit" class="btn">Add to Cart</button>
        </form>
    </div>
</div>

<section class="related-products">
    <h2>Related Products</h2>
    <div class="products-grid">
        <?php
        $stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 4");
        $stmt->execute([$product['category'], $product['id']]);
        while ($related = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "
            <div class='product-card'>
                <img src='images/products/{$related['image']}' alt='{$related['name']}' class='product-image'>
                <h3>{$related['name']}</h3>
                <p class='product-price'>Rs.{$related['price']}</p>
                <a href='product-detail.php?id={$related['id']}' class='btn'>View Details</a>
            </div>";
        }
        ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>