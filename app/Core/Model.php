<?php

namespace Core;

use PDO;
use PDOException;

class Model
{
    public function connect(): ?PDO
    {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8mb4',
            config('host'),
            config('db_name')
        );

        try {
            $connection = new PDO($dsn, config('user'), config('pass'), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            return $connection;
        } catch (PDOException $exception) {
            dd($exception->getMessage());
        }
    }

    public function selectRow(string $sql, array $values = [], bool $fetch = false)
    {
        $statement = $this->connect()->prepare($sql);
        $statement->execute($values);
        return $fetch ? $statement->fetch() : $statement->fetchAll();
    }

    public function insertRow(string $sql, array $values = [], bool $lastId = false)
    {
        $connection = $this->connect();
        $statement = $connection->prepare($sql);
        $success = $statement->execute($values);
        return $success ? ($lastId ? $connection->lastInsertId() : true) : false;
    }

    public function updateRow(string $sql, array $values = []): bool
    {
        $statement = $this->connect()->prepare($sql);
        return $statement->execute($values);
    }

    public function deleteRow(string $sql, array $values = []): bool
    {
        $statement = $this->connect()->prepare($sql);
        return $statement->execute($values);
    }
}
