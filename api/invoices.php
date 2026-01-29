<?php
header('Content-Type: application/json');
require_once '../config.php';

$request_method = $_SERVER['REQUEST_METHOD'];
$request_uri = explode('/', trim($_SERVER['PATH_INFO'], '/'));
$endpoint = $request_uri[0] ?? '';

switch($request_method) {
    case 'GET':
        if ($endpoint === 'all') {
            getAllInvoices();
        } elseif (isset($request_uri[1])) {
            getInvoiceById($request_uri[1]);
        }
        break;
    
    case 'POST':
        addInvoice();
        break;
    
    case 'PUT':
        updateInvoiceStatus($request_uri[1] ?? null);
        break;
    
    default:
        http_response_code(405);
        json_response('error', 'Method not allowed');
}

function getAllInvoices() {
    global $conn;
    $sql = "SELECT si.*, p.product_name, u.first_name, u.last_name 
            FROM sales_invoices si
            JOIN products p ON si.product_id = p.product_id
            JOIN users u ON si.user_id = u.user_id
            ORDER BY si.sale_date DESC";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $invoices = [];
        while($row = $result->fetch_assoc()) {
            $invoices[] = $row;
        }
        json_response('success', 'Invoices retrieved', $invoices);
    } else {
        json_response('success', 'No invoices found', []);
    }
}

function getInvoiceById($id) {
    global $conn;
    $id = intval($id);
    $sql = "SELECT si.*, p.product_name, u.first_name, u.last_name, u.email
            FROM sales_invoices si
            JOIN products p ON si.product_id = p.product_id
            JOIN users u ON si.user_id = u.user_id
            WHERE si.sales_id = $id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $invoice = $result->fetch_assoc();
        json_response('success', 'Invoice found', $invoice);
    } else {
        http_response_code(404);
        json_response('error', 'Invoice not found');
    }
}

function addInvoice() {
    global $conn;
    $data = json_decode(file_get_contents("php://input"), true);
    
    $user_id = intval($data['user_id'] ?? 0);
    $product_id = intval($data['product_id'] ?? 0);
    $quantity = intval($data['quantity'] ?? 0);
    $unit_price = floatval($data['unit_price'] ?? 0);
    $total_price = $quantity * $unit_price;
    $sale_date = sanitize($data['sale_date'] ?? date('Y-m-d'));
    $payment_status = sanitize($data['payment_status'] ?? 'pending');
    $payment_method = sanitize($data['payment_method'] ?? 'cash');
    $notes = sanitize($data['notes'] ?? '');
    
    // Generate invoice number
    $invoice_number = 'INV-' . date('YmdHis') . '-' . rand(1000, 9999);
    
    if ($user_id <= 0 || $product_id <= 0) {
        http_response_code(400);
        json_response('error', 'User and product are required');
    }
    
    $sql = "INSERT INTO sales_invoices (invoice_number, user_id, product_id, quantity, unit_price, total_price, sale_date, payment_status, payment_method, notes)
            VALUES ('$invoice_number', $user_id, $product_id, $quantity, $unit_price, $total_price, '$sale_date', '$payment_status', '$payment_method', '$notes')";
    
    if ($conn->query($sql) === TRUE) {
        json_response('success', 'Invoice created successfully', ['invoice_id' => $conn->insert_id, 'invoice_number' => $invoice_number]);
    } else {
        http_response_code(500);
        json_response('error', 'Error creating invoice: ' . $conn->error);
    }
}

function updateInvoiceStatus($id) {
    global $conn;
    $id = intval($id);
    $data = json_decode(file_get_contents("php://input"), true);
    
    $payment_status = sanitize($data['payment_status'] ?? 'pending');
    
    $sql = "UPDATE sales_invoices SET payment_status = '$payment_status' WHERE sales_id = $id";
    
    if ($conn->query($sql) === TRUE) {
        json_response('success', 'Invoice updated successfully');
    } else {
        http_response_code(500);
        json_response('error', 'Error updating invoice');
    }
}
?>
