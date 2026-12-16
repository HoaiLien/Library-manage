<?php

namespace Models;

use Core\Model;

class User extends Model
{
    public function getAll(): array
    {
        return $this->selectRow('SELECT * FROM users WHERE is_active = 1');
    }

    public function findByLogin(string $login)
    {
        return $this->selectRow(
            'SELECT * FROM users WHERE (email = ? OR username = ?) AND is_active = 1 LIMIT 1',
            [$login, $login],
            true
        );
    }
}
