<?php

declare(strict_types=1);

use App\Core\Application;
use App\Support\Config;
use App\Support\Env;

if (! function_exists('app')) {
    function app(?Application $instance = null): Application
    {
        static $app = null;

        if ($instance !== null) {
            $app = $instance;
        }

        if (! $app instanceof Application) {
            throw new RuntimeException('The application has not been booted.');
        }

        return $app;
    }
}

if (! function_exists('env')) {
    function env(string $key, ?string $default = null): ?string
    {
        return Env::get($key, $default);
    }
}

if (! function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (! function_exists('url')) {
    function url(string $path = ''): string
    {
        if ($path === '') {
            return '/';
        }

        if (preg_match('#^https?://#i', $path) === 1) {
            return $path;
        }

        return '/' . ltrim($path, '/');
    }
}

if (! function_exists('absolute_url')) {
    function absolute_url(string $path = ''): string
    {
        $base = rtrim((string) Config::get('url', ''), '/');
        return $base . url($path);
    }
}

if (! function_exists('asset')) {
    function asset(string $path): string
    {
        $clean = ltrim($path, '/');
        $absolute = BASE_PATH . '/public/' . $clean;
        $version = is_file($absolute) ? (string) filemtime($absolute) : '1';
        return url($clean . '?v=' . $version);
    }
}

if (! function_exists('current_path')) {
    function current_path(): string
    {
        return parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    }
}
if (! function_exists('active_path')) {
    function active_path(string $prefix, bool $exact = false): string
    {
        $path = current_path();
        $match = $exact ? $path === $prefix : ($path === $prefix || str_starts_with($path, rtrim($prefix, '/') . '/'));
        return $match ? 'is-active' : '';
    }
}

if (! function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(app()->csrf->token()) . '">';
    }
}

if (! function_exists('money')) {
    function money(int $cents, bool $decimals = false): string
    {
        $amount = $cents / 100;
        $showCents = $decimals || ($cents % 100 !== 0);
        return '$' . number_format($amount, $showCents ? 2 : 0, '.', ',');
    }
}

if (! function_exists('format_date')) {
    function format_date(?string $date, string $format = 'M j, Y'): string
    {
        if ($date === null || $date === '') {
            return '—';
        }

        $timestamp = strtotime($date);
        return $timestamp === false ? '—' : date($format, $timestamp);
    }
}

if (! function_exists('initials')) {
    function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $letters = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $letters .= mb_strtoupper(mb_substr($part, 0, 1));
        }
        return $letters !== '' ? $letters : 'F';
    }
}

if (! function_exists('old')) {
    function old(string $key, string $default = ''): string
    {
        return (string) (app()->view->old($key) ?? $default);
    }
}

if (! function_exists('view')) {
    function view(string $template, array $data = [], string $layout = 'base'): void
    {
        echo app()->view->render($template, $data, $layout);
    }
}

if (! function_exists('partial')) {
    function partial(string $template, array $data = []): void
    {
        echo app()->view->partial($template, $data);
    }
}

if (! function_exists('json_response')) {
    function json_response(array $payload, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        exit;
    }
}

if (! function_exists('slugify')) {
    function slugify(string $value): string
    {
        $value = mb_strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/u', '-', $value) ?? '';
        return trim($value, '-');
    }
}

if (! function_exists('reading_time')) {
    function reading_time(string $body): int
    {
        $words = str_word_count(strip_tags($body));
        return max(1, (int) ceil($words / 220));
    }
}