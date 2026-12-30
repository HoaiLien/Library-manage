<?php
$title = 'Book Detail';
$active = 'index';
require dirname(__DIR__) . '/layouts/header.php';

$e = fn($value) => htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8');
$available = (int) ($available ?? 0);

$info = [
    'Book code'        => $book['book_code'] ?? null,
    'Category'         => $book['category'] ?? null,
    'Publisher'        => $book['publisher'] ?? null,
    'Publication year' => $book['publication_year'] ?? null,
    'Shelf'            => $book['shelf_location'] ?? null,
];

$stats = [
    'Total copies' => (int) ($book['quantity'] ?? 0),
    'Borrowed'     => (int) ($borrowed ?? 0),
    'Reserved'     => (int) ($reserved ?? 0),
    'Available'    => $available,
];
?>
<link rel="stylesheet" href="<?= public_dir('assets/css/book-detail.css') ?>">

<main class="container">
    <a class="back" href="<?= $e(route('index')) ?>">← Back to book list</a>

    <article class="detail">
        <?php if (!empty($book['image'])): ?>
            <img class="detail-cover"
                 src="<?= $e(public_dir('assets/image/' . rawurlencode($book['image']))) ?>"
                 alt="<?= $e($book['title'] ?? '') ?>">
        <?php else: ?>
            <div class="detail-cover" aria-hidden="true">📘</div>
        <?php endif; ?>

        <div>
            <span class="status <?= $available > 0 ? '' : 'out' ?>"><?= $e($status ?? null) ?></span>
            <h1><?= $e($book['title'] ?? null) ?></h1>
            <p class="author"><?= $e($book['author'] ?? null) ?></p>

            <dl class="info">
                <?php foreach ($info as $label => $value): ?>
                    <dt><?= $label ?></dt>
                    <dd><?= $e($value) ?></dd>
                <?php endforeach; ?>
            </dl>

            <div class="stats">
                <?php foreach ($stats as $label => $number): ?>
                    <div>
                        <strong><?= $number ?></strong>
                        <span><?= $label ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </article>
</main>
<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>