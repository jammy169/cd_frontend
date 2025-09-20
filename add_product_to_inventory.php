<?php
// add_product_to_inventory.php - Add products to your existing inventory system

// Enable error reporting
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

// Log the received data
error_log('Received data: ' . print_r($data, true));

// Validate required fields
if (empty($data['name']) || empty($data['description']) || empty($data['price']) || 
    empty($data['quantity']) || empty($data['category']) || empty($data['sku'])) {
    echo json_encode(['error' => 'All fields are required']);
    exit();
}

// Check if SKU already exists
$stmt = $pdo->prepare("SELECT id FROM products WHERE sku = ?");
$stmt->execute([$data['sku']]);
if ($stmt->fetch()) {
    echo json_encode(['error' => 'SKU already exists']);
    exit();
}

// Insert the product
try {
    $sql = "INSERT INTO products (name, description, price, quantity, category, sku, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    $is_active = isset($data['is_active']) ? (bool)$data['is_active'] : true;
    
    $result = $stmt->execute([
        $data['name'],
        $data['description'],
        $data['price'],
        $data['quantity'],
        $data['category'],
        $data['sku'],
        $is_active
    ]);
    
    if ($result) {
        $product_id = $pdo->lastInsertId();
        echo json_encode([
            'success' => true,
            'message' => 'Product added successfully to inventory',
            'product_id' => $product_id,
            'data' => [
                'id' => $product_id,
                'name' => $data['name'],
                'description' => $data['description'],
                'price' => $data['price'],
                'quantity' => $data['quantity'],
                'category' => $data['category'],
                'sku' => $data['sku'],
                'is_active' => $is_active
            ]
        ]);
    } else {
        echo json_encode(['error' => 'Failed to insert product']);
    }
    
} catch (PDOException $e) {
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
