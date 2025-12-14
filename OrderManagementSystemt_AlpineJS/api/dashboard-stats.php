<?php
session_start();
require_once('../dbConfig.php');
require_once('../functions.php');

header('Content-Type: application/json');

if(!isset($_SESSION['username'])) {
    echo json_encode(['error' => 'Not authenticated']);
    exit();
}

$stats = getDashboardStats($conn);

echo json_encode([
    'success' => true,
    'stats' => $stats,
    'lastUpdated' => date('Y-m-d H:i:s')
]);
?>