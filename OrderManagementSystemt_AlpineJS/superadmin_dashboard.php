<?php
session_start();
require_once('dbConfig.php');
require_once('functions.php');

if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'superadmin') {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Dashboard - K-Cottage</title>
    <link rel="stylesheet" href="style.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .loading-pulse {
            display: inline-block;
            animation: pulse 1.5s infinite;
            color: var(--text-secondary);
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }
        .refresh-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: var(--text-secondary);
            margin-left: 10px;
            font-size: 14px;
        }
        .refresh-btn:hover {
            color: var(--text-primary);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <h1>Super Admin Dashboard</h1>
                <div class="user-info">
                    <p>Welcome, <strong><?php echo $_SESSION['username']; ?></strong> (Super Admin)</p>
                    <a href="logout.php" class="nav-btn logout"> Logout</a>
                </div>
            </div>

            <div class="nav-menu">
                <a href="manage_users.php" class="nav-btn">Manage Users</a>
                <a href="products.php" class="nav-btn">Manage Products</a>
                <a href="reports.php" class="nav-btn">View Reports</a>
                <a href="pos.php" class="nav-btn">POS System</a>
            </div>

            <!-- Alpine.js Dashboard Stats -->
            <div class="stats-grid" x-data="superAdminStats()" x-init="loadStats()">
                <div class="stat-card">
                    <h3>Total Users</h3>
                    <div class="number">
                        <span x-show="loading" class="loading-pulse">•••</span>
                        <span x-show="!loading" x-text="stats.total_users || 0"></span>
                    </div>
                    <button @click="loadStats()" class="refresh-btn" title="Refresh Stats">
                        ↻
                    </button>
                </div>
                
                <div class="stat-card">
                    <h3>Total Products</h3>
                    <div class="number">
                        <span x-show="loading" class="loading-pulse">•••</span>
                        <span x-show="!loading" x-text="stats.total_products || 0"></span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <h3>Today's Orders</h3>
                    <div class="number">
                        <span x-show="loading" class="loading-pulse">•••</span>
                        <span x-show="!loading" x-text="stats.today_orders || 0"></span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <h3>Today's Revenue</h3>
                    <div class="number">
                        <span x-show="loading" class="loading-pulse">•••</span>
                        <span x-show="!loading" x-text="'₱' + formatCurrency(stats.today_revenue || 0)"></span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <h3>Total Revenue</h3>
                    <div class="number">
                        <span x-show="loading" class="loading-pulse">•••</span>
                        <span x-show="!loading" x-text="'₱' + formatCurrency(stats.total_revenue || 0)"></span>
                    </div>
                </div>
            </div>

            <!-- Recent Orders with Alpine.js -->
            <div class="recent-activity" style="margin-top: 30px;" x-data="recentOrders()" x-init="loadOrders()">
                <h2>Recent Activity</h2>
                
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Cashier</th>
                                <th>Amount</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="order in orders" :key="order.order_id">
                                <tr>
                                    <td x-text="'#' + order.order_id"></td>
                                    <td x-text="order.cashier_name"></td>
                                    <td x-text="'₱' + formatCurrency(order.total_amount)"></td>
                                    <td x-text="formatDate(order.order_date)"></td>
                                </tr>
                            </template>
                            <tr x-show="orders.length === 0 && !loading">
                                <td colspan="4" style="text-align: center; padding: 20px; color: var(--text-secondary);">
                                    No recent orders
                                </td>
                            </tr>
                            <tr x-show="loading">
                                <td colspan="4" style="text-align: center; padding: 20px;">
                                    <span class="loading-pulse">Loading orders...</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
    function superAdminStats() {
        return {
            stats: {
                total_users: 0,
                total_products: 0,
                today_orders: 0,
                today_revenue: 0,
                total_revenue: 0
            },
            loading: true,
            
            async loadStats() {
                this.loading = true;
                
                try {
                    const response = await fetch('api/dashboard-stats.php');
                    const data = await response.json();
                    
                    if (data.success) {
                        this.stats = data.stats;
                    }
                } catch (err) {
                    console.error('Failed to fetch stats:', err);
                }
                
                this.loading = false;
            },
            
            formatCurrency(amount) {
                return new Intl.NumberFormat('en-PH', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(amount);
            }
        }
    }
    
    function recentOrders() {
        return {
            orders: [],
            loading: true,
            
            async loadOrders() {
                this.loading = true;
                
                try {
                    const response = await fetch('api/recent-orders.php');
                    const data = await response.json();
                    
                    if (data.success) {
                        this.orders = data.orders;
                    }
                } catch (err) {
                    console.error('Failed to fetch orders:', err);
                }
                
                this.loading = false;
            },
            
            formatCurrency(amount) {
                return new Intl.NumberFormat('en-PH', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(amount);
            },
            
            formatDate(dateString) {
                const date = new Date(dateString);
                return date.toLocaleDateString('en-US', {
                    month: 'short',
                    day: 'numeric',
                    year: 'numeric',
                    hour: 'numeric',
                    minute: '2-digit'
                });
            }
        }
    }
    </script>
</body>
</html>