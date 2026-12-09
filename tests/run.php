<?php

declare(strict_types=1);

/**
 * Dependency-free test runner.
 *
 * Usage: php tests/run.php
 */

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/src/autoload.php';
require BASE_PATH . '/src/helpers.php';

use App\Core\Database;
use App\Core\Session;
use App\Core\Validator;
use App\Repositories\OrderRepository;
use App\Repositories\ProductRepository;
use App\Services\Audit;
use App\Services\Cart;

$passed = 0;
$failed = 0;
$assertions = 0;

function test(string $name, callable $callback): void
{
    global $passed, $failed, $assertions;

    try {
        $callback();
        $passed++;
        echo "  PASS  {$name}\n";
    } catch (Throwable $exception) {
        $failed++;
        echo "  FAIL  {$name}\n";
        echo "        {$exception->getMessage()}\n";
    }
}

function assert_true(bool $condition, string $message = 'Expected condition to be true.'): void
{
    global $assertions;
    $assertions++;

    if (! $condition) {
        throw new RuntimeException($message);
    }
}

function assert_same(mixed $expected, mixed $actual, string $message = ''): void
{
    global $assertions;
    $assertions++;

    if ($expected !== $actual) {
        $detail = $message !== '' ? $message . ' ' : '';
        throw new RuntimeException($detail . 'Expected ' . var_export($expected, true) . ', got ' . var_export($actual, true) . '.');
    }
}

function assert_contains(string $needle, string $haystack, string $message = ''): void
{
    global $assertions;
    $assertions++;

    if (! str_contains($haystack, $needle)) {
        throw new RuntimeException(($message !== '' ? $message . ' ' : '') . "Missing '{$needle}'.");
    }
}

echo "\nFETACHINO / test suite\n";
echo "========================\n\n";

echo "Helpers\n";

test('money renders whole dollars without cents', function (): void {
    assert_same('$180', money(18000));
    assert_same('$180.50', money(18050));
    assert_same('$0', money(0));
});

test('slugify produces url-safe slugs', function (): void {
    assert_same('chromatic-drift', slugify('Chromatic Drift'));
    assert_same('a-grid-is-a-kind-of-weather', slugify('  A grid is a kind of weather  '));
    assert_same('signal-noise-02', slugify('Signal / Noise 02'));
});

test('initials handles one or two names', function (): void {
    assert_same('AB', initials('Ahmed Balde'));
    assert_same('MO', initials('Mina Okafor'));
    assert_same('F', initials(''));
});

echo "\nValidation\n";

test('required, email, and length rules fail with readable messages', function (): void {
    $validator = Validator::make(
        ['name' => '', 'email' => 'not-an-email', 'password' => 'short'],
        ['name' => 'required|max:120', 'email' => 'required|email', 'password' => 'required|min:10'],
    );

    assert_true($validator->fails());
    assert_same(3, count($validator->errors()));
    assert_contains('required', $validator->errors()['name']);
    assert_contains('valid email', $validator->errors()['email']);
    assert_contains('at least 10', $validator->errors()['password']);
});

test('valid checkout data passes', function (): void {
    $validator = Validator::make(
        [
            'name' => 'Ahmed Balde',
            'email' => 'ahmed@example.com',
            'address_line1' => '88 Franklin Street',
            'city' => 'Brooklyn',
            'postal_code' => '11222',
            'country' => 'United States',
        ],
        [
            'name' => 'required|max:120',
            'email' => 'required|email',
            'address_line1' => 'required|max:160',
            'city' => 'required|max:80',
            'postal_code' => 'required|max:24',
            'country' => 'required|max:80',
        ],
    );

    assert_true($validator->passes());
    assert_same([], $validator->errors());
});

test('confirmed and slug rules work', function (): void {
    $ok = Validator::make(
        ['password' => 'atelier-2026', 'password_confirmation' => 'atelier-2026', 'slug' => 'night-garden'],
        ['password' => 'required|confirmed', 'slug' => 'required|slug'],
    );
    assert_true($ok->passes());

    $bad = Validator::make(
        ['password' => 'atelier-2026', 'password_confirmation' => 'other', 'slug' => 'Night Garden'],
        ['password' => 'required|confirmed', 'slug' => 'required|slug'],
    );
    assert_true($bad->fails());
    assert_same(2, count($bad->errors()));
});

echo "\nDatabase / repositories\n";

$database = new Database(['connection' => 'sqlite', 'database' => ':memory:']);
$database->pdo()->exec((string) file_get_contents(BASE_PATH . '/database/schema.sql'));

$database->run(
    'INSERT INTO products (slug, title, subtitle, description, price_cents, edition_size, medium, dimensions, image, accent, status, featured, stock, sort_order, created_at)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
    ['chromatic-drift', 'Chromatic Drift', 'Colour as weather.', 'A study in pigment.', 18000, 40, 'Giclée print', '50 × 70 cm', 'assets/art/chromatic-drift.svg', '#D8FF3E', 'published', 1, 5, 1, '2026-12-01 10:00:00'],
);
$chromaticId = (int) $database->pdo()->lastInsertId();

$database->run(
    'INSERT INTO products (slug, title, subtitle, description, price_cents, edition_size, medium, dimensions, image, accent, status, featured, stock, sort_order, created_at)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
    ['signal-noise', 'Signal / Noise', 'A study of interference.', 'Halftones and grain.', 12000, 80, 'Digital offset', '42 × 59.4 cm', 'assets/art/signal-noise.svg', '#2B3BFF', 'published', 0, 1, 2, '2026-12-01 10:00:00'],
);
$signalId = (int) $database->pdo()->lastInsertId();

