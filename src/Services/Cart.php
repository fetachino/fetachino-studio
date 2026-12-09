<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Core\Session;
use App\Repositories\ProductRepository;

final class Cart
{
    /** @param array<string, mixed> $config */
    public function __construct(
        private readonly Database $db,
        private readonly Session $session,
        private readonly ProductRepository $products,
        private readonly array $config,
    ) {
    }

    /** @return array<int, int> */
    private function raw(): array
    {
        $cart = $this->session->get('cart', []);
        if (! is_array($cart)) {
            return [];
        }

        $clean = [];
        foreach ($cart as $id => $qty) {
            if ((int) $id > 0 && (int) $qty > 0) {
                $clean[(int) $id] = (int) $qty;
            }
        }
        return $clean;
    }

    /** @param array<int, int> $cart */
    private function persist(array $cart): void
    {
        $this->session->put('cart', $cart);
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    public function isEmpty(): bool
    {
        return $this->raw() === [];
    }

    /** @return array{ok: bool, message: string} */
    public function add(int $productId, int $quantity = 1): array
    {
        $product = $this->products->find($productId);
        if ($product === null || $product['status'] !== 'published') {
            return ['ok' => false, 'message' => 'That edition is no longer available.'];
        }

        if ((int) $product['stock'] < 1) {
            return ['ok' => false, 'message' => 'That edition is currently sold out.'];
        }

        $cart = $this->raw();
        $current = $cart[$productId] ?? 0;
        $max = min((int) $this->config['commerce']['max_line_quantity'], (int) $product['stock']);
        $next = max(1, min($current + max(1, $quantity), $max));
        $cart[$productId] = $next;
        $this->persist($cart);

        return ['ok' => true, 'message' => $product['title'] . ' added to your bag.'];
    }

    /** @return array{ok: bool, message: string} */
    public function setQuantity(int $productId, int $quantity): array
    {
        $product = $this->products->find($productId);
        if ($product === null) {
            return ['ok' => false, 'message' => 'That edition could not be found.'];
        }

        $cart = $this->raw();
        if ($quantity <= 0) {
            unset($cart[$productId]);
            $this->persist($cart);
            return ['ok' => true, 'message' => 'Edition removed from your bag.'];
        }

        $max = min((int) $this->config['commerce']['max_line_quantity'], (int) $product['stock']);
        $cart[$productId] = max(1, min($quantity, max(1, $max)));
        $this->persist($cart);

        return ['ok' => true, 'message' => 'Bag updated.'];
    }

    public function remove(int $productId): void
    {
        $cart = $this->raw();
        unset($cart[$productId]);
        $this->persist($cart);
    }

    public function clear(): void
    {
        $this->persist([]);
    }

    /** @return array{items: list<array<string, mixed>>, subtotal_cents: int, shipping_cents: int, total_cents: int, count: int} */
    public function details(): array
    {
        $cart = $this->raw();
        $items = [];
        $subtotal = 0;

        if ($cart !== []) {
            $ids = array_keys($cart);
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $products = $this->db->all(
                "SELECT * FROM products WHERE id IN ($placeholders) AND status = 'published'",
                $ids,
            );

            $indexed = [];
            foreach ($products as $product) {
                $indexed[(int) $product['id']] = $product;
            }

            foreach ($cart as $id => $quantity) {
                $product = $indexed[$id] ?? null;
                if ($product === null) {
                    continue;
                }

                $quantity = min($quantity, (int) $product['stock']);
                if ($quantity < 1) {
                    continue;
                }

                $line = (int) $product['price_cents'] * $quantity;
                $subtotal += $line;
                $items[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'line_total_cents' => $line,
                ];
            }
        }

        $threshold = (int) $this->config['commerce']['free_shipping_threshold_cents'];
        $shipping = $subtotal === 0 || $subtotal >= $threshold ? 0 : (int) $this->config['commerce']['flat_shipping_cents'];

        return [
            'items' => $items,
            'subtotal_cents' => $subtotal,
            'shipping_cents' => $shipping,
            'total_cents' => $subtotal + $shipping,
            'count' => array_sum(array_column($items, 'quantity')),
        ];
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $details = $this->details();

        return [
            'items' => array_map(static fn (array $item): array => [
                'id' => (int) $item['product']['id'],
                'title' => $item['product']['title'],
                'slug' => $item['product']['slug'],
                'image' => asset((string) $item['product']['image']),
                'price_cents' => (int) $item['product']['price_cents'],
                'price' => money((int) $item['product']['price_cents']),
                'quantity' => $item['quantity'],
                'line_total_cents' => $item['line_total_cents'],
                'line_total' => money($item['line_total_cents']),
            ], $details['items']),
            'count' => $details['count'],
            'subtotal_cents' => $details['subtotal_cents'],
            'subtotal' => money($details['subtotal_cents']),
            'shipping_cents' => $details['shipping_cents'],
            'shipping' => $details['shipping_cents'] === 0 ? 'Complimentary' : money($details['shipping_cents']),
            'total_cents' => $details['total_cents'],
            'total' => money($details['total_cents']),
            'free_shipping_remaining' => max(0, (int) $this->config['commerce']['free_shipping_threshold_cents'] - $details['subtotal_cents']),
        ];
    }
}