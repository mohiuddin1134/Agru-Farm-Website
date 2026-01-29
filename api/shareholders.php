<?php
header('Content-Type: application/json');
require_once '../config.php';

$request_method = $_SERVER['REQUEST_METHOD'];
$request_uri = explode('/', trim($_SERVER['PATH_INFO'], '/'));
$endpoint = $request_uri[0] ?? '';

switch($request_method) {
    case 'GET':
        if ($endpoint === 'all') {
            getAllShareholders();
        } elseif (isset($request_uri[1])) {
            getShareholderById($request_uri[1]);
        } elseif ($endpoint === 'performance') {
            getShareholderPerformance();
        }
        break;
    
    case 'POST':
        addShareholder();
        break;
    
    case 'PUT':
        updateShareholder($request_uri[1] ?? null);
        break;
    
    default:
        http_response_code(405);
        json_response('error', 'Method not allowed');
}

function getAllShareholders() {
    global $conn;
    $sql = "SELECT sh.*, u.first_name, u.last_name, u.email, u.phone
            FROM shareholders sh
            JOIN users u ON sh.user_id = u.user_id
            WHERE sh.status = 'active'
            ORDER BY sh.share_percentage DESC";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $shareholders = [];
        while($row = $result->fetch_assoc()) {
            $shareholders[] = $row;
        }
        json_response('success', 'Shareholders retrieved', $shareholders);
    } else {
        json_response('success', 'No shareholders found', []);
    }
}

function getShareholderById($id) {
    global $conn;
    $id = intval($id);
    $sql = "SELECT sh.*, u.first_name, u.last_name, u.email, u.phone
            FROM shareholders sh
            JOIN users u ON sh.user_id = u.user_id
            WHERE sh.shareholder_id = $id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $shareholder = $result->fetch_assoc();
        json_response('success', 'Shareholder found', $shareholder);
    } else {
        http_response_code(404);
        json_response('error', 'Shareholder not found');
    }
}

function getShareholderPerformance() {
    global $conn;
    // Get overall business performance
    $sql = "SELECT 
            (SELECT SUM(total_price) FROM sales_invoices WHERE payment_status = 'paid') as total_income,
            (SELECT SUM(total_price) FROM purchase_invoices WHERE payment_status = 'paid') as total_expenses,
            COALESCE((SELECT SUM(total_price) FROM sales_invoices WHERE payment_status = 'paid'), 0) - 
            COALESCE((SELECT SUM(total_price) FROM purchase_invoices WHERE payment_status = 'paid'), 0) as profit_loss";
    
    $result = $conn->query($sql);
    if ($result) {
        $performance = $result->fetch_assoc();
        json_response('success', 'Performance data retrieved', $performance);
    } else {
        http_response_code(500);
        json_response('error', 'Error retrieving performance data');
    }
}

function addShareholder() {
    global $conn;
    $data = json_decode(file_get_contents("php://input"), true);
    
    $first_name = sanitize($data['first_name'] ?? '');
    $last_name = sanitize($data['last_name'] ?? '');
    $email = sanitize($data['email'] ?? '');
    $phone = sanitize($data['phone'] ?? '');
    $share_percentage = floatval($data['share_percentage'] ?? 0);
    $investment_amount = floatval($data['investment_amount'] ?? 0);
    $investment_date = sanitize($data['investment_date'] ?? date('Y-m-d'));
    $password = sanitize($data['password'] ?? '');
    
    if (empty($first_name) || empty($last_name) || empty($email)) {
        http_response_code(400);
        json_response('error', 'First name, last name, and email are required');
    }
    
    // Check if email exists
    $check_sql = "SELECT user_id FROM users WHERE email = '$email'";
    if ($conn->query($check_sql)->num_rows > 0) {
        http_response_code(400);
        json_response('error', 'Email already registered');
    }
    
    // Create user first
    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    $user_sql = "INSERT INTO users (first_name, last_name, email, phone, user_type, password_hash)
                 VALUES ('$first_name', '$last_name', '$email', '$phone', 'shareholder', '$password_hash')";
    
    if ($conn->query($user_sql) === TRUE) {
        $user_id = $conn->insert_id;
        
        // Then create shareholder record
        $sh_sql = "INSERT INTO shareholders (user_id, share_percentage, investment_amount, investment_date, status)
                   VALUES ($user_id, $share_percentage, $investment_amount, '$investment_date', 'active')";
        
        if ($conn->query($sh_sql) === TRUE) {
            json_response('success', 'Shareholder added successfully', ['shareholder_id' => $conn->insert_id]);
        } else {
            http_response_code(500);
            json_response('error', 'Error creating shareholder record');
        }
    } else {
        http_response_code(500);
        json_response('error', 'Error creating user account');
    }
}

function updateShareholder($id) {
    global $conn;
    $id = intval($id);
    $data = json_decode(file_get_contents("php://input"), true);
    
    $fields = [];
    if (isset($data['share_percentage'])) $fields[] = "share_percentage = " . floatval($data['share_percentage']);
    if (isset($data['status'])) $fields[] = "status = '" . sanitize($data['status']) . "'";
    
    if (empty($fields)) {
        http_response_code(400);
        json_response('error', 'No fields to update');
    }
    
    $sql = "UPDATE shareholders SET " . implode(', ', $fields) . " WHERE shareholder_id = $id";
    
    if ($conn->query($sql) === TRUE) {
        json_response('success', 'Shareholder updated successfully');
    } else {
        http_response_code(500);
        json_response('error', 'Error updating shareholder');
    }
}
?>
