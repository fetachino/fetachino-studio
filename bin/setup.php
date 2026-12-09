<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$envPath = $root . '/.env';

if (! is_file($envPath)) {
    $example = file_get_contents($root . '/.env.example');
    if ($example === false) {
        fwrite(STDERR, "Could not read .env.example\n");
        exit(1);
    }

    $example = preg_replace('/^APP_KEY=.*$/m', 'APP_KEY=' . bin2hex(random_bytes(32)), $example) ?? $example;
    file_put_contents($envPath, $example);
    fwrite(STDOUT, "Created .env with a fresh application key.\n");
}

require $root . '/src/autoload.php';

use App\Core\Database;
use App\Support\Config;
use App\Support\DatabaseSeeder;
use App\Support\Env;

Env::load($envPath);
Config::load(require $root . '/config/app.php');

$fresh = in_array('--fresh', $argv, true);
$dbConfig = Config::get('db');

if ($fresh && ($dbConfig['connection'] ?? 'sqlite') === 'sqlite') {
    $database = (string) $dbConfig['database'];
    if (! preg_match('#^([A-Za-z]:[\\\\/]|/)#', $database)) {
        $database = $root . '/' . ltrim($database, '/');
    }

    foreach ([$database, $database . '-wal', $database . '-shm'] as $file) {
        if (is_file($file)) {
            unlink($file);
        }
    }
    fwrite(STDOUT, "Reset the local SQLite database.\n");
}

$app = require $root . '/src/bootstrap.php';
$db = $app->db;
$schema = file_get_contents($root . '/database/schema.sql');

if ($schema === false) {
    fwrite(STDERR, "Could not read database/schema.sql\n");
    exit(1);
}

$db->pdo()->exec($schema);
(new DatabaseSeeder($db))->run();

$products = (int) $db->value('SELECT COUNT(*) FROM products');
$orders = (int) $db->value('SELECT COUNT(*) FROM orders');
$posts = (int) $db->value('SELECT COUNT(*) FROM posts');

fwrite(STDOUT, "\nFETACHINO studio is ready.\n");
fwrite(STDOUT, "  {$products} editions · {$posts} journal entries · {$orders} orders\n");
fwrite(STDOUT, "  Storefront  http://localhost:8000\n");
fwrite(STDOUT, "  Studio      http://localhost:8000/admin\n");
fwrite(STDOUT, "  Login       " . Env::get('STUDIO_EMAIL', 'studio@fetachino.com') . " / " . Env::get('STUDIO_PASSWORD', 'atelier-2026') . "\n");
fwrite(STDOUT, "  Collector   " . Env::get('DEMO_CUSTOMER_EMAIL', 'collector@fetachino.com') . " / " . Env::get('DEMO_CUSTOMER_PASSWORD', 'collector-2026') . "\n\n");
fwrite(STDOUT, "Serve with: php -S localhost:8000 -t public public/router.php\n");