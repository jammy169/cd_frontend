<?php
// add_product.php - PHP API for adding products to MySQL database

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// CORS headers for local development
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit();
}

// Database configuration
$host = 'localhost';
$dbname = 'product_inventory';
$username = 'root';
$password = '';

try {
    // Create PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]);
    exit();
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Debug: Log the received data
error_log('Received data: ' . print_r($input, true));

// Validate required fields
$required_fields = ['name', 'description', 'price', 'quantity', 'category', 'sku'];
$errors = [];

foreach ($required_fields as $field) {
    if (!isset($input[$field]) || empty(trim($input[$field]))) {
        $errors[] = "Field '$field' is required";
    }
}

// Additional validation
if (!empty($input['price']) && (!is_numeric($input['price']) || $input['price'] < 0)) {
    $errors[] = 'Price must be a positive number';
}

if (!empty($input['quantity']) && (!is_numeric($input['quantity']) || $input['quantity'] < 0)) {
    $errors[] = 'Quantity must be a positive integer';
}

if (!empty($input['sku'])) {
    // Check if SKU already exists
    $stmt = $pdo->prepare("SELECT id FROM products WHERE sku = ?");
    $stmt->execute([$input['sku']]);
    if ($stmt->fetch()) {
        $errors[] = 'SKU already exists';
    }
}

// Return validation errors if any
if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['error' => 'Validation failed', 'details' => $errors]);
    exit();
}

try {
    // Prepare and execute insert statement
    $sql = "INSERT INTO products (name, description, price, quantity, category, sku, is_active) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $pdo->prepare($sql);
    $is_active = isset($input['is_active']) ? (bool)$input['is_active'] : true;
    
    $stmt->execute([
        $input['name'],
        $input['description'],
        $input['price'],
        $input['quantity'],
        $input['category'],
        $input['sku'],
        $is_active
    ]);
    
    $product_id = $pdo->lastInsertId();
    
    // Return success response
    echo json_encode([
        'success' => true,
        'message' => 'Product added successfully',
        'product_id' => $product_id,
        'data' => [
            'id' => $product_id,
            'name' => $input['name'],
            'description' => $input['description'],
            'price' => $input['price'],
            'quantity' => $input['quantity'],
            'category' => $input['category'],
            'sku' => $input['sku'],
            'is_active' => $is_active
        ]
    ]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to insert product: ' . $e->getMessage()]);
}
?>
