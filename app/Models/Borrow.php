<?php

namespace Models;

use Core\Model;

class Borrow extends Model
{
    public function getAll(): array
    {
        return $this->selectRow(
            'SELECT * FROM borrow_records ORDER BY borrow_date DESC, id DESC'
        );
    }
}
