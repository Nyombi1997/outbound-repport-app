<?php

declare(strict_types=1);

use App\Models\User;

function config(string $key)
{
    [$file, $item] = explode('.', $key, 2);
    static $configs = [];

    if (!isset($configs[$file])) {
        $configs[$file] = require dirname(__DIR__) . '/Config/' . $file . '.php';
    }

    return $configs[$file][$item] ?? null;
}

function url(string $path = ''): string
{
    $basePath = rtrim((string) config('app.base_url'), '/');
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $scriptDir = dirname($scriptName);

    if ($scriptDir === '.' || $scriptDir === '/') {
        $scriptDir = '';
    }

    if ($basePath === '' && $scriptDir !== '') {
        $basePath = rtrim($scriptDir, '/');
    }

    $path = $path === '' ? '/' : '/' . ltrim($path, '/');

    if (basename($scriptName) === 'index.php') {
        $frontController = rtrim($basePath, '/') . '/index.php';
        if ($path === '/') {
            return $frontController;
        }

        $parts = parse_url($path);
        $route = $parts['path'] ?? '/';
        $query = $parts['query'] ?? '';

        return $frontController . '?route=' . rawurlencode($route) . ($query !== '' ? '&' . $query : '');
    }

    if ($path === '/' && $basePath !== '') {
        return $basePath;
    }

    return rtrim($basePath, '/') . $path;
}

function auth(): ?array
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    static $users = [];
    $id = (int) $_SESSION['user_id'];
    return $users[$id] ??= (new User())->findById($id);
}

function can(string $permission): bool
{
    $user = auth();
    if (!$user) {
        return false;
    }

    if (in_array($user['role'], ['super_user', 'admin'], true)) {
        return $user['permissions'][$permission] ?? true;
    }

    return $user['permissions'][$permission] ?? false;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(16));
    }

    return $_SESSION['_csrf'];
}

function verify_csrf(): void
{
    $token = $_POST['_csrf'] ?? '';
    if (!hash_equals($_SESSION['_csrf'] ?? '', $token)) {
        http_response_code(419);
        exit('Session invalide');
    }
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['_old'][$key] ?? $default;
}

function flash(string $key, mixed $value = null): mixed
{
    if ($value !== null) {
        $_SESSION['_flash'][$key] = $value;
        return null;
    }

    $message = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $message;
}

function set_old(array $input): void
{
    $_SESSION['_old'] = $input;
}

function clear_old(): void
{
    unset($_SESSION['_old']);
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function get_form_route(string $path): string
{
    $query = parse_url(url($path), PHP_URL_QUERY);
    parse_str($query ?? '', $parameters);

    return isset($parameters['route'])
        ? '<input type="hidden" name="route" value="' . e($parameters['route']) . '">'
        : '';
}

function query_filters(array $keys): array
{
    $filters = [];
    foreach ($keys as $key) {
        $filters[$key] = is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : '';
    }
    return $filters;
}

function list_page(): int
{
    return max(1, min(1000000, (int) query_filters(['page'])['page']));
}
