<?php
// edit_product.php - Edit existing product

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// CORS headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

// Handle OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Database connection
$host = 'localhost';
$dbname = 'product_inventory';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]);
    exit();
}

// Get the data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Validate required fields
if (empty($data['id']) || empty($data['name']) || empty($data['description']) || 
    empty($data['price']) || empty($data['quantity']) || empty($data['category']) || empty($data['sku'])) {
    echo json_encode(['error' => 'All fields are required']);
    exit();
}

// Check if SKU already exists (excluding current product)
$stmt = $pdo->prepare("SELECT id FROM products WHERE sku = ? AND id != ?");
$stmt->execute([$data['sku'], $data['id']]);
if ($stmt->fetch()) {
    echo json_encode(['error' => 'SKU already exists']);
    exit();
}

// Update the product
try {
    $sql = "UPDATE products SET name = ?, description = ?, price = ?, quantity = ?, category = ?, sku = ?, is_active = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    
    $is_active = isset($data['is_active']) ? (bool)$data['is_active'] : true;
    
    $result = $stmt->execute([
        $data['name'],
        $data['description'],
        $data['price'],
        $data['quantity'],
        $data['category'],
        $data['sku'],
        $is_active,
        $data['id']
    ]);
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Product updated successfully',
            'product_id' => $data['id']
        ]);
    } else {
        echo json_encode(['error' => 'Failed to update product']);
    }
    
} catch (PDOException $e) {
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
