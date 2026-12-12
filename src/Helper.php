<?php

declare(strict_types=1);

if (!function_exists('base_url')) {
    function base_url(string $path = ''): string
    {
        $protocol = (
            !empty($_SERVER['HTTPS']) &&
            $_SERVER['HTTPS'] !== 'off'
        ) ? 'https://' : 'http://';

        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

        $script = str_replace(
            '\\',
            '/',
            $_SERVER['SCRIPT_NAME'] ?? '/index.php'
        );

        $base = rtrim(dirname($script), '/');

        if ($base === '/' || $base === '.') {
            $base = '';
        }

        return $protocol . $host . $base .
            ($path !== '' ? '/' . ltrim($path, '/') : '');
    }
}

if (!function_exists('escape')) {
    function escape(?string $value): string
    {
        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
    }
}

if (!function_exists('redirect_to')) {
    function redirect_to(string $url): never
    {
        if (!headers_sent()) {
            header('Location: ' . $url);
            exit;
        }

        echo '<script>window.location.href=' .
            json_encode($url) .
            ';</script>';

        exit;
    }
}

if (!function_exists('set_flash')) {
    function set_flash(string $key, string $message): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION['_flash'][$key] = $message;
        }
    }
}

if (!function_exists('get_flash')) {
    function get_flash(string $key): ?string
    {
        if (
            session_status() !== PHP_SESSION_ACTIVE ||
            !isset($_SESSION['_flash'][$key])
        ) {
            return null;
        }

        $message = (string) $_SESSION['_flash'][$key];

        unset($_SESSION['_flash'][$key]);

        return $message;
    }
}
