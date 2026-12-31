<?php $title = 'Login'; ?>
<?php require dirname(__DIR__) . '/layouts/header.php'; ?>
<main class="container">
    <!-- THÊM MỚI -->
    <?php
    $success = $_SESSION['success'] ?? '';
    $error = $_SESSION['error'] ?? '';
    $login = $_SESSION['old_login'] ?? '';
    unset($_SESSION['success'], $_SESSION['error'], $_SESSION['old_login']);
    ?>
    <div class="auth-page">
        <aside class="auth-side">
            <div><strong>Wisdom Library</strong><br><small>Library Management System</small></div>
            <div>
                <h2>Search, borrow, and manage your library catalog in one place.</h2>
                <p>Sign in with your Reader account to browse books and track due dates, or with your Librarian account to process loans and manage inventory.</p>
            </div>
            <small>Role-Based Access for Librarians &amp; Readers</small>
        </aside>
        <section class="auth-main">
            <div class="auth-card">
                <span class="badge">For Admin &amp; Readers</span>
    <!-- HẾT PHẦN THÊM -->
    <h1>Login</h1>
    <!-- THÊM MỚI -->
                <p>You will be redirected based on your account role.</p>

                <?php if ($success): ?>
                    <p class="success"><?= htmlspecialchars($success) ?></p>
                <?php endif; ?>
                <?php if ($error): ?>
                    <p class="error"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>

                <form method="post" action="<?= route('authenticate') ?>">
                    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">

                    <label for="login">Email or username</label>
                    <input id="login" name="login" value="<?= htmlspecialchars($login) ?>" required>

                    <label for="password">Password</label>
                    <div class="password-box">
                        <input id="password" name="password" type="password" required>
                        <button type="button" class="toggle" data-target="password">Show</button>
                    </div>

                    <button type="submit" class="primary">Sign In</button>
                </form>
                <p class="switch">New reader without a library card? <a href="<?= route('register') ?>">Register now</a></p>
            </div>
        </section>
    </div>
    <!-- HẾT PHẦN THÊM -->
</main>
<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
