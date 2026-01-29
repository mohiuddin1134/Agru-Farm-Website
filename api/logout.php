<?php
header('Content-Type: application/json');
session_start();

// Destroy session
session_destroy();

// Clear all session variables
foreach ($_SESSION as $key => $value) {
    unset($_SESSION[$key]);
}

// Send response
echo json_encode([
    'status' => 'success',
    'message' => 'Logged out successfully'
]);
exit;
?>
