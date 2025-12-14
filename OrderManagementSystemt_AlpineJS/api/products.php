<?php
session_start();
require_once('../dbConfig.php');
require_once('../functions.php');

header('Content-Type: application/json');

if(!isset($_SESSION['username'])) {
    echo json_encode(['error' => 'Not authenticated']);
    exit();
}

try {
    $products = getProducts($conn);
    echo json_encode([
        'success' => true,
        'products' => $products
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>