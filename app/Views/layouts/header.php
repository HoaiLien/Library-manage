<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= public_dir('assets/css/style.css') ?>">
    <title><?= htmlspecialchars($title ?? 'Library Management System') ?></title>
</head>
<body>
    <?php $user = $_SESSION['user'] ?? null; ?>
    <?php if ($user): ?>
        <nav class="main-nav">
            <a href="<?= route('index') ?>">Sách</a>
            <?php if ($user['role'] === 'Admin'): ?>
                <a href="<?= route('users') ?>">Thành viên</a>
                <a href="<?= route('borrow') ?>">Phiếu mượn</a>
                <a href="<?= route('books') ?>">Quản lý sách</a>
            <?php endif; ?>
            <span style="color:#fff; padding:6px 12px">Xin chào, <?= htmlspecialchars($user['name']) ?></span>
            <a href="<?= route('logout') ?>">Đăng xuất</a>
        </nav>
    <?php endif; ?>