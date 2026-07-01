<?php

declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file = __DIR__ . '/../' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

$config = require __DIR__ . '/../../config/env.php';
date_default_timezone_set($config['timezone'] ?? 'Asia/Manila');

session_name('CSUCC_LIBRARY_SESSION');
session_start();

function config(string $key, mixed $default = null): mixed
{
    static $rootConfig;
    $rootConfig ??= require __DIR__ . '/../../config/env.php';
    $config = $rootConfig;
    foreach (explode('.', $key) as $segment) {
        if (!is_array($config) || !array_key_exists($segment, $config)) {
            return $default;
        }
        $config = $config[$segment];
    }
    return $config;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function asset(string $path): string
{
    return rtrim(config('app_url'), '/') . '/' . ltrim($path, '/');
}

function redirect(string $route): never
{
    header('Location: ' . config('app_url') . '/?route=' . urlencode($route));
    exit;
}
