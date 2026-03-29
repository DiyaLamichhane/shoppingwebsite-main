<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireAdmin();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];
    
    // Handle image upload
    $image = 'default.jpg';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = basename($_FILES['image']['name']);
        $target_file = "../images/products/" . $image_name;
        
        // Move uploaded file
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image = $image_name;
        }
    }
    
    $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image, category, stock) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $description, $price, $image, $category, $stock]);
    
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

<h1>Add New Product</h1>

<form action="add-product.php" method="POST" enctype="multipart/form-data" class="product-form">
    <div class="form-group">
        <label for="name">Product Name:</label>
        <input type="text" id="name" name="name" required>
    </div>
    
    <div class="form-group">
        <label for="description">Description:</label>
        <textarea id="description" name="description" rows="4" required></textarea>
    </div>
    
    <div class="form-group">
        <label for="price">Price:</label>
        <input type="number" id="price" name="price" step="0.01" required>
    </div>
    
    <div class="form-group">
        <label for="category">Category:</label>
        <select id="category" name="category" required>
            <option value="">Select Category</option>
            <option value="electronics">Electronics</option>
            <option value="clothing">Clothing</option>
            <option value="books">Books</option>
            <option value="home">Home & Garden</option>
            <option value="sports">Sports</option>
        </select>
    </div>
    
    <div class="form-group">
        <label for="stock">Stock Quantity:</label>
        <input type="number" id="stock" name="stock" required>
    </div>
    
    <div class="form-group">
        <label for="image">Product Image:</label>
        <input type="file" id="image" name="image" accept="image/*">
    </div>
    
    <button type="submit" class="btn">Add Product</button>
    <a href="products.php" class="btn">Cancel</a>
</form>

<?php include '../includes/footer.php'; ?>