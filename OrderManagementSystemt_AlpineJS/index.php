<?php 
session_start();
require_once('dbConfig.php');

if(!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>K-Cottage POS System</title>
    <link rel="stylesheet" href="style.css">
    <!-- Alpine.js CDN -->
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
        .update-info {
            grid-column: 1 / -1;
            text-align: right;
            font-size: 12px;
            color: var(--text-secondary);
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <h1>K-Cottage POS System</h1>
                <div class="user-info">
                    <p>Welcome, <strong><?php echo $_SESSION['username']; ?></strong></p>
                    <p>Role: <?php echo ucfirst($_SESSION['role']); ?></p>
                </div>
            </div>

            <div class="nav-menu">
                <?php if($_SESSION['role'] === 'superadmin'): ?>
                    <a href="superadmin_dashboard.php" class="nav-btn">Dashboard</a>
                    <a href="manage_users.php" class="nav-btn">Manage Users</a>
                <?php endif; ?>
                <a href="products.php" class="nav-btn">Manage Products</a>
                <a href="pos.php" class="nav-btn">POS System</a>
                <a href="reports.php" class="nav-btn">View Reports</a>
                <a href="logout.php" class="nav-btn logout">Logout</a>
            </div>

            <!-- Alpine.js Dashboard Stats -->
            <div class="stats-grid" x-data="dashboardStats()" x-init="loadStats()">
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
                
                <!-- Last Updated Indicator -->
                <div class="update-info">
                    <span x-show="lastUpdated">Last updated: <span x-text="lastUpdated"></span></span>
                    <span x-show="!lastUpdated && !loading">Click refresh to load stats</span>
                    <span x-show="error" style="color: var(--error);">Error: <span x-text="error"></span></span>
                </div>
            </div>
        </div>
    </div>

    <script>
    function dashboardStats() {
        return {
            stats: {
                total_users: 0,
                total_products: 0,
                today_orders: 0,
                today_revenue: 0
            },
            loading: true,
            lastUpdated: null,
            error: null,
            
            async loadStats() {
                this.loading = true;
                this.error = null;
                
                try {
                    const response = await fetch('api/dashboard-stats.php');
                    const data = await response.json();
                    
                    if (data.success) {
                        this.stats = data.stats;
                        this.lastUpdated = new Date().toLocaleTimeString();
                        
                        // Auto-refresh every 30 seconds
                        setTimeout(() => {
                            this.loadStats();
                        }, 30000);
                    } else {
                        this.error = data.error || 'Failed to load statistics';
                    }
                } catch (err) {
                    this.error = 'Network error. Please check your connection.';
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
    </script>
</body>
</html>