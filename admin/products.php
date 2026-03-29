<?php
// session_start();
// include '../includes/config.php';

// if (!isset($_SESSION['user_id'])) {
//     header('Location: ../login.php');
//     exit;
// }
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

// Require admin access
requireAdmin();
?>

<?php include '../includes/header.php'; ?>

<div class="admin-nav">
    <a href="index.php">Dashboard</a>
    <a href="products.php">Manage Products</a>
    <a href="orders.php">Manage Orders</a>
</div>

<h1>Manage Products</h1>

<a href="add-product.php" class="btn">Add New Product</a>

<table class="products-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
        while ($product = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "
            <tr>
                <td>{$product['id']}</td>
                <td>{$product['name']}</td>
                <td>Rs.{$product['price']}</td>
                <td>{$product['stock']}</td>
                <td>
                    <a href='edit-product.php?id={$product['id']}' class='btn'>Edit</a>
                    <a href='delete-product.php?id={$product['id']}' class='btn btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                </td>
            </tr>";
        }
        ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>