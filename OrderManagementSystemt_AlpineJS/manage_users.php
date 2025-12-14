<?php
session_start();
require_once('dbConfig.php');
require_once('functions.php');

if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'superadmin') {
    header('Location: login.php');
    exit();
}

$users = getUsers($conn);

// Handle success/error messages
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - K-Cottage</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <h1>Manage Users</h1>
                <div class="user-info">
                    <p>Super Admin: <?php echo $_SESSION['username']; ?></p>
                    <a href="superadmin_dashboard.php" class="nav-btn">← Back to Dashboard</a>
                </div>
            </div>

            <div class="nav-menu">
                <a href="register.php" class="nav-btn">Add New User</a>
                <a href="superadmin_dashboard.php" class="nav-btn">Dashboard</a>
            </div>

            <?php if($success): ?>
                <div class="alert alert-success">
                    <?php 
                    if($success == 'user_added') echo "User added successfully!";
                    if($success == 'status_updated') echo "User status updated successfully!";
                    ?>
                </div>
            <?php endif; ?>

            <?php if($error): ?>
                <div class="alert alert-error">
                    <?php 
                    if($error == 'unauthorized') echo "Unauthorized action!";
                    if($error == 'update_failed') echo "Failed to update user status!";
                    ?>
                </div>
            <?php endif; ?>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Added By</th>
                            <th>Date Added</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $user): ?>
                        <tr>
                            <td><?php echo $user['user_id']; ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td>
                                <span style="padding: 4px 8px; border-radius: 12px; font-size: 12px; 
                                    background: <?php echo $user['role'] == 'superadmin' ? '#e74c3c' : '#3498db'; ?>; color: white;">
                                    <?php echo ucfirst($user['role']); ?>
                                </span>
                            </td>
                            <td>
                                <span style="padding: 4px 8px; border-radius: 12px; font-size: 12px; 
                                    background: <?php echo $user['is_active'] ? '#2ecc71' : '#95a5a6'; ?>; color: white;">
                                    <?php echo $user['is_active'] ? 'Active' : 'Suspended'; ?>
                                </span>
                            </td>
                            <td>
                                <?php 
                                echo $user['added_by_name'] ? $user['added_by_name'] : 'System';
                                ?>
                            </td>
                            <td><?php echo date('M j, Y g:i A', strtotime($user['date_added'])); ?></td>
                            <td>
                                <?php if($user['user_id'] != $_SESSION['user_id']): ?>
                                    <form action="handleForms.php" method="POST" style="display: inline;">
                                        <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                        <input type="hidden" name="is_active" value="<?php echo $user['is_active'] ? 0 : 1; ?>">
                                        <button type="submit" name="toggleUserStatus" class="nav-btn" 
                                                style="padding: 5px 10px; font-size: 12px; background: <?php echo $user['is_active'] ? '#e74c3c' : '#2ecc71'; ?>">
                                            <?php echo $user['is_active'] ? 'Suspend' : 'Activate'; ?>
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span style="color: #7f8c8d; font-size: 12px;">Current User</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>