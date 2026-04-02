<?php

declare(strict_types=1);

namespace App\Core;

class App
{
    public function run(): void
    {
        date_default_timezone_set(config('app.timezone'));

        $router = new Router();
        require dirname(__DIR__) . '/routes.php';

        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $route = $_GET['route'] ?? null;

        if (is_string($route) && $route !== '') {
            $uri = parse_url($route, PHP_URL_PATH) ?: '/';
        } else {
            $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
            $baseUrl = rtrim(config('app.base_url'), '/');

            if ($baseUrl !== '' && str_starts_with($uri, $baseUrl)) {
                $uri = substr($uri, strlen($baseUrl)) ?: '/';
            }

            if ($uri === '/index.php') {
                $uri = '/';
            } elseif (str_starts_with($uri, '/index.php/')) {
                $uri = substr($uri, strlen('/index.php')) ?: '/';
            }
        }

        $router->dispatch($method, $uri);
    }
}
