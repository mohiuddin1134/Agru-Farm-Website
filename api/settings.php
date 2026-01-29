<?php
header('Content-Type: application/json');
require_once '../config.php';

// Create settings table if it doesn't exist
$createTable = "CREATE TABLE IF NOT EXISTS settings (
    setting_id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value LONGTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if (!$conn->query($createTable)) {
    json_response('error', 'Failed to create settings table: ' . $conn->error, null);
    exit;
}

// Handle different request methods
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Get all settings
    $sql = "SELECT * FROM settings";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $settings = array();
        while ($row = $result->fetch_assoc()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        json_response('success', 'Settings retrieved', $settings);
    } else {
        json_response('success', 'No settings found', array());
    }
} elseif ($method === 'POST') {
    // Save settings
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (!isset($data['settings']) || !is_array($data['settings'])) {
        json_response('error', 'Invalid settings data', null);
        exit;
    }
    
    $errors = array();
    $saved_count = 0;
    
    foreach ($data['settings'] as $key => $value) {
        $key = sanitize($key);
        $value = sanitize($value);
        
        // Check if setting exists
        $checkSql = "SELECT setting_id FROM settings WHERE setting_key = '$key'";
        $checkResult = $conn->query($checkSql);
        
        if ($checkResult && $checkResult->num_rows > 0) {
            // Update existing setting
            $updateSql = "UPDATE settings SET setting_value = '$value', updated_at = NOW() WHERE setting_key = '$key'";
            if ($conn->query($updateSql)) {
                $saved_count++;
            } else {
                $errors[] = "Failed to save: $key - " . $conn->error;
            }
        } else {
            // Insert new setting
            $insertSql = "INSERT INTO settings (setting_key, setting_value) VALUES ('$key', '$value')";
            if ($conn->query($insertSql)) {
                $saved_count++;
            } else {
                $errors[] = "Failed to insert: $key - " . $conn->error;
            }
        }
    }
    
    if (count($errors) > 0) {
        json_response('error', 'Some settings failed to save. Saved: ' . $saved_count, $errors);
    } else {
        json_response('success', 'All ' . $saved_count . ' settings saved successfully', array('saved_count' => $saved_count));
    }
} else {
    json_response('error', 'Invalid request method', null);
}
?>
