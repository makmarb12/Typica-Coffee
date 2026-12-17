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

// Handle login submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['csrf']) && verifyCSRFToken($_POST['csrf'])) {
        $res = loginUser($conn, sanitize($_POST['user']), $_POST['pass']);
        
        if (isset($res['success']) && $res['success']) {
            redirect('?action=wealth');
            exit;
        } else {
            setFlash('error', $res);
        }
    } else {
        setFlash('error', 'Security error');
    }
    redirect('?action=login');
    exit;
}

$flash = getFlash();
?>

<div style="max-width:400px; margin:3rem auto; padding:0 1rem;">
    <div style="background:#fff; padding:2.5rem; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
        <h2 style="text-align:center; color:#0056b3; margin-bottom:1.5rem;">Login</h2>
        
        <?php if($flash): ?>
            <div style="padding:12px; border-radius:6px; margin-bottom:1.5rem; text-align:center;
                background:<?= $flash['type']=='success'?'#d4edda':'#f8d7da' ?>;
                color:<?= $flash['type']=='success'?'#155724':'#721c24' ?>;">
                <?= $flash['message'] ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="hidden" name="csrf" value="<?= generateCSRFToken() ?>">
            
            <div style="margin-bottom:1.2rem;">
                <label style="display:block; margin-bottom:0.4rem; font-weight:500;">Username or Email</label>
                <input type="text" name="user" required placeholder="Enter your name" 
                    style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;">
            </div>

            <div style="margin-bottom:1.2rem;">
                <label style="display:block; margin-bottom:0.4rem; font-weight:500;">Password</label>
                <input type="password" name="pass" required placeholder="Your password" 
                    style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;">
            </div>

            <button type="submit" style="width:100%; padding:12px; background:#0056b3; color:#fff;
                border:none; border-radius:6px; font-weight:600; cursor:pointer;">
                Login
            </button>
        </form>

        <p style="text-align:center; margin-top:1.5rem; color:#666;">
            Don't have an account? 
            <a href="?action=register" style="color:#0056b3; font-weight:600;">Register now</a>
        </p>
    </div>
</div>