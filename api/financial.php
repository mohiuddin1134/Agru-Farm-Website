<?php
header('Content-Type: application/json');
require_once '../config.php';

$request_method = $_SERVER['REQUEST_METHOD'];
$request_uri = explode('/', trim($_SERVER['PATH_INFO'], '/'));
$endpoint = $request_uri[0] ?? '';

switch($request_method) {
    case 'GET':
        if ($endpoint === 'balance-sheet') {
            getBalanceSheet();
        } elseif ($endpoint === 'income-statement') {
            getIncomeStatement();
        } elseif ($endpoint === 'summary') {
            getFinancialSummary();
        }
        break;
    
    case 'POST':
        if ($endpoint === 'update-sheet') {
            updateBalanceSheet();
        }
        break;
    
    default:
        http_response_code(405);
        json_response('error', 'Method not allowed');
}

function getBalanceSheet() {
    global $conn;
    // Get the latest balance sheet
    $sql = "SELECT * FROM balance_sheet ORDER BY financial_period DESC LIMIT 1";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $sheet = $result->fetch_assoc();
        json_response('success', 'Balance sheet retrieved', $sheet);
    } else {
        // Return default values if no sheet exists
        $default = [
            'total_income' => 0,
            'total_expenses' => 0,
            'total_assets' => 0,
            'total_liabilities' => 0,
            'profit_loss' => 0
        ];
        json_response('success', 'No balance sheet found', $default);
    }
}

function getIncomeStatement() {
    global $conn;
    $sql = "SELECT 
            COALESCE(SUM(si.total_price), 0) as total_sales,
            COUNT(DISTINCT si.sales_id) as total_transactions,
            COALESCE(AVG(si.total_price), 0) as average_sale
            FROM sales_invoices si
            WHERE si.payment_status = 'paid'";
    
    $result = $conn->query($sql);
    if ($result) {
        $statement = $result->fetch_assoc();
        json_response('success', 'Income statement retrieved', $statement);
    } else {
        http_response_code(500);
        json_response('error', 'Error retrieving income statement');
    }
}

function getFinancialSummary() {
    global $conn;
    $sql = "SELECT 
            (SELECT COALESCE(SUM(total_price), 0) FROM sales_invoices WHERE payment_status = 'paid') as total_income,
            (SELECT COALESCE(SUM(total_price), 0) FROM purchase_invoices WHERE payment_status = 'paid') as total_expenses,
            (SELECT COUNT(*) FROM sales_invoices) as total_sales,
            (SELECT COUNT(*) FROM purchase_invoices) as total_purchases,
            (SELECT COUNT(*) FROM users WHERE user_type = 'customer') as total_customers,
            (SELECT COUNT(*) FROM shareholders WHERE status = 'active') as total_shareholders";
    
    $result = $conn->query($sql);
    if ($result) {
        $summary = $result->fetch_assoc();
        // Calculate profit/loss
        $summary['profit_loss'] = $summary['total_income'] - $summary['total_expenses'];
        json_response('success', 'Financial summary retrieved', $summary);
    } else {
        http_response_code(500);
        json_response('error', 'Error retrieving financial summary');
    }
}

function updateBalanceSheet() {
    global $conn;
    $data = json_decode(file_get_contents("php://input"), true);
    
    $total_income = floatval($data['total_income'] ?? 0);
    $total_expenses = floatval($data['total_expenses'] ?? 0);
    $total_assets = floatval($data['total_assets'] ?? 0);
    $total_liabilities = floatval($data['total_liabilities'] ?? 0);
    $profit_loss = $total_income - $total_expenses;
    $financial_period = sanitize($data['financial_period'] ?? date('Y-m-d'));
    
    $sql = "INSERT INTO balance_sheet (financial_period, total_income, total_expenses, total_assets, total_liabilities, profit_loss)
            VALUES ('$financial_period', $total_income, $total_expenses, $total_assets, $total_liabilities, $profit_loss)";
    
    if ($conn->query($sql) === TRUE) {
        json_response('success', 'Balance sheet updated successfully', ['profit_loss' => $profit_loss]);
    } else {
        http_response_code(500);
        json_response('error', 'Error updating balance sheet: ' . $conn->error);
    }
}
?>
