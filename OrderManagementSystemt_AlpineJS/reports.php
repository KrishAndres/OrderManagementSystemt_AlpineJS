<?php
session_start();
require_once('dbConfig.php');
require_once('functions.php');

if(!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// Get date filters
$date_start = isset($_GET['date_start']) ? $_GET['date_start'] : date('Y-m-01');
$date_end = isset($_GET['date_end']) ? $_GET['date_end'] : date('Y-m-d');

// Get orders with filters
$orders = getOrders($conn, $date_start, $date_end);

// Calculate total
$total_amount = 0;
foreach($orders as $order) {
    $total_amount += $order['total_amount'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Reports - K-Cottage</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <h1>Sales Reports</h1>
                <div class="user-info">
                    <p>Welcome, <?php echo $_SESSION['username']; ?></p>
                    <?php if($_SESSION['role'] === 'superadmin'): ?>
                        <a href="superadmin_dashboard.php" class="nav-btn">Dashboard</a>
                    <?php else: ?>
                        <a href="index.php" class="nav-btn">Dashboard</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="nav-menu">
                <a href="pos.php" class="nav-btn">POS System</a>
                <a href="products.php" class="nav-btn">Products</a>
            </div>

            <div class="filter-form">
                <form method="GET" action="reports.php">
                    <div class="form-group" style="display: inline-block; margin-right: 15px;">
                        <label for="date_start">Date Start:</label>
                        <input type="date" id="date_start" name="date_start" value="<?php echo $date_start; ?>" class="form-control" required>
                    </div>
                    <div class="form-group" style="display: inline-block; margin-right: 15px;">
                        <label for="date_end">Date End:</label>
                        <input type="date" id="date_end" name="date_end" value="<?php echo $date_end; ?>" class="form-control" required>
                    </div>
                    <button type="submit" class="btn">Filter</button>
                    <a href="reports.php" class="btn btn-secondary">Reset</a>
                </form>
            </div>

            <div class="action-buttons" style="margin-bottom: 20px;">
                <a href="generate_pdf.php?date_start=<?php echo $date_start; ?>&date_end=<?php echo $date_end; ?>" 
                   class="nav-btn" style="background: linear-gradient(135deg, #e74c3c, #c0392b);" target="_blank">
                    Generate PDF Report
                </a>
            </div>

            <h3>Order Transactions (<?php echo date('M j, Y', strtotime($date_start)); ?> to <?php echo date('M j, Y', strtotime($date_end)); ?>)</h3>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Cashier</th>
                            <th>Total Amount</th>
                            <th>Cash Paid</th>
                            <th>Change</th>
                            <th>Order Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($orders as $order): ?>
                        <tr>
                            <td>#<?php echo $order['order_id']; ?></td>
                            <td><?php echo htmlspecialchars($order['cashier_name']); ?></td>
                            <td>₱<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td>₱<?php echo number_format($order['cash_paid'], 2); ?></td>
                            <td>₱<?php echo number_format($order['change_amount'], 2); ?></td>
                            <td><?php echo date('M j, Y g:i A', strtotime($order['order_date'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr style="background: #f8f9fa; font-weight: bold; color: #2c3e50;">
                            <td colspan="2"><strong>Total Revenue</strong></td>
                            <td><strong>₱<?php echo number_format($total_amount, 2); ?></strong></td>
                            <td colspan="3"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>