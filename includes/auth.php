<?php
// includes/auth.php - Admin authentication functions

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['user_id']) && isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}

// Require login
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_to'] = $_SERVER['REQUEST_URI'];
        header('Location: ../login.php');
        exit;
    }
}

// Require admin access
function requireAdmin() {
    requireLogin();
    
    if (!isAdmin()) {
        $_SESSION['error'] = "Access denied. Admin privileges required.";
        header('Location: ../index.php');
        exit;
    }
}

// Get admin emails from database or config
function getAdminEmails() {
    global $pdo;
    $stmt = $pdo->query("SELECT email FROM users WHERE is_admin = TRUE");
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

// Check if email is admin
function isAdminEmail($email) {
    $admin_emails = getAdminEmails();
    return in_array(strtolower($email), array_map('strtolower', $admin_emails));
}
?>