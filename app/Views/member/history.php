<?php
$title = 'Borrowing History';
$active = 'history';
require dirname(__DIR__) . '/layouts/header.php';
?>
<main class="container">
    <h1>Borrowing History</h1>

    <section class="panel scroll">
        <table>
            <tr>
                <th>Book Title</th>
                <th>Borrowed Date</th>
                <th>Returned Date</th>
            </tr>
            <?php foreach ($history ?? [] as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['title']) ?></td>
                    <td><?= htmlspecialchars($item['borrow_date']) ?></td>
                    <td><?= htmlspecialchars($item['actual_return_date'] ?? 'Not returned') ?></td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($history)): ?>
                <tr>
                    <td colspan="3">You have no borrowing history.</td>
                </tr>
            <?php endif; ?>
        </table>
    </section>
</main>
<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>