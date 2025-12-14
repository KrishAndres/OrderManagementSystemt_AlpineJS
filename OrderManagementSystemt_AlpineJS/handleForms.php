<?php  
session_start();
require_once('dbConfig.php');
require_once('functions.php');

if (isset($_POST['regBtn'])) {
    // Only super admin can register users
    if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'superadmin') {
        header('Location: register.php?error=unauthorized');
        exit();
    }

    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $added_by = $_SESSION['user_id'];

    if(empty($username) || empty($password)) {
        header('Location: register.php?error=empty_fields');
        exit();
    } else {
        if(addUser($conn, $username, $password, $role, $added_by)) {
            header('Location: manage_users.php?success=user_added');
        } else {
            header('Location: register.php?error=user_exists');
        }
    }
}

if (isset($_POST['loginBtn'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if(empty($username) || empty($password)) {
        header('Location: login.php?error=empty_fields');
        exit();
    } else {
        if(login($conn, $username, $password)) {
            if($_SESSION['role'] === 'superadmin') {
                header('Location: superadmin_dashboard.php');
            } else {
                header('Location: index.php');
            }
        } else {
            header('Location: login.php?error=invalid_credentials');
        }
    }
}

if (isset($_POST['addProductBtn'])) {
    if(!isset($_SESSION['username'])) {
        header('Location: login.php');
        exit();
    }

    $name = $_POST['name'];
    $price = $_POST['price'];
    $added_by = $_SESSION['user_id'];
    
    // Handle image upload
    $image_path = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        if(!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = uniqid() . '.' . $image_ext;
        $target_file = $target_dir . $image_name;
        
        if(move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = $target_file;
        }
    }
    
    if(addProduct($conn, $name, $price, $image_path, $added_by)) {
        header('Location: products.php?success=product_added');
    } else {
        header('Location: products.php?error=product_failed');
    }
}

if (isset($_POST['placeOrderBtn'])) {
    if(!isset($_SESSION['username'])) {
        header('Location: login.php');
        exit();
    }

    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $cash = $_POST['cash'];
    $user_id = $_SESSION['user_id'];
    
    // Get product details
    $sql = "SELECT * FROM products WHERE product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    $total_amount = $product['price'] * $quantity;
    $items = [
        [
            'product_id' => $product_id,
            'quantity' => $quantity,
            'price' => $product['price']
        ]
    ];
    
    if($cash >= $total_amount) {
        $order_id = placeOrder($conn, $user_id, $items, $total_amount, $cash);
        header("Location: order_summary.php?order_id=$order_id");
    } else {
        header('Location: pos.php?error=insufficient_cash');
    }
}

if (isset($_POST['toggleUserStatus'])) {
    if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'superadmin') {
        header('Location: manage_users.php?error=unauthorized');
        exit();
    }
    
    $user_id = $_POST['user_id'];
    $is_active = $_POST['is_active'];
    
    if(toggleUserStatus($conn, $user_id, $is_active)) {
        header('Location: manage_users.php?success=status_updated');
    } else {
        header('Location: manage_users.php?error=update_failed');
    }
}

// Process POS order from cart
if (isset($_POST['process_order'])) {
    if(!isset($_SESSION['username'])) {
        header('Location: login.php');
        exit();
    }

    $cash_paid = $_POST['cash_paid'];
    $user_id = $_SESSION['user_id'];
    $cart = $_SESSION['cart'];
    
    $total_amount = 0;
    $items = [];
    
    foreach($cart as $product_id => $item) {
        $total_amount += $item['price'] * $item['quantity'];
        $items[] = [
            'product_id' => $product_id,
            'quantity' => $item['quantity'],
            'price' => $item['price']
        ];
    }
    
    if($cash_paid >= $total_amount) {
        $order_id = placeOrder($conn, $user_id, $items, $total_amount, $cash_paid);
        $_SESSION['cart'] = [];
        header("Location: order_summary.php?order_id=$order_id");
    } else {
        header('Location: pos.php?error=insufficient_cash');
    }
    exit();
}
?>