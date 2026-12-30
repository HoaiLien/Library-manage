<?php

namespace Models;

use Core\Model;
use PDOException;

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
   public function emailExists(string $email): bool
    {
        return (bool) $this->selectRow('SELECT id FROM users WHERE email = ? LIMIT 1', [$email], true);
    }

    // Tạo tài khoản (bảng users) và hồ sơ thành viên (bảng readers)
    public function createMember(string $name, string $email, string $phone, string $hash): bool
    {
        // Dùng chung 1 kết nối để transaction hoạt động
        $db = $this->connect();

        try {
            $db->beginTransaction();

            // Vai trò luôn là 'User' (Member), không lấy từ form
            $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'User')")
               ->execute([$name, $email, $hash]);

            $userId = (int) $db->lastInsertId();
            $code = 'DG' . str_pad((string) $userId, 5, '0', STR_PAD_LEFT); // ví dụ: DG00002

            $db->prepare('INSERT INTO readers (user_id, reader_code, full_name, email, phone) VALUES (?, ?, ?, ?, ?)')
               ->execute([$userId, $code, $name, $email, $phone ?: null]);

            $db->commit(); // lưu cả hai
            return true;
        } catch (PDOException $exception) {
            $db->rollBack(); // lỗi thì hủy cả hai
            error_log($exception->getMessage());
            return false;
        }
    }
}
