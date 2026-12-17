<?php
$lang = 'en';
$t = [
    'en' => ['Home'=>'Home','Wealth'=>'Pre-Orders','Deposit'=>'Deposit','Withdraw'=>'Withdraw','History'=>'History','Login'=>'Login','Register'=>'Register','Logout'=>'Logout']
];
$nav = $t[$lang];
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Typica Coffee</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="app-nav">
        <div class="logo">☕ Typica Coffee</div>
        <div class="nav-links">
            <a href="?action=home"><?= $nav['Home'] ?></a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="?action=wealth"><?= $nav['Wealth'] ?></a>
                <a href="?action=deposit"><?= $nav['Deposit'] ?></a>
                <a href="?action=withdrawal"><?= $nav['Withdraw'] ?></a>
                <a href="?action=history"><?= $nav['History'] ?></a>
                <a href="?action=logout"><?= $nav['Logout'] ?></a>
            <?php else: ?>
                <a href="?action=login"><?= $nav['Login'] ?></a>
                <a href="?action=register"><?= $nav['Register'] ?></a>
            <?php endif; ?>
        </div>
    </nav>
    <?php $flash = getFlash(); if($flash): ?>
        <div class="flash <?= $flash['type'] ?>"><?= $flash['message'] ?></div>
    <?php endif; ?>
    <main class="container">