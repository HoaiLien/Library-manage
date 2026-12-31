<?php

function dd($value): void
{
    var_dump($value);
    exit;
}

function config(string $key)
{
    $config = require dirname(__DIR__, 2) . '/config/database.php';

    if (!array_key_exists($key, $config)) {
        throw new InvalidArgumentException("[$key] was not found in config/database.php.");
    }

    return $config[$key];
}

function view(string $name, array $data = []): void
{
    extract($data);
    $path = dirname(__DIR__) . "/Views/$name.php";

    if (!file_exists($path)) {
        http_response_code(404);
        echo "View [$name] not found";
        return;
    }

    require $path;
}

function route(string $routeName, array $data = []): string
{
    return rtrim(config('app_url'), '/') . (new Core\Router())->GetRouteByName($routeName, $data);
}

function redirect(string $routeName, array $data = []): void
{
    header('Location: ' . route($routeName, $data));
    exit;
}

function public_dir(string $file): string
{
    return rtrim(config('public_url'), '/') . '/' . ltrim($file, '/');
}

function abort(int $code = 404): void
{
    http_response_code($code);
    $errorView = dirname(__DIR__) . "/Views/errors/$code.php";

    if (file_exists($errorView)) {
        view("errors/$code");
    } else {
        echo "Error $code";
    }

    exit;   // dưng luôn chương trình
}
// Tạo mã bí mật cho form (chống giả mạo yêu cầu - CSRF)
function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function verify_csrf(): void
{
    $token = $_POST['csrf'] ?? '';

    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(403);
        exit('Invalid request. Please go back and reload the page.');
    }
}

// Gọi ở đầu trang cần đăng nhập. $role = 'Admin' nếu chỉ dành cho Staff
function require_login(?string $role = null): void
{
    // Không cho trình duyệt lưu trang, để nút Back không xem lại được
    header('Cache-Control: no-store, no-cache, must-revalidate');

    if (!isset($_SESSION['user'])) {
        redirect('login');
    }

    if ($role !== null && $_SESSION['user']['role'] !== $role) {
        http_response_code(403);
        exit('You do not have permission to open this page');
    }
}

