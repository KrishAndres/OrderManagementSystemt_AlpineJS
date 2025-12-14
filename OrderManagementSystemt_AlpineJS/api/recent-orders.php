<?php
session_start();
require_once('../dbConfig.php');

header('Content-Type: application/json');

if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'superadmin') {
    echo json_encode(['error' => 'Not authenticated']);
    exit();
}

try {
    $sql = "SELECT o.*, u.username as cashier_name FROM orders o 
            LEFT JOIN users u ON o.user_id = u.user_id 
            ORDER BY o.order_date DESC LIMIT 5";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'orders' => $orders
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>