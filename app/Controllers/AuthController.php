<?php

namespace Controllers;

use Core\BaseController;

class AuthController extends BaseController
{
    protected string $model = 'User';

    public function login(): void
    {
        $this->redirectIfLoggedIn();
        view('auth/login');
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
        redirect('login');
    }

  // FR-01: Đăng ký
    public function register(): void
    {
        $this->redirectIfLoggedIn();

        $errors = [];
        $old = ['name' => '', 'email' => '', 'phone' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();

            $old['name'] = trim($this->input('name'));
            $old['email'] = trim($this->input('email'));
            $old['phone'] = trim($this->input('phone'));
            $password = $this->input('password');
            $confirm = $this->input('confirm_password');

            if ($old['name'] === '') {
                $errors['name'] = 'Please enter your full name.';
            }

            if ($old['email'] === '') {
                $errors['email'] = 'Please enter your email.';
            } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'The email format is not correct.';
            } elseif ($this->database->emailExists($old['email'])) {
                $errors['email'] = 'This email is already registered.';
            }

            // Số điện thoại không bắt buộc, nhưng cột phone chỉ chứa 20 ký tự
            if (strlen($old['phone']) > 20) {
                $errors['phone'] = 'The phone number is too long.';
            }

            if ($password === '') {
                $errors['password'] = 'Please enter a password.';
            } elseif (strlen($password) < 8) {
                $errors['password'] = 'The password must have at least 8 characters.';
            }

            if ($confirm !== $password) {
                $errors['confirm_password'] = 'The passwords do not match.';
            }

            if (!$errors) {
                $hash = password_hash($password, PASSWORD_DEFAULT);

                if ($this->database->createMember($old['name'], $old['email'], $old['phone'], $hash)) {
                    $_SESSION['success'] = 'Registration successful. Please log in.';
                    redirect('login');
                }

                $errors['form'] = 'Registration failed. Please try again.';
            }
        }

        view('auth/register', compact('errors', 'old'));
    }

    // FR-02: Xử lý form đăng nhập
    public function authenticate(): void
    {
        $this->redirectIfLoggedIn();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('login');
        }

        verify_csrf();

        $login = trim($this->input('login'));
        $user = $this->database->findByLogin($login);

        if ($user && password_verify($this->input('password'), $user['password'])) {
            session_regenerate_id(true); // đổi mã phiên để an toàn hơn

            $_SESSION['user'] = [
                'id' => (int) $user['id'],
                'name' => $user['name'],
                'role' => $user['role'],
            ];

            $this->redirectIfLoggedIn();
        }

        // Lưu tạm lỗi rồi quay lại trang Login
        $_SESSION['error'] = 'Incorrect email/username or password.';
        $_SESSION['old_login'] = $login;
        redirect('login');
    }

    // Đã đăng nhập thì chuyển về trang đúng với vai trò
    private function redirectIfLoggedIn(): void
    {
        if (isset($_SESSION['user'])) {
            redirect($_SESSION['user']['role'] === 'Admin' ? 'users' : 'index');
        }
    }

    // Lấy dữ liệu từ form; nếu không phải chuỗi thì coi như rỗng
    private function input(string $key): string
    {
        $value = $_POST[$key] ?? '';
        return is_string($value) ? $value : '';
    }
}
