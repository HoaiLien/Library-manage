// Tìm kiếm và lọc sách theo thể loại ở trang chủ
const searchInput = document.querySelector('[data-filter]');

// Chỉ chạy ở trang có ô tìm kiếm (vì script.js được nạp ở mọi trang)
if (searchInput) {
    const books = document.querySelectorAll(searchInput.dataset.filter);
    const buttons = document.querySelectorAll('button[data-category]');
    const emptyText = document.querySelector('#empty');
    let category = ''; // Rỗng nghĩa là "All" (tất cả)

    function filterBooks() {
        const keyword = searchInput.value.trim().toLowerCase();
        let count = 0; // Số sách đang hiện

        books.forEach(function(book) {
            const matchKeyword = book.dataset.search.toLowerCase().includes(keyword);
            const matchCategory = category === '' || book.dataset.category === category;
            const show = matchKeyword && matchCategory;

            book.style.display = show ? '' : 'none';
            if (show) count++;
        });

        emptyText.hidden = count > 0;
    }

    // Gõ chữ thì lọc ngay
    searchInput.addEventListener('input', filterBooks);

    // Bấm nút thể loại thì đổi nút đang chọn rồi lọc
    buttons.forEach(function(button) {
        button.addEventListener('click', function() {
            buttons.forEach(function(b) { b.classList.remove('on'); });
            button.classList.add('on');
            category = button.dataset.category;
            filterBooks();
        });
    });
}