<?php
$title = 'My Loans & Requests';
$active = 'loans';
require dirname(__DIR__) . '/layouts/header.php';
?>
<main class="container">
    <h1>Current Loans & Due Dates</h1>

    <ul class="shelf">
        <?php foreach ($loans ?? [] as $loan): ?>
            <li>
                <h2><?= htmlspecialchars($loan['title']) ?></h2>
                <p><?= htmlspecialchars($loan['author']) ?></p>
                <span class="chip warn">Due: <?= htmlspecialchars($loan['due_date']) ?></span>
            </li>
        <?php endforeach; ?>
    </ul>

    <?php if (empty($loans)): ?>
        <p class="panel">You have no current loans.</p>
    <?php endif; ?>

    <section class="panel scroll">
        <h2>My Borrow Requests</h2>
        <table>
            <tr>
                <th>Request ID</th>
                <th>Book Title</th>
                <th>Submitted</th>
                <th>Status</th>
            </tr>
            <?php foreach ($requests ?? [] as $request): ?>
                <tr>
                    <td><?= (int) $request['id'] ?></td>
                    <td><?= htmlspecialchars($request['title']) ?></td>
                    <td><?= htmlspecialchars($request['requested_at']) ?></td>
                    <td><?= htmlspecialchars($request['status']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </section>
</main>
<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>