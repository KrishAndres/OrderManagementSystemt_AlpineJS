<?php 
$host = "localhost";
$user = "root";
$password = "";
$dbname = "order_management_system_AlpineJS";
$dsn = "mysql:host={$host};dbname={$dbname}";

try {
    $conn = new PDO($dsn, $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->exec("SET time_zone = '+08:00';");
    
    // Removed the include line since tables are already created
    
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>