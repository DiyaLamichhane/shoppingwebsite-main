<?php
session_start();

$product_id = $_GET['product_id'] ?? 0;

if (isset($_SESSION['cart'][$product_id])) {
    unset($_SESSION['cart'][$product_id]);
}

header('Location: cart.php');
exit;
?>