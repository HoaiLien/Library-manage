<?php

namespace Models;

use Core\Model;

class Book extends Model
{
    public function getAll(): array
    {
        return $this->selectRow('SELECT * FROM books WHERE deleted_at IS NULL ORDER BY title');
    }

    public function findById(int $id)
    {
        return $this->selectRow('SELECT * FROM books WHERE id = ? LIMIT 1', [$id], true);
    }

    // Đếm số sách khớp từ khóa (Để tính số trang)
    public function countForAdmin (string $keyword): int {
        $like = '%' . addcslashes ($keyword, '%_\\') . '%';

        $row = $this->selectRow(
            'SELECT COUNT(*) AS total FROM books
            WHERE deleted_at IS NULL AND (title Like ? OR book_code LIKE ?)',
            [$like, $like],
            true
        );

        return (int) $row['total'];
    }

    //Lấy sách của 1 trang
    public function getPageForAdmin (String $keyword, int $limit, int $offset): array {
        $like = '%' . addcslashes ($keyword, '%_\\') . '%';

        // $limit và offset chắc chắn là số nguyên nên gép vào sql đc 
        return $this->selectRow(
            "SELECT * FROM books
             WHERE deleted_at IS NULL AND (title LIKE ? OR book_code LIKE ?)
             ORDER BY title, id
             LIMIT $limit OFFSET $offset",
            [$like, $like]
        );
    }
}