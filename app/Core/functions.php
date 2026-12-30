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
