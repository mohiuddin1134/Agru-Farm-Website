<?php
/**
 * Session Protection Helper
 * Include this file in pages that require authentication
 */

session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../pages/login.html');
    exit;
}

// Optional: Check session timeout (30 minutes)
$timeout = 1800; // 30 minutes
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > $timeout) {
    session_destroy();
    header('Location: ../pages/login.html?session=expired');
    exit;
}

// Update last activity time
$_SESSION['login_time'] = time();
?>
