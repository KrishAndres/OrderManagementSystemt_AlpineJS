<?php
session_start();
require_once('dbConfig.php');
require_once('functions.php');

if(!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

if(!isset($_GET['order_id'])) {
    header('Location: pos.php');
    exit();
}

$order_id = $_GET['order_id'];
$order = getOrderDetails($conn, $order_id);

if(!$order) {
    header('Location: pos.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Summary - K-Cottage</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .receipt {
            max-width: 400px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            color: #000000 !important; /* Force black text */
        }
        .receipt-header {
            border-bottom: 2px dashed #333;
            padding-bottom: 20px;
            margin-bottom: 20px;
            color: #000000;
        }
        .receipt-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
            color: #000000;
        }
        .receipt-total {
            font-size: 1.2em;
            font-weight: bold;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px dashed #333;
            color: #000000;
        }
        .receipt h2,
        .receipt h3,
        .receipt p,
        .receipt strong,
        .receipt small,
        .receipt div {
            color: #000000 !important;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <h1>Order Complete!</h1>
                <div class="user-info">
                    <a href="pos.php" class="nav-btn">New Sale</a>
                    <a href="index.php" class="nav-btn">Dashboard</a>
                </div>
            </div>

            <div class="receipt">
                <div class="receipt-header">
                    <h2 style="color: #000000; margin-bottom: 10px;">K-COTTAGE</h2>
                    <p style="color: #000000; margin: 5px 0;">Order Receipt</p>
                    <p style="color: #000000; margin: 5px 0;">Order #<?php echo $order['order_id']; ?></p>
                    <p style="color: #000000; margin: 5px 0;"><?php echo date('F j, Y g:i A', strtotime($order['order_date'])); ?></p>
                    <p style="color: #000000; margin: 5px 0;">Cashier: <?php echo $order['cashier_name']; ?></p>
                </div>

                <div class="receipt-items">
                    <?php foreach($order['items'] as $item): ?>
                    <div class="receipt-item">
                        <div style="text-align: left; color: #000000;">
                            <strong style="color: #000000;"><?php echo $item['product_name']; ?></strong>
                            <br>
                            <small style="color: #666;">₱<?php echo number_format($item['price'], 2); ?> x <?php echo $item['quantity']; ?></small>
                        </div>
                        <div style="color: #000000;">₱<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="receipt-total">
                    <div class="receipt-item">
                        <div style="color: #000000;">Total:</div>
                        <div style="color: #000000;">₱<?php echo number_format($order['total_amount'], 2); ?></div>
                    </div>
                    <div class="receipt-item">
                        <div style="color: #000000;">Cash Paid:</div>
                        <div style="color: #000000;">₱<?php echo number_format($order['cash_paid'], 2); ?></div>
                    </div>
                    <div class="receipt-item">
                        <div style="color: #000000;">Change:</div>
                        <div style="color: #000000;">₱<?php echo number_format($order['change_amount'], 2); ?></div>
                    </div>
                </div>

                <div style="margin-top: 30px; padding-top: 20px; border-top: 1px dashed #333; color: #000000;">
                    <p style="color: #000000; margin: 10px 0;"><strong style="color: #000000;">Thank you for your order!</strong></p>
                    <p style="color: #000000; margin: 10px 0;">Please come again! </p>
                </div>
            </div>

            <div style="text-align: center; margin-top: 30px;">
                <button onclick="window.print()" class="btn"> Print Receipt</button>
                <a href="pos.php" class="btn btn-secondary"> New Sale</a>
            </div>
        </div>
    </div>

    <script>
        // Auto-print receipt
        window.onload = function() {
            // Uncomment the line below to auto-print the receipt
            // window.print();
        };
    </script>
</body>
</html>