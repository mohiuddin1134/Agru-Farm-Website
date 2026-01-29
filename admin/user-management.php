<?php require_once __DIR__ . '/../api/admin_session_check.php';
// Serve the static HTML content with server-side session protection
readfile(__DIR__ . '/user-management.html');
exit;
?>
