<?php

namespace Core;

class Model
{
    // Kết nối database, chỉ kết nối một lần
    public function connect(): \mysqli
    {
        static $conn = null;

        if ($conn === null) {
            $host = "localhost";
            $user = "root";
            $password = "";
            $database = "library_management";

            mysqli_report(MYSQLI_REPORT_OFF);
            $conn = mysqli_connect($host, $user, $password, $database);

            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            }

            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_set_charset($conn, 'utf8mb4');
        }

        return $conn;
    }

    // Chạy câu SQL, giá trị truyền riêng để an toàn
    private function run(string $sql, array $values): \mysqli_stmt
    {
        $statement = mysqli_prepare($this->connect(), $sql);

        if ($values) {
            $types = str_repeat('s', count($values));
            mysqli_stmt_bind_param($statement, $types, ...array_values($values));
        }

        mysqli_stmt_execute($statement);

        return $statement;
    }

    // Lấy dữ liệu
    public function selectRow(string $sql, array $values = [], bool $fetch = false)
    {
        $result = mysqli_stmt_get_result($this->run($sql, $values));

        return $fetch
            ? mysqli_fetch_assoc($result)
            : mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Thêm dữ liệu
    public function insertRow(string $sql, array $values = [], bool $lastId = false)
    {
        $this->run($sql, $values);

        return $lastId ? mysqli_insert_id($this->connect()) : true;
    }

    // Sửa dữ liệu
    public function updateRow(string $sql, array $values = []): bool
    {
        $this->run($sql, $values);

        return true;
    }

    // Xóa dữ liệu
    public function deleteRow(string $sql, array $values = []): bool
    {
        $this->run($sql, $values);

        return true;
    }
}