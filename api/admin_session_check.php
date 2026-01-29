<?php
// Admin session protection - include this at top of admin PHP pages
session_start();

// Redirect to admin login if not logged in or not admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../admin/login.html');
    exit;
}

// Optional: Check session timeout (30 minutes)
$timeout = 1800; // 30 minutes
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > $timeout) {
    session_destroy();
    header('Location: ../admin/login.html?session=expired');
    exit;
}

// Update last activity time
$_SESSION['login_time'] = time();
?>
