<?php
// test_inventory_api.php - Test the inventory API

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// CORS headers
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Test database connection
$host = 'localhost';
$dbname = 'product_inventory';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Test insert
    $stmt = $pdo->prepare("INSERT INTO products (name, description, price, quantity, category, sku, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $result = $stmt->execute([
        'Test Product from API',
        'This is a test product',
        '19.99',
        '5',
        'Test Category',
        'TEST' . time(), // Unique SKU
        true
    ]);
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Test product inserted successfully',
            'product_id' => $pdo->lastInsertId()
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to insert test product'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
