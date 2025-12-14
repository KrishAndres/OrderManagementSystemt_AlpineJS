<?php
session_start();
require_once('dbConfig.php');
require_once('functions.php');

if(!isset($_SESSION['username']) || empty($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// Get products for initial load
$products = getProducts($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS - K-Cottage</title>
    <link rel="stylesheet" href="style.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .pos-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-top: 20px;
        }
        
        .menu-section, .order-section {
            background: var(--bg-card);
            border: 1px solid var(--border-primary);
            border-radius: 8px;
            padding: 20px;
        }
        
        .menu-items {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        
        .menu-item {
            background: var(--bg-secondary);
            border: 1px solid var(--border-primary);
            border-radius: 8px;
            padding: 15px;
            text-align: center;
        }
        
        .menu-item-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 6px;
            margin: 0 auto 10px;
            display: block;
        }
        
        .menu-item-name {
            font-weight: bold;
            color: var(--text-primary);
            margin-bottom: 5px;
        }
        
        .menu-item-price {
            color: var(--text-primary);
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .quantity-control {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 10px;
        }
        
        .quantity-input {
            width: 60px;
            padding: 5px;
            border: 1px solid var(--border-primary);
            border-radius: 4px;
            background: transparent;
            color: var(--text-primary);
            text-align: center;
        }
        
        .add-to-order-btn {
            width: 100%;
            padding: 8px;
            background: var(--accent-primary);
            color: var(--bg-primary);
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .add-to-order-btn:hover {
            background: var(--text-primary);
        }
        
        .order-items {
            max-height: 300px;
            overflow-y: auto;
            margin-bottom: 20px;
        }
        
        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid var(--border-primary);
        }
        
        .order-item-info {
            flex: 1;
        }
        
        .order-item-name {
            font-weight: 500;
        }
        
        .order-item-details {
            font-size: 0.9em;
            color: var(--text-secondary);
        }
        
        .order-item-price {
            font-weight: bold;
        }
        
        .remove-item {
            color: var(--error);
            background: none;
            border: none;
            cursor: pointer;
            margin-left: 10px;
            font-size: 12px;
        }
        
        .total-section {
            background: var(--bg-secondary);
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .total-amount {
            font-size: 1.3em;
            font-weight: bold;
            color: var(--text-primary);
        }
        
        .payment-section {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .payment-input {
            padding: 10px;
            border: 1px solid var(--border-primary);
            border-radius: 4px;
            background: transparent;
            color: var(--text-primary);
        }
        
        .pay-btn {
            padding: 12px;
            background: var(--success);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .pay-btn:disabled {
            background: var(--text-muted);
            cursor: not-allowed;
        }
        
        .pay-btn:hover:not(:disabled) {
            background: #00cc77;
        }
        
        .empty-cart {
            text-align: center;
            padding: 30px;
            color: var(--text-secondary);
        }
        
        .section-title {
            color: var(--text-primary);
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border-primary);
        }
        
        .loading-pulse {
            display: inline-block;
            animation: pulse 1.5s infinite;
            color: var(--text-secondary);
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }
        
        .error-message {
            background: rgba(255, 68, 68, 0.1);
            border: 1px solid var(--error);
            color: var(--error);
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <h1>K-Cottage POS System</h1>
                <div class="user-info">
                    <p>Welcome, <?php echo htmlspecialchars($_SESSION['username'] ?? 'Guest'); ?></p>
                    <a href="index.php" class="nav-btn">Back to Dashboard</a>
                </div>
            </div>

            <div class="nav-menu">
                <a href="products.php" class="nav-btn">Add New Product</a>
                <a href="reports.php" class="nav-btn">View Reports</a>
                <?php if(($_SESSION['role'] ?? '') === 'superadmin'): ?>
                    <a href="superadmin_dashboard.php" class="nav-btn">Admin Dashboard</a>
                <?php endif; ?>
            </div>

            <!-- Alpine.js POS System -->
            <div class="pos-container">
                <!-- Menu Section -->
                <div class="menu-section">
                    <h2 class="section-title">Menu</h2>
                    <div class="menu-items">
                        <?php if(!empty($products)): ?>
                            <?php foreach($products as $product): ?>
                            <div class="menu-item">
                                <?php if(!empty($product['image_path'])): ?>
                                <img src="<?php echo htmlspecialchars($product['image_path']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     class="menu-item-image">
                                <?php else: ?>
                                <div style="width: 100px; height: 100px; background: var(--bg-primary); 
                                     display: flex; align-items: center; justify-content: center; 
                                     border-radius: 6px; margin: 0 auto 10px; border: 1px solid var(--border-primary);">
                                    <span style="color: var(--text-muted); font-size: 12px;">No Image</span>
                                </div>
                                <?php endif; ?>
                                
                                <div class="menu-item-name"><?php echo htmlspecialchars($product['name']); ?></div>
                                <div class="menu-item-price">₱<?php echo number_format($product['price'], 2); ?></div>
                                
                                <div class="quantity-control">
                                    <label>Qty:</label>
                                    <input type="number" 
                                           x-model="quantity_<?php echo $product['product_id']; ?>" 
                                           value="1" min="1" class="quantity-input">
                                </div>
                                <button @click="addToCart(<?php echo $product['product_id']; ?>, 
                                         '<?php echo addslashes($product['name']); ?>', 
                                         <?php echo $product['price']; ?>, 
                                         quantity_<?php echo $product['product_id']; ?> || 1)" 
                                        class="add-to-order-btn">
                                    Add to Order
                                </button>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: var(--text-secondary);">
                                <p>No products available</p>
                                <a href="products.php" class="btn" style="margin-top: 10px;">Add New Product</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Order Section with Alpine.js -->
                <div class="order-section" x-data="posCart()" x-init="init()">
                    <h2 class="section-title">Ordered Items</h2>
                    
                    <div class="order-items">
                        <template x-if="cart.length === 0">
                            <div class="empty-cart">No items in your order yet</div>
                        </template>
                        
                        <template x-for="item in cart" :key="item.product_id">
                            <div class="order-item">
                                <div class="order-item-info">
                                    <div class="order-item-name" x-text="item.name"></div>
                                    <div class="order-item-details" 
                                         x-text="`${item.quantity} x ₱${formatCurrency(item.price)}`"></div>
                                </div>
                                <div class="order-item-price" 
                                     x-text="'₱' + formatCurrency(item.price * item.quantity)"></div>
                                <button @click="removeFromCart(item.product_id)" class="remove-item">Remove</button>
                            </div>
                        </template>
                    </div>
                    
                    <template x-if="cart.length > 0">
                        <div>
                            <div class="total-section">
                                <div class="total-row">
                                    <span>Subtotal:</span>
                                    <span x-text="'₱' + formatCurrency(total)"></span>
                                </div>
                                <div class="total-row total-amount">
                                    <span>Total:</span>
                                    <span x-text="'₱' + formatCurrency(total)"></span>
                                </div>
                            </div>
                            
                            <div class="payment-section">
                                <input type="number" x-model="cashPaid" step="0.01" :min="total" 
                                       class="payment-input" placeholder="Enter the amount here" required>
                                
                                <div x-show="cashPaid < total && cashPaid > 0" class="error-message">
                                    Insufficient cash! Need ₱<span x-text="formatCurrency(total - cashPaid)"></span> more.
                                </div>
                                
                                <div x-show="cashPaid > total" style="color: var(--success); font-size: 14px; margin-top: 5px;">
                                    Change: ₱<span x-text="formatCurrency(cashPaid - total)"></span>
                                </div>
                                
                                <button @click="processOrder()" 
                                        :disabled="cashPaid < total || cashPaid <= 0 || processing" 
                                        class="pay-btn">
                                    <span x-show="!processing">Pay Now</span>
                                    <span x-show="processing" class="loading-pulse">Processing...</span>
                                </button>
                                
                                <button @click="clearCart()" class="btn btn-secondary" 
                                        style="width: 100%; padding: 10px;">
                                    Clear Cart
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <script>
    function posCart() {
        return {
            cart: [],
            total: 0,
            cashPaid: 0,
            processing: false,
            error: null,
            
            init() {
                // Load cart from localStorage
                const savedCart = localStorage.getItem('pos_cart');
                if (savedCart) {
                    try {
                        this.cart = JSON.parse(savedCart);
                        this.calculateTotal();
                    } catch (e) {
                        console.error('Error loading cart:', e);
                        this.clearCart();
                    }
                }
                
                // Auto-save cart every 5 seconds
                setInterval(() => {
                    this.saveCart();
                }, 5000);
            },
            
            addToCart(productId, name, price, quantity = 1) {
                quantity = parseInt(quantity) || 1;
                
                // Find if product already in cart
                const existingIndex = this.cart.findIndex(item => item.product_id == productId);
                
                if (existingIndex > -1) {
                    // Update quantity
                    this.cart[existingIndex].quantity += quantity;
                } else {
                    // Add new item
                    this.cart.push({
                        product_id: productId,
                        name: name,
                        price: parseFloat(price),
                        quantity: quantity
                    });
                }
                
                this.saveCart();
                this.calculateTotal();
                this.showNotification(`${name} added to cart`);
            },
            
            removeFromCart(productId) {
                const item = this.cart.find(item => item.product_id == productId);
                if (item) {
                    this.showNotification(`${item.name} removed from cart`);
                }
                
                this.cart = this.cart.filter(item => item.product_id != productId);
                this.saveCart();
                this.calculateTotal();
            },
            
            clearCart() {
                this.cart = [];
                this.cashPaid = 0;
                this.saveCart();
                this.calculateTotal();
                this.showNotification('Cart cleared');
            },
            
            calculateTotal() {
                this.total = this.cart.reduce((sum, item) => {
                    return sum + (item.price * item.quantity);
                }, 0);
            },
            
            saveCart() {
                localStorage.setItem('pos_cart', JSON.stringify(this.cart));
            },
            
            async processOrder() {
                if (this.cashPaid < this.total || this.cart.length === 0 || this.processing) return;
                
                this.processing = true;
                this.error = null;
                
                try {
                    const formData = new FormData();
                    formData.append('process_order', 'true');
                    formData.append('cash_paid', this.cashPaid);
                    formData.append('cart_data', JSON.stringify(this.cart));
                    
                    const response = await fetch('handleForms.php', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const result = await response.text();
                    
                    if (response.ok) {
                        // Success - redirect to order summary
                        try {
                            const data = JSON.parse(result);
                            if (data.success && data.order_id) {
                                window.location.href = `order_summary.php?order_id=${data.order_id}`;
                            } else {
                                throw new Error(data.error || 'Unknown error');
                            }
                        } catch (e) {
                            // If not JSON, assume it's a redirect in HTML
                            if (result.includes('order_summary.php')) {
                                window.location.href = result.match(/order_summary\.php\?order_id=\d+/)[0];
                            } else {
                                this.error = 'Failed to process order';
                            }
                        }
                    } else {
                        this.error = 'Server error occurred';
                    }
                } catch (err) {
                    console.error('Error processing order:', err);
                    this.error = 'Network error. Please try again.';
                }
                
                this.processing = false;
            },
            
            formatCurrency(amount) {
                return new Intl.NumberFormat('en-PH', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(amount);
            },
            
            showNotification(message) {
                // Create a simple notification
                const notification = document.createElement('div');
                notification.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: var(--success);
                    color: white;
                    padding: 10px 20px;
                    border-radius: 6px;
                    z-index: 1000;
                    animation: fadeInOut 3s ease-in-out;
                `;
                notification.textContent = message;
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    notification.remove();
                }, 3000);
            }
        }
    }
    
    // Add CSS for notification animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes fadeInOut {
            0%, 100% { opacity: 0; transform: translateY(-10px); }
            10%, 90% { opacity: 1; transform: translateY(0); }
        }
    `;
    document.head.appendChild(style);
    
    // Initialize quantity controls for each product
    document.addEventListener('alpine:init', () => {
        <?php foreach($products as $product): ?>
        Alpine.reactive({
            ['quantity_<?php echo $product['product_id']; ?>']: 1
        });
        <?php endforeach; ?>
    });
    </script>
</body>
</html>