<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($conn)) {
    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../config/constants.php';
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

$transactions = (new Transaction($conn))->history($_SESSION['user_id']);
$flash = getFlash();
?>
<div style="max-width:900px; margin:3rem auto; padding:0 1rem;">
    <div style="background:#fff; padding:2rem; border-radius:14px; box-shadow:0 4px 20px rgba(0,0,0,0.08);">
        <h2 style="margin-top:0; color:#0056b3;">Transaction History</h2>
        <p style="color:#555; margin-bottom:1.5rem;">Your deposit and withdrawal requests are shown below. Pending deposits are awaiting admin confirmation.</p>

        <?php if ($flash): ?>
            <div style="padding:14px; border-radius:8px; margin-bottom:1.5rem; background:<?= $flash['type'] === 'success' ? '#d4edda' : '#f8d7da' ?>; color:<?= $flash['type'] === 'success' ? '#155724' : '#721c24' ?>;">
                <?= $flash['message'] ?>
            </div>
        <?php endif; ?>

        <?php if (empty($transactions)): ?>
            <p style="color:#666;">No transactions found yet. Make a deposit or withdrawal to start tracking.</p>
        <?php else: ?>
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background:#f7f7f7; text-align:left; color:#333;">
                        <th style="padding:12px; border-bottom:1px solid #e0e0e0;">Date</th>
                        <th style="padding:12px; border-bottom:1px solid #e0e0e0;">Type</th>
                        <th style="padding:12px; border-bottom:1px solid #e0e0e0;">Amount</th>
                        <th style="padding:12px; border-bottom:1px solid #e0e0e0;">Status</th>
                        <th style="padding:12px; border-bottom:1px solid #e0e0e0;">Reference</th>
                        <th style="padding:12px; border-bottom:1px solid #e0e0e0;">Receipt</th>
                        <th style="padding:12px; border-bottom:1px solid #e0e0e0;">Note</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $tx): ?>
                        <tr style="border-bottom:1px solid #ececec;">
                            <td style="padding:12px; vertical-align:top; color:#444;"><?= date('Y-m-d H:i', strtotime($tx['created_at'])) ?></td>
                            <td style="padding:12px; vertical-align:top; color:#444; text-transform:capitalize;"><?= htmlspecialchars($tx['type']) ?></td>
                            <td style="padding:12px; vertical-align:top; color:#444;"><?= number_format($tx['amount'], 2) ?> ETB</td>
                            <td style="padding:12px; vertical-align:top; color:#444;">
                                <?php if ($tx['status'] === 'pending'): ?>
                                    <span style="background:#fff3cd; color:#856404; padding:4px 8px; border-radius:6px;">Pending</span>
                                <?php elseif ($tx['status'] === 'completed'): ?>
                                    <span style="background:#d4edda; color:#155724; padding:4px 8px; border-radius:6px;">Confirmed</span>
                                <?php else: ?>
                                    <span style="background:#f8d7da; color:#721c24; padding:4px 8px; border-radius:6px;">Failed</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding:12px; vertical-align:top; color:#444;"><?= htmlspecialchars($tx['reference']) ?></td>
                            <td style="padding:12px; vertical-align:top; color:#444;">
                                <?php if (!empty($tx['receipt_path']) && file_exists(__DIR__ . '/../' . $tx['receipt_path'])): ?>
                                    <a href="<?= htmlspecialchars($tx['receipt_path']) ?>" target="_blank" style="color:#0056b3;">View</a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td style="padding:12px; vertical-align:top; color:#444;"><?= nl2br(htmlspecialchars($tx['description'] ?? '')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
