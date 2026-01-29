<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'agru_farm');

// Create database connection
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Set charset to UTF-8
    $conn->set_charset("utf8");
    
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

// Business Configuration
define('BUSINESS_NAME', 'Agro Farm');
define('BUSINESS_CURRENCY', 'USD');
define('TIMEZONE', 'UTC');

// Set timezone
date_default_timezone_set(TIMEZONE);

// API Base URL
define('API_BASE_URL', 'http://localhost/api');

// Session Configuration
define('SESSION_TIMEOUT', 1800); // 30 minutes

// Helper Functions
function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(trim($data));
}

function json_response($status, $message, $data = null) {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => $status,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

function log_activity($user_id, $action, $details = null) {
    global $conn;
    $date = date('Y-m-d H:i:s');
    // Log to activity table if needed
}
?>
