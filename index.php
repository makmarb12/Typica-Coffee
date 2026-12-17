<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// ፋይሎችን መጥራት
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

$conn = getDBConnection();

$action = basename($_GET['action'] ?? 'home');
$protected = ['wealth', 'deposit', 'withdrawal', 'history', 'mine'];

if (in_array($action, $protected) && !isset($_SESSION['user_id'])) {
    setFlash('error', "እባክዎ ይግቡ");
    redirect('?action=login');
    exit;
}

include __DIR__ . '/views/header.php';
$actionFile = __DIR__ . "/views/$action.php";
if (file_exists($actionFile)) {
    include $actionFile;
} else {
    echo "<h2>Page not found!</h2>";
}
include __DIR__ . '/views/footer.php';
?>
