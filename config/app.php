<?php

declare(strict_types=1);

use App\Support\Env;

$isSecure = filter_var(Env::get('SESSION_SECURE', 'false'), FILTER_VALIDATE_BOOL);

return [
    'name' => 'FETACHINO',
    'tagline' => 'Digital objects for the physical world.',
    'env' => Env::get('APP_ENV', 'production'),
    'debug' => filter_var(Env::get('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOL),
    'url' => rtrim((string) Env::get('APP_URL', 'http://localhost:8000'), '/'),
    'key' => (string) Env::get('APP_KEY', ''),
    'timezone' => Env::get('APP_TIMEZONE', 'UTC'),
    'currency' => 'USD',
    'locale' => 'en_US',
    'session' => [
        'name' => Env::get('SESSION_NAME', 'fetachino_studio'),
        'lifetime' => 60 * 60 * 4,
        'secure' => $isSecure,
        'samesite' => 'Lax',
    ],
    'db' => [
        'connection' => Env::get('DB_CONNECTION', 'sqlite'),
        'database' => Env::get('DB_DATABASE', 'storage/database.sqlite'),
        'host' => Env::get('DB_HOST', '127.0.0.1'),
        'port' => Env::get('DB_PORT', '3306'),
        'username' => Env::get('DB_USERNAME', 'root'),
        'password' => Env::get('DB_PASSWORD', ''),
    ],
    'commerce' => [
        'flat_shipping_cents' => 1200,
        'free_shipping_threshold_cents' => 25000,
        'max_line_quantity' => 10,
    ],
    'mail' => [
        'from' => Env::get('MAIL_FROM', 'studio@fetachino.com'),
        'from_name' => Env::get('MAIL_FROM_NAME', 'FETACHINO Studio'),
    ],
];