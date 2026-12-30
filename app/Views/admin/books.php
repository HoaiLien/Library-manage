<?php
/**
 * @var array $books
 * @var string $keyword
 * @var int $page
 * @var int $totalPages
 */
$title = 'Book Management';
?>
<?php require dirname(__DIR__) . '/layouts/header.php'; ?>
<main class="container">
    <h1>Book Management</h1>

    <div class="toolbar">
        <form class="search-form" action="<?= route('books') ?>" method="get">
            <input type="text" name="q" placeholder="Tên hoặc mã sách"
                   value="<?= htmlspecialchars($keyword) ?>">
            <button type="submit" class="btn-primary">Tìm</button>
        </form>
        <button type="button" class="btn-primary" disabled>Thêm sách</button>
    </div>

    <div class="table-wrap">
        <table class="book-table">
            <thead>
                <tr>
                    <th>Mã sách</th><th>Tên sách</th><th>Tác giả</th><th>Thể loại</th>
                    <th>Trạng thái</th><th>Số bản còn</th><th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($books)): ?>
                <tr><td colspan="7">Không tìm thấy sách.</td></tr>
            <?php endif; ?>

            <?php foreach ($books as $book): ?>
                <tr>
                    <td><?= htmlspecialchars($book['book_code']) ?></td>
                    <td><?= htmlspecialchars($book['title']) ?></td>
                    <td><?= htmlspecialchars($book['author']) ?></td>
                    <td><?= htmlspecialchars($book['category'] ?? '') ?></td>
                    <td><?= htmlspecialchars($book['status']) ?></td>
                    <td><?= (int) $book['quantity'] ?></td>
                    <td class="actions"> 
                        <button type="button" disabled>Sửa</button>
                        <button type="button" class="btn-danger" disabled>Xóa</button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php if ($i === $page): ?>
                <strong><?= $i ?></strong>
            <?php else: ?>
                <a href="<?= route('books') . '?' . htmlspecialchars(http_build_query(['q' => $keyword, 'page' => $i])) ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>
    </div>
</main>
<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>