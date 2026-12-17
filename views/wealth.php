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

require_once __DIR__ . '/../modules/User.php';
require_once __DIR__ . '/../modules/Product.php';
require_once __DIR__ . '/../modules/Preorder.php';

$user = (new User($conn))->get($_SESSION['user_id']);
$products = (new Product($conn))->all();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['preorder'])) {
    if (verifyCSRFToken($_POST['csrf'])) {
        $pid = intval($_POST['product_id']);
        $prod = array_filter($products, fn($p)=>$p['id']==$pid)[0] ?? null;
        if ($prod) {
            $msg = (new Preorder($conn))->create($_SESSION['user_id'], $pid, $prod['price']);
            setFlash('success', $msg);
        }
    }
    redirect('?action=wealth');
    exit;
}
?>
<h2>Coffee Preorder Page</h2>
<div class="account-summary">
    <p>Your Account Balance: <strong><?= number_format($user['balance'] ?? 0, 2) ?> ETB</strong></p>
</div>
<div class="risk-banner">⚠️ Note: Incomes can change according to market conditions.</div>
<div class="grid">
<?php foreach($products as $p): ?>
    <div class="card">
        <img src="<?= $p['image_url'] ?>" alt="<?= $p['name'] ?>">
        <h3><?= $p['name'] ?></h3>
        <p class="price"><?= $p['price'] ?> ETB</p>
        <form method="POST">
            <input type="hidden" name="csrf" value="<?= generateCSRFToken() ?>">
            <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
            <button class="btn-buy" type="submit" name="preorder">Buy Now</button>
        </form>
    </div>
<?php endforeach; ?>
</div>
