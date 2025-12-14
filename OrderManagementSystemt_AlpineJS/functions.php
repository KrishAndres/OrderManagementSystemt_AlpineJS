<?php  
function addUser($conn, $username, $password, $role = 'admin', $added_by = null, $is_active = 1) {
    $sql = "SELECT * FROM users WHERE username=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$username]);

    if($stmt->rowCount()==0) {
        $sql = "INSERT INTO users (username, password, role, added_by, is_active, date_added) VALUES (?,?,?,?,?, NOW())";
        $stmt = $conn->prepare($sql);
        return $stmt->execute([$username, $password, $role, $added_by, $is_active]);
    }
    return false;
}

function login($conn, $username, $password) {
    $query = "SELECT * FROM users WHERE username=? AND is_active=1";
    $stmt = $conn->prepare($query);
    $stmt->execute([$username]);

    if($stmt->rowCount() == 1) {
        $row = $stmt->fetch();
        $_SESSION['userInfo'] = $row;

        $uid = $row['user_id'];
        $uname = $row['username'];
        $role = $row['role'];
        $passHash = $row['password'];

        if(password_verify($password, $passHash)) {
            $_SESSION['user_id'] = $uid;
            $_SESSION['username'] = $uname;
            $_SESSION['role'] = $role;
            $_SESSION['userLoginStatus'] = 1;
            return true;
        }
    }
    return false;
}

function addProduct($conn, $name, $price, $image_path, $added_by) {
    $sql = "INSERT INTO products (name, price, image_path, added_by, date_added) VALUES (?,?,?,?, NOW())";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$name, $price, $image_path, $added_by]);
}

function getProducts($conn) {
    $sql = "SELECT p.*, u.username as added_by_name FROM products p 
            LEFT JOIN users u ON p.added_by = u.user_id 
            ORDER BY p.date_added DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function placeOrder($conn, $user_id, $items, $total_amount, $cash_paid) {
    $change_amount = $cash_paid - $total_amount;
    
    $sql = "INSERT INTO orders (user_id, total_amount, cash_paid, change_amount, order_date) VALUES (?,?,?,?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_id, $total_amount, $cash_paid, $change_amount]);
    $order_id = $conn->lastInsertId();

    foreach($items as $item) {
        $sql = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$order_id, $item['product_id'], $item['quantity'], $item['price']]);
    }

    return $order_id;
}

function getOrders($conn, $date_start = null, $date_end = null) {
    $sql = "SELECT o.*, u.username as cashier_name FROM orders o 
            LEFT JOIN users u ON o.user_id = u.user_id 
            WHERE 1=1";
    
    $params = [];
    
    if($date_start) {
        $sql .= " AND DATE(o.order_date) >= ?";
        $params[] = $date_start;
    }
    
    if($date_end) {
        $sql .= " AND DATE(o.order_date) <= ?";
        $params[] = $date_end;
    }
    
    $sql .= " ORDER BY o.order_date DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getOrderDetails($conn, $order_id) {
    $sql = "SELECT o.*, u.username as cashier_name FROM orders o 
            LEFT JOIN users u ON o.user_id = u.user_id 
            WHERE o.order_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$order_id]);
    $order = $stmt->fetch();
    
    $sql = "SELECT oi.*, p.name as product_name FROM order_items oi 
            LEFT JOIN products p ON oi.product_id = p.product_id 
            WHERE oi.order_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$order_id]);
    $order['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return $order;
}

function getUsers($conn) {
    $sql = "SELECT u1.*, u2.username as added_by_name FROM users u1 
            LEFT JOIN users u2 ON u1.added_by = u2.user_id 
            ORDER BY u1.date_added DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function toggleUserStatus($conn, $user_id, $is_active) {
    $sql = "UPDATE users SET is_active = ? WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$is_active, $user_id]);
}

function getDashboardStats($conn) {
    $stats = [];
    
    // Total users
    $sql = "SELECT COUNT(*) as total FROM users";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $stats['total_users'] = $stmt->fetch()['total'];
    
    // Total products
    $sql = "SELECT COUNT(*) as total FROM products";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $stats['total_products'] = $stmt->fetch()['total'];
    
    // Today's orders
    $sql = "SELECT COUNT(*) as total FROM orders WHERE DATE(order_date) = CURDATE()";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $stats['today_orders'] = $stmt->fetch()['total'];
    
    // Today's revenue
    $sql = "SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE DATE(order_date) = CURDATE()";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $stats['today_revenue'] = $stmt->fetch()['total'];
    
    // Total revenue
    $sql = "SELECT COALESCE(SUM(total_amount), 0) as total FROM orders";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $stats['total_revenue'] = $stmt->fetch()['total'];
    
    return $stats;
}
?>