<?php
session_start();
require_once('dbConfig.php');
require_once('functions.php');

if(!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$products = getProducts($conn);

// Handle success/error messages
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - K-Cottage</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <h1>Manage Products</h1>
                <div class="user-info">
                    <p>Welcome, <?php echo $_SESSION['username']; ?></p>
                    <a href="pos.php" class="nav-btn">Back to POS</a>
                </div>
            </div>

            <!-- Same navigation menu -->
            <div class="nav-menu">
                <a href="pos.php" class="nav-btn">POS System</a>
                <a href="reports.php" class="nav-btn">View Reports</a>
                <?php if($_SESSION['role'] === 'superadmin'): ?>
                    <a href="admin_dashboard.php" class="nav-btn">Admin Dashboard</a>
                <?php endif; ?>
            </div>

            <?php if($success): ?>
                <div class="alert alert-success">
                    Product added successfully!
                </div>
            <?php endif; ?>

            <?php if($error): ?>
                <div class="alert alert-error">
                    Failed to add product!
                </div>
            <?php endif; ?>

            <!-- Add Product Form -->
            <div class="form-container">
                <h3 style="margin-bottom: 20px;">Add New Product</h3>
                <form action="handleForms.php" method="POST" enctype="multipart/form-data">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label for="name">Product Name:</label>
                            <input type="text" id="name" name="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="price">Price (₱):</label>
                            <input type="number" id="price" name="price" step="0.01" min="0" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="image">Product Image:</label>
                        <input type="file" id="image" name="image" accept="image/*" class="form-control">
                    </div>
                    <button type="submit" name="addProductBtn" class="btn">Add Product</button>
                </form>
            </div>

            <!-- Products List -->
            <h3 style="margin-bottom: 20px;">Current Products</h3>
            <div class="products-grid">
                <?php foreach($products as $product): ?>
                <div class="product-card" style="text-align: center;">
                    <?php if($product['image_path']): ?>
                    <img src="<?php echo $product['image_path']; ?>" alt="<?php echo $product['name']; ?>" 
                         class="product-image" style="width: 100px; height: 100px;">
                    <?php else: ?>
                    <div style="width: 100px; height: 100px; background: var(--bg-secondary); display: flex; align-items: center; justify-content: center; border-radius: 6px; margin: 0 auto 15px; border: 1px solid var(--border-primary);">
                        <span style="color: var(--text-muted); font-size: 12px;">No Image</span>
                    </div>
                    <?php endif; ?>
                    <h4 style="margin-bottom: 8px; color: var(--text-primary);"><?php echo $product['name']; ?></h4>
                    <p style="font-weight: bold; color: var(--text-primary);">₱<?php echo number_format($product['price'], 2); ?></p>
                    <p style="font-size: 12px; color: var(--text-secondary); margin-top: 5px;">
                        Added by: <?php echo $product['added_by_name']; ?>
                    </p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>