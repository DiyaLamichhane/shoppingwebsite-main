<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();

$product_id = $_GET['id'] ?? 0;

// Get product details
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header('Location: products.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];
    
    $image = $product['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = basename($_FILES['image']['name']);
        $target_file = "../images/products/" . $image_name;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image = $image_name;
        }
    }
    
    $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, image = ?, category = ?, stock = ? WHERE id = ?");
    $stmt->execute([$name, $description, $price, $image, $category, $stock, $product_id]);
    
    header('Location: products.php');
    exit;
}
?>

<?php include '../includes/header.php'; ?>

<div class="admin-nav">
    <a href="index.php">Dashboard</a>
    <a href="products.php">Manage Products</a>
    <a href="orders.php">Manage Orders</a>
</div>

<h1>Edit Product</h1>

<form action="edit-product.php?id=<?php echo $product_id; ?>" method="POST" enctype="multipart/form-data" class="product-form">
    <div class="form-group">
        <label for="name">Product Name:</label>
        <input type="text" id="name" name="name" value="<?php echo $product['name']; ?>" required>
    </div>
    
    <div class="form-group">
        <label for="description">Description:</label>
        <textarea id="description" name="description" rows="4" required><?php echo $product['description']; ?></textarea>
    </div>
    
    <div class="form-group">
        <label for="price">Price:</label>
        <input type="number" id="price" name="price" step="0.01" value="<?php echo $product['price']; ?>" required>
    </div>
    
    <div class="form-group">
        <label for="category">Category:</label>
        <select id="category" name="category" required>
            <option value="electronics" <?php echo $product['category'] == 'electronics' ? 'selected' : ''; ?>>Electronics</option>
            <option value="clothing" <?php echo $product['category'] == 'clothing' ? 'selected' : ''; ?>>Clothing</option>
            <option value="books" <?php echo $product['category'] == 'books' ? 'selected' : ''; ?>>Books</option>
            <option value="home" <?php echo $product['category'] == 'home' ? 'selected' : ''; ?>>Home & Garden</option>
            <option value="sports" <?php echo $product['category'] == 'sports' ? 'selected' : ''; ?>>Sports</option>
        </select>
    </div>
    
    <div class="form-group">
        <label for="stock">Stock Quantity:</label>
        <input type="number" id="stock" name="stock" value="<?php echo $product['stock']; ?>" required>
    </div>
    
    <div class="form-group">
        <label for="image">Product Image:</label>
        <input type="file" id="image" name="image" accept="image/*">
        <?php if ($product['image']): ?>
        <p>Current image: <?php echo $product['image']; ?></p>
        <?php endif; ?>
    </div>
    
    <button type="submit" class="btn">Update Product</button>
    <a href="products.php" class="btn">Cancel</a>
</form>

<?php include '../includes/footer.php'; ?>