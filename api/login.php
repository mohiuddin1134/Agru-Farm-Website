<?php
header('Content-Type: application/json');
session_start();
require_once '../config.php';

$request_method = $_SERVER['REQUEST_METHOD'];

switch($request_method) {
    case 'POST':
        handleLogin();
        break;
    
    case 'GET':
        checkSession();
        break;
    
    default:
        http_response_code(405);
        json_response('error', 'Method not allowed');
}

function handleLogin() {
    global $conn;
    
    $data = json_decode(file_get_contents("php://input"), true);
    
    $email = sanitize($data['email'] ?? '');
    $password = sanitize($data['password'] ?? '');
    // Accept both `userType` and `user_type` from different clients
    $user_type = sanitize($data['user_type'] ?? $data['userType'] ?? 'customer');
    
    // Validate input
    if (empty($email) || empty($password)) {
        http_response_code(400);
        json_response('error', 'Email and password are required');
    }
    
    // Find user by email
    $sql = "SELECT user_id, first_name, last_name, email, user_type, password_hash 
            FROM users 
            WHERE email = '$email' AND user_type = '$user_type'";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows === 0) {
        http_response_code(401);
        json_response('error', 'Invalid email or password');
    }
    
    $user = $result->fetch_assoc();
    
    // Verify password
    if (!password_verify($password, $user['password_hash'])) {
        http_response_code(401);
        json_response('error', 'Invalid email or password');
    }
    
    // Get additional user information based on type
    $additionalInfo = [];
    
    if ($user['user_type'] === 'shareholder') {
        $sh_sql = "SELECT shareholder_id, share_percentage, investment_amount, status 
                   FROM shareholders WHERE user_id = " . $user['user_id'];
        $sh_result = $conn->query($sh_sql);
        if ($sh_result->num_rows > 0) {
            $additionalInfo = $sh_result->fetch_assoc();
        }
    }
    
    // Create session
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['user_type'] = $user['user_type'];
    $_SESSION['first_name'] = $user['first_name'];
    $_SESSION['last_name'] = $user['last_name'];
    $_SESSION['login_time'] = time();
    
    // Prepare response
    $userData = [
        'user_id' => $user['user_id'],
        'first_name' => $user['first_name'],
        'last_name' => $user['last_name'],
        'email' => $user['email'],
        'user_type' => $user['user_type'],
        'additional_info' => $additionalInfo
    ];
    
    json_response('success', 'Login successful', $userData);
}

function checkSession() {
    if (isset($_SESSION['user_id'])) {
        // Update last activity time to prevent timeout
        $_SESSION['login_time'] = time();
        
        $userData = [
            'user_id' => $_SESSION['user_id'],
            'email' => $_SESSION['email'],
            'first_name' => $_SESSION['first_name'],
            'last_name' => $_SESSION['last_name'],
            'user_type' => $_SESSION['user_type'],
            'is_logged_in' => true
        ];
        json_response('success', 'User is logged in', $userData);
    } else {
        http_response_code(200);
        json_response('error', 'User is not logged in', ['is_logged_in' => false]);
    }
}
?>
