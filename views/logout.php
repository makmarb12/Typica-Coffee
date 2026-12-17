<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($conn)) {
    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../includes/csrf.php';
    require_once __DIR__ . '/../includes/functions.php';
    require_once __DIR__ . '/../includes/auth.php';
    $conn = getDBConnection();
}

// Clear all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Set flash message for logout
setFlash('success', 'You have been logged out successfully.');

// Redirect to home page
redirect('?action=home');
exit;
?>