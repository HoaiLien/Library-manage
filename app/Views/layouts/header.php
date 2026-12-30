<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$active = $active ?? '';
$userName = $_SESSION['user']['name'] ?? 'Guest';
$cardId = $_SESSION['user']['card_id'] ?? '';
// Thay '#' bằng đường dẫn thật của project
$nav = [
    'index'    => ['Book Catalog', '#'],
    'loans'    => ['My Loans & Requests', '#'],
    'history'  => ['Borrowing History', '#'],
    'password' => ['Change Password', '#'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Wisdom Library') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&family=JetBrains+Mono&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="<?= public_dir('assets/css/header.css') ?>">
</head>
<body>
<header class="site-header">
    <div class="brand">
        <span class="logo">📖</span>
        <div><b>Wisdom Library</b><small>Reader Portal</small></div>
    </div>
    <nav>
        <?php foreach ($nav as $key => [$label, $url]): ?>
            <a href="<?= $url ?>" class="<?= $active === $key ? 'on' : '' ?>"><?= htmlspecialchars($label) ?></a>
        <?php endforeach; ?>
    </nav>
    <div class="account">
        <span class="user"><b><?= htmlspecialchars($userName) ?></b> <?= htmlspecialchars($cardId) ?></span>
        <a class="logout" href="#">Log out</a>
    </div>
</header>