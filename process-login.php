<?php
// process-login.php
session_start();
include 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['is_admin'] = (bool)$user['is_admin']; // Store admin status
        
        // Check if admin trying to access admin area
        if (isset($_SESSION['redirect_to']) && strpos($_SESSION['redirect_to'], 'admin/') !== false) {
            if (!$_SESSION['is_admin']) {
                $_SESSION['error'] = "You don't have admin privileges";
                unset($_SESSION['redirect_to']);
                header('Location: index.php');
                exit;
            }
        }
        
        // Redirect to intended page or home
        $redirect = $_SESSION['redirect_to'] ?? 'index.php';
        unset($_SESSION['redirect_to']);
        header("Location: $redirect");
    } else {
        $_SESSION['error'] = "Invalid email or password";
        header('Location: login.php');
    }
}
?>