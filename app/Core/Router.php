<?php

namespace Core;

class Router
{
    private string $path;
    private array $parameters = [];
    private ?string $controller = null;
    private ?string $method = null;

    public function __construct()
    {
        $requestUri = str_replace(config('subdirectory'), '', $_SERVER['REQUEST_URI'] ?? '/');
        $requestUri = str_replace('//', '/', $requestUri);
        $this->path = parse_url($requestUri, PHP_URL_PATH) ?: '/';
    }

    public function GetRoute(): void
    {
        $routes = require dirname(__DIR__, 2) . '/routes/web.php';

        foreach ($routes as $route) {
            if ($this->validateRoute($route['url'])) {
                $this->controller = $route['controller'];
                $this->method = $route['method'];
                break;
            }
        }

        if ($this->controller && $this->method) {
            $instance = new $this->controller();
            $method = $this->method;
            $instance->$method(...array_values($this->parameters)); // đã sửa
            return;
        }

        abort();
    }

    public function GetRouteByName(string $routeName, array $data = []): string
    {
        $routes = require dirname(__DIR__, 2) . '/routes/web.php';
        $index = array_search($routeName, array_column($routes, 'name'), true);

        if ($index === false) {
            return $routeName;
        }

        $segments = array_values(array_filter(explode('/', $routes[$index]['url'])));

        foreach ($segments as $key => $segment) {
            if (preg_match('/\{(.*?)\}/', $segment)) {
                $variable = trim($segment, '{}');
                if (!array_key_exists($variable, $data)) {
                    throw new \InvalidArgumentException("Value for {{$variable}} in {{$routeName}} route is not defined.");
                }
                $segments[$key] = rawurlencode((string) $data[$variable]);
            }
        }

        return '/' . implode('/', $segments);
    }

    private function validateRoute(string $routeUrl): bool
    {
        $this->parameters = []; // đã thêm

        $routeParts = array_values(array_filter(explode('/', $routeUrl)));
        $urlParts = array_values(array_filter(explode('/', $this->path)));

        if (count($routeParts) !== count($urlParts)) {
            return false;
        }

        foreach ($routeParts as $key => $routePart) {
            if (preg_match('/\{(.*?)\}/', $routePart)) {
                $parameter = trim($routePart, '{}');
                $this->parameters[$parameter] = $urlParts[$key];
                continue;
            }

            if ($routePart !== $urlParts[$key]) {
                return false;
            }
        }

        return true;
    }
}