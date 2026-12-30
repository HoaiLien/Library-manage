<?php
$title = 'Book Catalog';
$active = 'index';

// ========== 1. HEADER ==========
require dirname(__DIR__) . '/layouts/header.php';

$books = $books ?? [];
$categories = array_filter(array_unique(array_column($books, 'category')));
?>

<!-- ========== 2. CSS ========== -->
<link rel="stylesheet" href="<?= public_dir('assets/css/header.css') ?>?v=7">
<link rel="stylesheet" href="<?= public_dir('assets/css/home.css') ?>?v=7">

<main class="container">
git checkout feature/book-management
    <!-- Search and category filter -->
    <section class="panel">
        <h1>Browse Book Catalog</h1>
        <p>Search by book title, author, or book code.</p>
        <input type="search" id="search" aria-label="Search books"
               placeholder="Enter book title, author, or code...">

        <div class="chips">
            <button type="button" class="chip on" data-category="">All (<?= count($books) ?>)</button>
            <?php foreach ($categories as $category): ?>
                <button type="button" class="chip" data-category="<?= htmlspecialchars($category) ?>">
                    <?= htmlspecialchars($category) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Book list -->
    <ul id="list" class="shelf">
        <?php foreach ($books as $book): ?>
            <?php
            $quantity = (int) ($book['quantity'] ?? 0);
            $available = $quantity > 0;
            $search = ($book['title'] ?? '') . ' ' . ($book['author'] ?? '') . ' ' . ($book['book_code'] ?? '');
            ?>
            <li data-category="<?= htmlspecialchars($book['category'] ?? '') ?>"
                data-search="<?= htmlspecialchars($search) ?>">

                <!-- Cover image -->
                <?php if (!empty($book['image'])): ?>
                    <img class="cover"
                         src="<?= public_dir('assets/image/' . rawurlencode($book['image'])) ?>"
                         alt="<?= htmlspecialchars($book['title'] ?? '') ?>">
                <?php else: ?>
                    <div class="cover">📘</div>
                <?php endif; ?>

                <!-- Book code and availability -->
                <div class="book-meta">
                    <small><?= htmlspecialchars($book['book_code'] ?? '') ?></small>
                    <span class="chip <?= $available ? 'good' : 'warn' ?>">
                        <?= $available ? $quantity . ' available' : 'Checked Out' ?>
                    </span>
                </div>

                <h2><?= htmlspecialchars($book['title'] ?? '') ?></h2>
                <p><?= htmlspecialchars(($book['author'] ?? '') . ' • ' . ($book['category'] ?? '')) ?></p>

                <!-- View details button -->
                <button type="button" class="detail-btn"
                        onclick="this.nextElementSibling.showModal()">
                    View Details
                </button>

                <!-- Details dialog -->
                <dialog class="book-dialog">
                    <h2><?= htmlspecialchars($book['title'] ?? '') ?></h2>
                    <p><b>Book code:</b> <?= htmlspecialchars($book['book_code'] ?? '-') ?></p>
                    <p><b>Author:</b> <?= htmlspecialchars($book['author'] ?? '-') ?></p>
                    <p><b>Category:</b> <?= htmlspecialchars($book['category'] ?? '-') ?></p>
                    <p><b>Publisher:</b> <?= htmlspecialchars($book['publisher'] ?? '-') ?></p>
                    <p><b>Publication year:</b> <?= htmlspecialchars((string) ($book['publication_year'] ?? '-')) ?></p>
                    <p><b>Shelf location:</b> <?= htmlspecialchars($book['shelf_location'] ?? '-') ?></p>
                    <p><b>Quantity:</b> <?= $quantity ?></p>

                    <form method="dialog">
                        <button class="close-btn">Close</button>
                    </form>
                </dialog>

                <!-- Shelf and borrow button -->
                <div class="book-foot">
                    <small>Shelf <?= htmlspecialchars($book['shelf_location'] ?? '') ?></small>
                    <button type="button" <?= $available ? '' : 'disabled' ?>>
                        <?= $available ? 'Request to Borrow' : 'Out of Stock' ?>
                    </button>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>

    <p id="empty" <?= $books ? 'hidden' : '' ?>>No books found.</p>
</main>

<!-- ========== SEARCH AND FILTER ========== -->
<script>
    const searchInput = document.querySelector('#search');
    const chips = document.querySelectorAll('button[data-category]');
    let category = '';

    function filterBooks() {
        const keyword = searchInput.value.trim().toLowerCase();
        let shown = 0;

        document.querySelectorAll('#list > li').forEach(li => {
            const match = li.dataset.search.toLowerCase().includes(keyword)
                && (category === '' || li.dataset.category === category);
            li.hidden = !match;
            if (match) shown++;
        });

        document.querySelector('#empty').hidden = shown > 0;
    }

    searchInput.addEventListener('input', filterBooks);

    chips.forEach(chip => {
        chip.addEventListener('click', () => {
            category = chip.dataset.category;
            chips.forEach(c => c.classList.toggle('on', c === chip));
            filterBooks();
        });
    });
</script>

<?php
// ========== 3. FOOTER ==========
require dirname(__DIR__) . '/layouts/footer.php';
?>