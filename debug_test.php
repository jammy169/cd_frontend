<?php
// debug_test.php - Super simple test to find the issue

// Enable all error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// CORS headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

// Handle OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Test 1: Basic PHP response
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode([
        'status' => 'PHP is working',
        'method' => 'GET',
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    exit;
}

// Test 2: Database connection
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=product_inventory;charset=utf8", 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Test insert
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, quantity, category, sku, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $result = $stmt->execute([
            'Test Product',
            'Test Description',
            '10.00',
            '5',
            'Test Category',
            'TEST' . time(), // Unique SKU
            true
        ]);
        
        if ($result) {
            echo json_encode([
                'status' => 'SUCCESS',
                'message' => 'Product inserted successfully',
                'product_id' => $pdo->lastInsertId()
            ]);
        } else {
            echo json_encode([
                'status' => 'ERROR',
                'message' => 'Failed to insert product'
            ]);
        }
        
    } catch (Exception $e) {
        echo json_encode([
            'status' => 'ERROR',
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
}
?>
