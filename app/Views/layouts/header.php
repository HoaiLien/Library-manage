<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= public_dir('assets/css/style.css') ?>">
    <title><?= htmlspecialchars($title ?? 'Library Management System') ?></title>
</head>
<body>
    <?php if (isset($_SESSION['user_id'])): ?>
    <nav>
        <span>Hello, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
        <a href="<?= route('logout') ?>">Logout</a>
    </nav>
<?php endif; ?>

