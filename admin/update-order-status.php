<?php
session_start();
include '../includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'] ?? 0;
    $status = $_POST['status'] ?? '';
    
    // Validate status
    $valid_statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
    if (!in_array($status, $valid_statuses)) {
        $_SESSION['error'] = "Invalid status selected";
        header('Location: orders.php');
        exit();
    }
    
    try {
        // Update order status
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $result = $stmt->execute([$status, $order_id]);
        
        if ($result) {
            $_SESSION['success'] = "Order #$order_id status updated to $status successfully";
            
            // Optional: Add notification for customer (if you have email functionality)
            // sendStatusUpdateEmail($order_id, $status);
            
        } else {
            $_SESSION['error'] = "Failed to update order status";
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Database error: " . $e->getMessage();
    }
}

// Redirect back to orders page
header('Location: orders.php');
exit();
?>