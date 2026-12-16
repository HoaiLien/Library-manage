<?php

namespace Models;

use Core\Model;

class Book extends Model
{
    public function getAll(): array
    {
        return $this->selectRow('SELECT * FROM books ORDER BY title');
    }

    public function findById(int $id)
    {
        return $this->selectRow('SELECT * FROM books WHERE id = ? LIMIT 1', [$id], true);
    }
}
