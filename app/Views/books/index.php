<?php $title = 'Books'; ?>
<?php require dirname(__DIR__) . '/layouts/header.php'; ?>
<main class="container">
    <h1>Library Books</h1>
    <div class="table-wrap">
    <table class="book-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Author</th>
                <th>Available</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($books as $book): ?>
            <tr>
                <td><?= htmlspecialchars((string) ($book['id'] ?? '')) ?></td>
                <td><?= htmlspecialchars((string) ($book['title'] ?? '')) ?></td>
                <td><?= htmlspecialchars((string) ($book['author'] ?? '')) ?></td>
                <td><?= htmlspecialchars((string) ($book['quantity'] ?? '')) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</main>
<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
