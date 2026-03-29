<?php include 'includes/header.php'; ?>

<h1>Our Products</h1>

<div class="filters">
    <form method="GET" class="filter-form">
        <input type="text" name="search" placeholder="Search products..." value="<?php echo $_GET['search'] ?? ''; ?>">
        <select name="category">
            <option value="">All Categories</option>
            <option value="electronics" <?php echo ($_GET['category'] ?? '') == 'electronics' ? 'selected' : ''; ?>>Electronics</option>
            <option value="clothing" <?php echo ($_GET['category'] ?? '') == 'clothing' ? 'selected' : ''; ?>>Clothing</option>
            <option value="books" <?php echo ($_GET['category'] ?? '') == 'books' ? 'selected' : ''; ?>>Books</option>
        </select>
        <button type="submit" class="btn">Filter</button>
    </form>
</div>

<div class="products-grid">
    <?php
    include 'includes/config.php';
    
    $sql = "SELECT * FROM products WHERE 1=1";
    $params = [];
    
    if (!empty($_GET['search'])) {
        $sql .= " AND (name LIKE ? OR description LIKE ?)";
        $searchTerm = "%{$_GET['search']}%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }
    
    if (!empty($_GET['category'])) {
        $sql .= " AND category = ?";
        $params[] = $_GET['category'];
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
    while ($product = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "
        <div class='product-card'>
            <img src='images/products/{$product['image']}' alt='{$product['name']}' class='product-image'>
            <h3>{$product['name']}</h3>
            <p class='product-price'>Rs.{$product['price']}</p>
            <p>" . substr($product['description'], 0, 100) . "...</p>
            <div class='product-actions'>
                <a href='product-detail.php?id={$product['id']}' class='btn'>View Details</a>
                <form action='add-to-cart.php' method='POST' style='display: inline;'>
                    <input type='hidden' name='product_id' value='{$product['id']}'>
                    <button type='submit' class='btn'>Add to Cart</button>
                </form>
            </div>
        </div>";
    }
    
    if ($stmt->rowCount() === 0) {
        echo "<p>No products found.</p>";
    }
    ?>
</div>

<?php include 'includes/footer.php'; ?>