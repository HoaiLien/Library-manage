<?php $title = 'Register'; ?>
<?php require dirname(__DIR__) . '/layouts/header.php'; ?>
<main class="container">
    <div class="auth-page">
        <aside class="auth-side">
            <div><strong>Wisdom Library</strong><br><small>Online Reader Portal</small></div>
            <div>
                <h2>Search, borrow, and manage your library catalog in one place.</h2>
                <p>A Reader account lets you search the book catalog, submit borrow requests online, and track your due dates anytime.</p>
                <p class="note">Registration is for new Readers only. Librarian &amp; Admin accounts are pre-provisioned by the system.</p>
            </div>
            <small>Wisdom Library • Free membership card for students &amp; readers</small>
        </aside>
        <section class="auth-main">
            <div class="auth-card">
                <span class="badge">Reader Account</span>
                <h1>Register Library Card</h1>
                <p>Fill in your personal details to create a new Reader account.</p>

                <?php if (isset($errors['form'])): ?>
                    <p class="error"><?= htmlspecialchars($errors['form']) ?></p>
                <?php endif; ?>

                <form method="post" action="<?= route('register') ?>" novalidate>
                    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                    <?php
                    // tên ô => [nhãn, kiểu ô, chữ gợi ý]
                    $fields = [
                        'name' => ['Full Name', 'text', 'e.g. Nguyen Van A'],
                        'email' => ['Email', 'email', 'A.tm@sv.edu.vn'],
                        'phone' => ['Phone (optional)', 'tel', 'e.g. 0901234567'],
                        'password' => ['Password', 'password', 'Minimum 8 characters'],
                        'confirm_password' => ['Confirm Password', 'password', 'Re-enter password'],
                    ];
                    ?>
                    <?php foreach ($fields as $field => [$label, $type, $hint]): ?>
                        <label for="<?= $field ?>"><?= $label ?></label>
                        <div class="password-box">
                            <input id="<?= $field ?>" name="<?= $field ?>" type="<?= $type ?>"
                                   placeholder="<?= $hint ?>" value="<?= htmlspecialchars($old[$field] ?? '') ?>">
                            <?php if ($type === 'password'): ?>
                                <button type="button" class="toggle" data-target="<?= $field ?>">Show</button>
                            <?php endif; ?>
                        </div>
                        <?php if (isset($errors[$field])): ?>
                            <small class="error"><?= htmlspecialchars($errors[$field]) ?></small>
                        <?php endif; ?>
                    <?php endforeach; ?>

                    <button type="submit" class="primary">Create Reader Account</button>
                </form>
                <p class="switch">Already have an account? <a href="<?= route('login') ?>">Sign in now</a></p>
            </div>
        </section>
    </div>
</main>
<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
