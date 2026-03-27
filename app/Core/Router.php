<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, array $action, array $middlewares = []): void
    {
        $this->map('GET', $path, $action, $middlewares);
    }

    public function post(string $path, array $action, array $middlewares = []): void
    {
        $this->map('POST', $path, $action, $middlewares);
    }

    private function map(string $method, string $path, array $action, array $middlewares): void
    {
        $this->routes[$method][$path] = compact('action', 'middlewares');
    }

    public function dispatch(string $method, string $uri): void
    {
        $route = $this->routes[$method][$uri] ?? null;

        if ($route === null) {
            http_response_code(404);
            echo 'Page introuvable';
            return;
        }

        foreach ($route['middlewares'] as $middleware) {
            if (is_array($middleware)) {
                [$class, $params] = $middleware;
                (new $class(...$params))->handle();
                continue;
            }

            (new $middleware())->handle();
        }

        [$controllerClass, $controllerMethod] = $route['action'];
        $controller = new $controllerClass();
        $controller->$controllerMethod();
    }
}
