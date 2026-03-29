<?php
// admin/users.php - Manage users
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireAdmin();

// Handle user actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['make_admin'])) {
        $user_id = $_POST['user_id'];
        $stmt = $pdo->prepare("UPDATE users SET is_admin = TRUE WHERE id = ?");
        $stmt->execute([$user_id]);
    }
    
    if (isset($_POST['remove_admin'])) {
        $user_id = $_POST['user_id'];
        $stmt = $pdo->prepare("UPDATE users SET is_admin = FALSE WHERE id = ?");
        $stmt->execute([$user_id]);
    }
    
    if (isset($_POST['delete_user'])) {
        $user_id = $_POST['user_id'];
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND id != ?");
        $stmt->execute([$user_id, $_SESSION['user_id']]); // Prevent self-deletion
    }
}

// Get all users
$stmt = $pdo->query("SELECT id, username, email, is_admin, created_at FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../includes/header.php'; ?>

<div class="admin-nav">
    <a href="index.php">Dashboard</a>
    <a href="products.php">Manage Products</a>
    <a href="orders.php">Manage Orders</a>
    <a href="users.php" class="active">Manage Users</a>
    <a href="../logout.php" class="logout-btn">Logout</a>
</div>

<div class="users-container">
    <h1><i class="fas fa-users-cog"></i> User Management</h1>
    
    <div class="users-table">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td>#<?php echo $user['id']; ?></td>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td>
                        <?php if ($user['is_admin']): ?>
                            <span class="badge admin-badge">
                                <i class="fas fa-user-shield"></i> Admin
                            </span>
                        <?php else: ?>
                            <span class="badge user-badge">
                                <i class="fas fa-user"></i> User
                            </span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                    <td class="user-actions">
                        <?php if (!$user['is_admin']): ?>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <button type="submit" name="make_admin" class="btn btn-sm btn-success"
                                        onclick="return confirm('Make this user an admin?')">
                                    <i class="fas fa-user-shield"></i> Make Admin
                                </button>
                            </form>
                        <?php else: ?>
                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" name="remove_admin" class="btn btn-sm btn-warning"
                                            onclick="return confirm('Remove admin privileges?')">
                                        <i class="fas fa-user-times"></i> Remove Admin
                                    </button>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <?php if ($user['id'] != $_SESSION['user_id']): ?>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <button type="submit" name="delete_user" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this user permanently?')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div class="admin-notes">
        <h3><i class="fas fa-info-circle"></i> Admin Notes</h3>
        <ul>
            <li>Admin users can access all admin features</li>
            <li>Regular users can only access their own account</li>
            <li>You cannot remove your own admin privileges</li>
            <li>Deleting a user will remove all their orders and data</li>
        </ul>
    </div>
</div>

<style>
.users-container {
    max-width: 1200px;
    margin: 30px auto;
    padding: 0 20px;
}

.users-table {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    margin-top: 20px;
}

.users-table table {
    width: 100%;
    border-collapse: collapse;
}

.users-table th {
    background: #2c3e50;
    color: white;
    padding: 15px;
    text-align: left;
    font-weight: 600;
}

.users-table td {
    padding: 15px;
    border-bottom: 1px solid #eee;
}

.users-table tr:hover {
    background: #f8f9fa;
}

.badge {
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.admin-badge {
    background: #d1fae5;
    color: #065f46;
}

.user-badge {
    background: #e3f2fd;
    color: #1565c0;
}

.user-actions {
    display: flex;
    gap: 5px;
    flex-wrap: wrap;
}

.btn-sm {
    padding: 5px 10px;
    font-size: 12px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.btn-success {
    background: #27ae60;
    color: white;
}

.btn-warning {
    background: #f39c12;
    color: white;
}

.btn-danger {
    background: #e74c3c;
    color: white;
}

.admin-notes {
    margin-top: 30px;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
    border-left: 5px solid #3498db;
}

.admin-notes h3 {
    color: #2c3e50;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.admin-notes ul {
    margin: 0;
    padding-left: 20px;
}

.admin-notes li {
    margin-bottom: 8px;
    color: #555;
}
</style>

<?php include '../includes/footer.php'; ?>