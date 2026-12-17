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

require_once __DIR__ . '/../modules/Transaction.php';
require_once __DIR__ . '/../modules/User.php';

$user = (new User($conn))->get($_SESSION['user_id']);
if (!$user) {
    setFlash('error', 'User account not found');
    redirect('?action=login');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['csrf']) && verifyCSRFToken($_POST['csrf'])) {
        $amount = floatval(str_replace(',', '.', $_POST['amount'] ?? '0'));
        $description = sanitize($_POST['description'] ?? 'Withdrawal request');

        $transaction = new Transaction($conn);
        $result = $transaction->withdraw($_SESSION['user_id'], $amount, $description);

        if (substr($result, 0, 3) === 'WDL') {
            setFlash('success', "Withdrawal successful. Reference: $result");
        } else {
            setFlash('error', $result);
        }
    } else {
        setFlash('error', 'የደህንነት ስህተት');
    }

    redirect('?action=withdrawal');
    exit;
}

$flash = getFlash();
?>
<div style="max-width:500px; margin:3rem auto; padding:0 1rem;">
    <div style="background:#fff; padding:2.5rem; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.08);">
        <h2 style="text-align:center; color:#0056b3; margin-bottom:1rem;">Withdraw Funds</h2>
        <p style="text-align:center; color:#666; margin-bottom:1.5rem;">Current balance: <strong><?= number_format($user['balance'] ?? 0, 2) ?> ETB</strong></p>

        <?php if ($flash): ?>
            <div style="padding:12px; border-radius:6px; margin-bottom:1.5rem; text-align:center;
                background:<?= $flash['type'] === 'success' ? '#d4edda' : '#f8d7da' ?>;
                color:<?= $flash['type'] === 'success' ? '#155724' : '#721c24' ?>;">
                <?= $flash['message'] ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="hidden" name="csrf" value="<?= generateCSRFToken() ?>">

            <div style="margin-bottom:1.2rem;">
                <label style="display:block; margin-bottom:0.4rem; font-weight:500;">Amount (ETB)</label>
                <input type="number" step="0.01" min="1" name="amount" required placeholder="1000.00"
                    style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;">
            </div>

            <div style="margin-bottom:1.2rem;">
                <label style="display:block; margin-bottom:0.4rem; font-weight:500;">Description</label>
                <input type="text" name="description" placeholder="Withdrawal description"
                    style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;">
            </div>

            <button type="submit" style="width:100%; padding:12px; background:#0056b3; color:#fff;
                border:none; border-radius:6px; font-weight:600; cursor:pointer;">Withdraw</button>
        </form>

        <p style="text-align:center; margin-top:1.5rem; color:#666;">
            <a href="?action=deposit" style="color:#0056b3; font-weight:600;">Go to deposit</a>
        </p>
    </div>
</div>
