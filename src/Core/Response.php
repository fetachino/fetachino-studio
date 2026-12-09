<?php

declare(strict_types=1);

namespace App\Core;

final class Response
{
    public static function redirect(string $path, int $status = 303): never
    {
        $location = preg_match('#^https?://#i', $path) === 1 ? $path : url($path);
        header('Location: ' . $location, true, $status);
        exit;
    }

    public static function back(int $status = 303): never
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        $path = parse_url($referer, PHP_URL_PATH) ?: '/';
        self::redirect($path, $status);
    }

    public static function json(mixed $payload, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        exit;
    }
}