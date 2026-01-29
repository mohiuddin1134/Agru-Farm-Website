<?php
header('Content-Type: application/json');
require_once '../config.php';

$request_method = $_SERVER['REQUEST_METHOD'];
$request_uri = explode('/', trim($_SERVER['PATH_INFO'], '/'));
$endpoint = $request_uri[0] ?? '';

switch($request_method) {
    case 'GET':
        if ($endpoint === 'all') {
            getAllProducts();
        } elseif (isset($request_uri[1])) {
            getProductById($request_uri[1]);
        }
        break;
    
    case 'POST':
        addProduct();
        break;
    
    case 'PUT':
        updateProduct($request_uri[1] ?? null);
        break;
    
    case 'DELETE':
        deleteProduct($request_uri[1] ?? null);
        break;
    
    default:
        http_response_code(405);
        json_response('error', 'Method not allowed');
}

function getAllProducts() {
    global $conn;
    $sql = "SELECT * FROM products ORDER BY product_name ASC";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $products = [];
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        json_response('success', 'Products retrieved', $products);
    } else {
        json_response('success', 'No products found', []);
    }
}

function getProductById($id) {
    global $conn;
    $id = intval($id);
    $sql = "SELECT * FROM products WHERE product_id = $id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        json_response('success', 'Product found', $product);
    } else {
        http_response_code(404);
        json_response('error', 'Product not found');
    }
}

function addProduct() {
    global $conn;
    $data = json_decode(file_get_contents("php://input"), true);
    
    $product_name = sanitize($data['product_name'] ?? '');
    $category = sanitize($data['category'] ?? '');
    $description = sanitize($data['description'] ?? '');
    $unit_price = floatval($data['unit_price'] ?? 0);
    $quantity_in_stock = intval($data['quantity_in_stock'] ?? 0);
    $supplier = sanitize($data['supplier'] ?? '');
    
    if (empty($product_name) || empty($category)) {
        http_response_code(400);
        json_response('error', 'Product name and category are required');
    }
    
    $sql = "INSERT INTO products (product_name, category, description, unit_price, quantity_in_stock, supplier) 
            VALUES ('$product_name', '$category', '$description', $unit_price, $quantity_in_stock, '$supplier')";
    
    if ($conn->query($sql) === TRUE) {
        json_response('success', 'Product added successfully', ['product_id' => $conn->insert_id]);
    } else {
        http_response_code(500);
        json_response('error', 'Error adding product: ' . $conn->error);
    }
}

function updateProduct($id) {
    global $conn;
    $id = intval($id);
    $data = json_decode(file_get_contents("php://input"), true);
    
    $fields = [];
    if (isset($data['product_name'])) $fields[] = "product_name = '" . sanitize($data['product_name']) . "'";
    if (isset($data['category'])) $fields[] = "category = '" . sanitize($data['category']) . "'";
    if (isset($data['unit_price'])) $fields[] = "unit_price = " . floatval($data['unit_price']);
    if (isset($data['quantity_in_stock'])) $fields[] = "quantity_in_stock = " . intval($data['quantity_in_stock']);
    
    if (empty($fields)) {
        http_response_code(400);
        json_response('error', 'No fields to update');
    }
    
    $sql = "UPDATE products SET " . implode(', ', $fields) . " WHERE product_id = $id";
    
    if ($conn->query($sql) === TRUE) {
        json_response('success', 'Product updated successfully');
    } else {
        http_response_code(500);
        json_response('error', 'Error updating product');
    }
}

function deleteProduct($id) {
    global $conn;
    $id = intval($id);
    $sql = "DELETE FROM products WHERE product_id = $id";
    
    if ($conn->query($sql) === TRUE) {
        json_response('success', 'Product deleted successfully');
    } else {
        http_response_code(500);
        json_response('error', 'Error deleting product');
    }
}
?>