$database->run(
    'INSERT INTO products (slug, title, subtitle, description, price_cents, edition_size, medium, dimensions, image, accent, status, featured, stock, sort_order, created_at)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
    ['draft-work', 'Draft Work', 'Not ready.', 'Still in the studio.', 9000, 10, 'Giclée print', '30 × 40 cm', 'assets/art/soft-machine.svg', '#D8FF3E', 'draft', 0, 10, 3, '2026-12-01 10:00:00'],
);
$draftId = (int) $database->pdo()->lastInsertId();

$products = new ProductRepository($database);

test('published repository hides drafts and supports search', function () use ($products): void {
    assert_same(2, count($products->published()));
    assert_same(1, count($products->published('noise')));
    assert_same(0, count($products->published('draft work')));
    assert_same('Chromatic Drift', $products->findBySlug('chromatic-drift')['title']);
    assert_same(null, $products->findBySlug('draft-work'));
});

test('sorting by price orders editions correctly', function () use ($products): void {
    $ascending = $products->published('', '', 'price-asc');
    assert_same('Signal / Noise', $ascending[0]['title']);
    $descending = $products->published('', '', 'price-desc');
    assert_same('Chromatic Drift', $descending[0]['title']);
});

echo "\nCart\n";

$_SESSION = [];
$cart = new Cart($database, new Session(), $products, [
    'commerce' => [
        'flat_shipping_cents' => 1200,
        'free_shipping_threshold_cents' => 25000,
        'max_line_quantity' => 10,
    ],
]);

test('adding a product clamps to available stock', function () use ($cart, $chromaticId): void {
    $result = $cart->add($chromaticId, 12);
    assert_true($result['ok']);
    $details = $cart->details();
    assert_same(5, $details['count']);
    assert_same(90000, $details['subtotal_cents']);
    assert_same(0, $details['shipping_cents']);
});

test('quantity updates recalculate shipping', function () use ($cart, $chromaticId): void {
    $cart->setQuantity($chromaticId, 1);
    $details = $cart->details();
    assert_same(1, $details['count']);
    assert_same(18000, $details['subtotal_cents']);
    assert_same(1200, $details['shipping_cents']);
    assert_same(19200, $details['total_cents']);
});

test('two editions cross the free shipping threshold', function () use ($cart, $chromaticId, $signalId): void {
    $cart->add($signalId, 1);
    $details = $cart->details();
    assert_same(2, $details['count']);
    assert_same(30000, $details['subtotal_cents']);
    assert_same(0, $details['shipping_cents']);
});

test('draft and missing products cannot be added', function () use ($cart, $draftId): void {
    assert_true(! $cart->add($draftId)['ok']);
    assert_true(! $cart->add(99999)['ok']);
});

test('cart json payload includes absolute image paths and totals', function () use ($cart): void {
    $payload = $cart->toArray();
    assert_same(2, count($payload['items']));
    assert_contains('/assets/art/chromatic-drift.svg', $payload['items'][0]['image']);
    assert_same('$300', $payload['subtotal']);
    assert_same('Complimentary', $payload['shipping']);
    assert_same('$300', $payload['total']);
});

test('removal and clearing empty the bag', function () use ($cart, $chromaticId): void {
    $cart->remove($chromaticId);
    assert_same(1, $cart->count());
    $cart->clear();
    assert_true($cart->isEmpty());
});

echo "\nOrders\n";

$orders = new OrderRepository($database);

test('orders persist, group line items, and resolve by token', function () use ($orders): void {
    $id = $orders->create([
        'user_id' => null,
        'number' => 'F-26-9001',
        'email' => 'collector@example.com',
        'name' => 'Mina Okafor',
        'address_line1' => '12 Rue de la Paix',
        'address_line2' => '',
        'city' => 'Dakar',
        'postal_code' => '10000',
        'country' => 'Senegal',
        'subtotal_cents' => 30000,
        'shipping_cents' => 0,
        'total_cents' => 30000,
        'status' => 'paid',
        'public_token' => 'test-public-token',
        'notes' => '',
        'created_at' => '2026-12-09 12:00:00',
    ]);

    $orders->addItem(['order_id' => $id, 'product_id' => 1, 'title' => 'Chromatic Drift', 'price_cents' => 18000, 'quantity' => 1]);
    $orders->addItem(['order_id' => $id, 'product_id' => 2, 'title' => 'Signal / Noise', 'price_cents' => 12000, 'quantity' => 1]);

    assert_same('F-26-9001', $orders->findByToken('test-public-token')['number']);
    assert_same(2, count($orders->items($id)));

    $grouped = $orders->itemsForOrders([$orders->find($id)]);
    assert_same(2, count($grouped[$id]));

    $counts = $orders->statusCounts();
    assert_true(($counts['paid'] ?? 0) >= 1);
});

echo "\nAudit\n";

test('audit entries expose entity, id, and actor name', function () use ($database): void {
    $actorId = (int) $database->insert('users', [
        'name' => 'Studio Admin',
        'email' => 'audit@example.com',
        'password_hash' => password_hash('audit-only', PASSWORD_DEFAULT),
        'role' => 'admin',
        'created_at' => '2026-12-09 12:00:00',
    ]);

    $audit = new Audit($database);
    $audit->log($actorId, 'updated edition', 'product', 5, ['title' => 'Afterimage']);

    $entry = $audit->recent(1)[0];
    assert_same('updated edition', $entry['action']);
    assert_same('product', $entry['entity']);
    assert_same(5, (int) $entry['entity_id']);
    assert_same('Studio Admin', $entry['actor_name']);
});

echo "\n";
echo "========================\n";
echo "  {$passed} passed, {$failed} failed, {$assertions} assertions\n";
echo "========================\n\n";

exit($failed === 0 ? 0 : 1);
