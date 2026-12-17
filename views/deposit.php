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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['csrf']) && verifyCSRFToken($_POST['csrf'])) {
        $amount = floatval(str_replace(',', '.', $_POST['amount'] ?? '0'));
        $description = sanitize($_POST['description'] ?? 'Deposit funds');

        if ($amount < MIN_DEPOSIT) {
            setFlash('error', "Minimum deposit is " . number_format(MIN_DEPOSIT, 2) . " ETB.");
        } elseif ($amount > MAX_DEPOSIT) {
            setFlash('error', "Maximum deposit is " . number_format(MAX_DEPOSIT, 2) . " ETB.");
        } elseif (empty($_FILES['receipt']['name'])) {
            setFlash('error', 'Please upload a receipt or screenshot of your deposit.');
        } else {
            if ($_FILES['receipt']['error'] !== UPLOAD_ERR_OK) {
                setFlash('error', 'Receipt upload failed. Please try again.');
            } else {
                $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                $fileType = mime_content_type($_FILES['receipt']['tmp_name']);
                if (!in_array($fileType, $allowedTypes, true)) {
                    setFlash('error', 'Receipt must be a JPEG, PNG, GIF, or WEBP image.');
                } elseif ($_FILES['receipt']['size'] > MAX_RECEIPT_SIZE) {
                    setFlash('error', 'Receipt file is too large. Maximum size is 5 MB.');
                } else {
                    $uploadDir = __DIR__ . '/../' . RECEIPT_UPLOAD_DIR;
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    $extension = pathinfo($_FILES['receipt']['name'], PATHINFO_EXTENSION);
                    $filename = 'receipt_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . strtolower($extension);
                    $destination = $uploadDir . '/' . $filename;
                    if (move_uploaded_file($_FILES['receipt']['tmp_name'], $destination)) {
                        $receiptPath = RECEIPT_UPLOAD_DIR . '/' . $filename;
                        $transaction = new Transaction($conn);
                        $result = $transaction->deposit($_SESSION['user_id'], $amount, $description, $receiptPath);

                        if (substr($result, 0, 3) === 'DEP') {
                            setFlash('success', "Deposit request submitted. Reference: $result. Your receipt has been sent to admin for verification.");
                        } else {
                            setFlash('error', $result);
                        }
                    } else {
                        setFlash('error', 'Unable to save the receipt upload. Please try again.');
                    }
                }
            }
        }
    } else {
        setFlash('error', 'Security error');
    }

    redirect('?action=deposit');
    exit;
}

$flash = getFlash();
?>
<div style="max-width:500px; margin:3rem auto; padding:0 1rem;">
    <div style="background:#fff; padding:2.5rem; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.08);">
        <h2 style="text-align:center; color:#0056b3; margin-bottom:1rem;">Deposit Funds</h2>
        <p style="text-align:center; color:#666; margin-bottom:0.75rem;">Current balance: <strong><?= number_format($user['balance'] ?? 0, 2) ?> ETB</strong></p>
        <div style="background:#f1f7ff; border:1px solid #dbe9ff; border-radius:10px; padding:1rem; margin-bottom:1rem; color:#1a4d8f;">
            <p style="margin:0 0 0.5rem; font-weight:600;">Account Number to Deposit</p>
            <p style="margin:0.25rem 0;">Bank: <strong><?= BANK_NAME ?></strong></p>
            <p style="margin:0.25rem 0;">Account number: <strong><?= BANK_ACCOUNT ?></strong></p>
            <p style="margin:0.25rem 0;">Account name: <strong><?= ACCOUNT_NAME ?></strong></p>
            <p style="margin:0.75rem 0 0; font-size:0.95rem; color:#33475b;">Minimum deposit: <?= number_format(MIN_DEPOSIT, 2) ?> ETB · Maximum deposit: <?= number_format(MAX_DEPOSIT, 2) ?> ETB.</p>
        </div>
        <div style="background:#fff7e6; border:1px solid #ffddb3; border-radius:10px; padding:1rem; margin-bottom:1rem; color:#7a5a00;">
            <p style="margin:0; font-weight:600;">Notice</p>
            <p style="margin:0.5rem 0 0;">Upload the screenshot or receipt after you transfer money to account <strong><?= BANK_ACCOUNT ?></strong>. Your deposit will remain <strong>pending</strong> until the admin verifies it.</p>
            <p style="margin:0.5rem 0 0;">You can track confirmation status in <a href="?action=history" style="color:#0056b3; font-weight:600;">your transaction history</a>.</p>
        </div>

        <?php if ($flash): ?>
            <div style="padding:12px; border-radius:6px; margin-bottom:1.5rem; text-align:center;
                background:<?= $flash['type'] === 'success' ? '#d4edda' : '#f8d7da' ?>;
                color:<?= $flash['type'] === 'success' ? '#155724' : '#721c24' ?>;">
                <?= $flash['message'] ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= generateCSRFToken() ?>">

            <div style="margin-bottom:1.2rem;">
                <label style="display:block; margin-bottom:0.4rem; font-weight:500;">Amount (ETB)</label>
                <input type="number" step="0.01" min="1" name="amount" required placeholder="1000.00"
                    style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;">
            </div>

            <div style="margin-bottom:1.2rem;">
                <label style="display:block; margin-bottom:0.4rem; font-weight:500;">Description</label>
                <input type="text" name="description" placeholder="Deposit description"
                    style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;">
            </div>

            <div style="margin-bottom:1.2rem;">
                <label style="display:block; margin-bottom:0.4rem; font-weight:500;">Receipt / Screenshot</label>
                <input type="file" name="receipt" accept="image/*" required
                    style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px; background:#fafafa;">
            </div>

            <button type="submit" style="width:100%; padding:12px; background:#0056b3; color:#fff;
                border:none; border-radius:6px; font-weight:600; cursor:pointer;">Deposit</button>
        </form>

        <p style="text-align:center; margin-top:1.5rem; color:#666;">
            <a href="?action=withdrawal" style="color:#0056b3; font-weight:600;">Go to withdrawal</a>
        </p>
    </div>
</div>
