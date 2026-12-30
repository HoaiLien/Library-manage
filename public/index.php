<?php

date_default_timezone_set('Asia/Ho_Chi_Minh');
session_start();

$_SESSION['user'] = ['id' => 1, 'name' => 'Test', 'role' => 'Admin'];

$appRoot = dirname(__DIR__) . '/app';

require_once $appRoot . '/Core/functions.php';

spl_autoload_register(function (string $name) use ($appRoot): void {
    $path = $appRoot . DIRECTORY_SEPARATOR . str_replace('\\', DIRECTORY_SEPARATOR, $name) . '.php';
    if (file_exists($path)) {
        require_once $path;
    }
});

if (php_sapi_name() !== 'cli') {
    $router = new Core\Router();
    $router->GetRoute();
}
