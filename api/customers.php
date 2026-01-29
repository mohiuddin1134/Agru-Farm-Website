<?php
header('Content-Type: application/json');
require_once '../config.php';

$request_method = $_SERVER['REQUEST_METHOD'];
$request_uri = explode('/', trim($_SERVER['PATH_INFO'], '/'));
$endpoint = $request_uri[0] ?? '';

switch($request_method) {
    case 'GET':
        if ($endpoint === 'all') {
            getAllCustomers();
        } elseif (isset($request_uri[1])) {
            getCustomerById($request_uri[1]);
        }
        break;
    
    case 'POST':
        addCustomer();
        break;
    
    case 'PUT':
        updateCustomer($request_uri[1] ?? null);
        break;
    
    default:
        http_response_code(405);
        json_response('error', 'Method not allowed');
}

function getAllCustomers() {
    global $conn;
    $sql = "SELECT * FROM users WHERE user_type = 'customer' ORDER BY first_name ASC";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $customers = [];
        while($row = $result->fetch_assoc()) {
            unset($row['password_hash']);
            $customers[] = $row;
        }
        json_response('success', 'Customers retrieved', $customers);
    } else {
        json_response('success', 'No customers found', []);
    }
}

function getCustomerById($id) {
    global $conn;
    $id = intval($id);
    $sql = "SELECT * FROM users WHERE user_id = $id AND user_type = 'customer'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $customer = $result->fetch_assoc();
        unset($customer['password_hash']);
        json_response('success', 'Customer found', $customer);
    } else {
        http_response_code(404);
        json_response('error', 'Customer not found');
    }
}

function addCustomer() {
    global $conn;
    $data = json_decode(file_get_contents("php://input"), true);
    
    $first_name = sanitize($data['first_name'] ?? '');
    $last_name = sanitize($data['last_name'] ?? '');
    $email = sanitize($data['email'] ?? '');
    $phone = sanitize($data['phone'] ?? '');
    $address = sanitize($data['address'] ?? '');
    $password = sanitize($data['password'] ?? '');
    
    if (empty($first_name) || empty($last_name) || empty($email)) {
        http_response_code(400);
        json_response('error', 'First name, last name, and email are required');
    }
    
    // Check if email already exists
    $check_sql = "SELECT user_id FROM users WHERE email = '$email'";
    if ($conn->query($check_sql)->num_rows > 0) {
        http_response_code(400);
        json_response('error', 'Email already registered');
    }
    
    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    $sql = "INSERT INTO users (first_name, last_name, email, phone, address, user_type, password_hash)
            VALUES ('$first_name', '$last_name', '$email', '$phone', '$address', 'customer', '$password_hash')";
    
    if ($conn->query($sql) === TRUE) {
        json_response('success', 'Customer registered successfully', ['user_id' => $conn->insert_id]);
    } else {
        http_response_code(500);
        json_response('error', 'Error registering customer: ' . $conn->error);
    }
}

function updateCustomer($id) {
    global $conn;
    $id = intval($id);
    $data = json_decode(file_get_contents("php://input"), true);
    
    $fields = [];
    if (isset($data['first_name'])) $fields[] = "first_name = '" . sanitize($data['first_name']) . "'";
    if (isset($data['last_name'])) $fields[] = "last_name = '" . sanitize($data['last_name']) . "'";
    if (isset($data['phone'])) $fields[] = "phone = '" . sanitize($data['phone']) . "'";
    if (isset($data['address'])) $fields[] = "address = '" . sanitize($data['address']) . "'";
    
    if (empty($fields)) {
        http_response_code(400);
        json_response('error', 'No fields to update');
    }
    
    $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE user_id = $id AND user_type = 'customer'";
    
    if ($conn->query($sql) === TRUE) {
        json_response('success', 'Customer updated successfully');
    } else {
        http_response_code(500);
        json_response('error', 'Error updating customer');
    }
}
?>
