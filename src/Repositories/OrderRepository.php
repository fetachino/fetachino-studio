<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class OrderRepository
{
    private const PAID_STATUSES = "('paid', 'shipped', 'fulfilled')";

    public function __construct(private readonly Database $db)
    {
    }

    /** @param array<string, mixed> $data */
    public function create(array $data): int
    {
        return $this->db->insert('orders', $data);
    }

    /** @param array<string, mixed> $item */
    public function addItem(array $item): void
    {
        $this->db->insert('order_items', $item);
    }

    /** @return array<string, mixed>|null */
    public function findByToken(string $token): ?array
    {
        return $this->db->first('SELECT * FROM orders WHERE public_token = ?', [$token]);
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        return $this->db->first('SELECT * FROM orders WHERE id = ?', [$id]);
    }

    /** @return list<array<string, mixed>> */
    public function items(int $orderId): array
    {
        return $this->db->all('SELECT * FROM order_items WHERE order_id = ? ORDER BY id ASC', [$orderId]);
    }

    /** @return list<array<string, mixed>> */
    public function forUser(int $userId, string $email): array
    {
        return $this->db->all(
            'SELECT * FROM orders WHERE user_id = ? OR email = ? ORDER BY created_at DESC',
            [$userId, $email],
        );
    }

    /** @return list<array<string, mixed>> */
    public function recent(int $limit = 8): array
    {
        return $this->db->all('SELECT * FROM orders ORDER BY created_at DESC, id DESC LIMIT ' . max(1, $limit));
    }

    /** @param list<array<string, mixed>> $orders @return array<int, list<array<string, mixed>>> */
    public function itemsForOrders(array $orders): array
    {
        if ($orders === []) {
            return [];
        }

        $ids = array_map(static fn (array $order): int => (int) $order['id'], $orders);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $rows = $this->db->all("SELECT * FROM order_items WHERE order_id IN ($placeholders) ORDER BY id ASC", $ids);

        $grouped = [];
        foreach ($rows as $row) {
            $grouped[(int) $row['order_id']][] = $row;
        }
        return $grouped;
    }

    public function updateStatus(int $id, string $status): void
    {
        $this->db->run('UPDATE orders SET status = ? WHERE id = ?', [$status, $id]);
    }

    public function count(): int
    {
        return (int) $this->db->value('SELECT COUNT(*) FROM orders');
    }

    public function totalRevenue(): int
    {
        return (int) $this->db->value('SELECT COALESCE(SUM(total_cents), 0) FROM orders WHERE status IN ' . self::PAID_STATUSES);
    }

    public function averageOrder(): int
    {
        return (int) round((float) $this->db->value('SELECT COALESCE(AVG(total_cents), 0) FROM orders WHERE status IN ' . self::PAID_STATUSES));
    }

    public function collectorCount(): int
    {
        return (int) $this->db->value('SELECT COUNT(DISTINCT email) FROM orders');
    }

    public function monthRevenue(): int
    {
        return (int) $this->db->value(
            'SELECT COALESCE(SUM(total_cents), 0) FROM orders WHERE status IN ' . self::PAID_STATUSES . ' AND created_at >= ?',
            [date('Y-m-01 00:00:00')],
        );
    }

    /** @return array<string, int> */
    public function statusCounts(): array
    {
        $rows = $this->db->all('SELECT status, COUNT(*) AS total FROM orders GROUP BY status');
        $counts = ['pending' => 0, 'paid' => 0, 'shipped' => 0, 'fulfilled' => 0, 'cancelled' => 0];
        foreach ($rows as $row) {
            $counts[(string) $row['status']] = (int) $row['total'];
        }
        return $counts;
    }

    /** @return list<array{day: string, revenue: int, orders: int}> */
    public function dailySeries(int $days = 14): array
    {
        $start = date('Y-m-d', strtotime('-' . ($days - 1) . ' days'));
        $sql = 'SELECT substr(created_at, 1, 10) AS day, COALESCE(SUM(total_cents), 0) AS revenue, COUNT(*) AS orders'
            . ' FROM orders WHERE status IN ' . self::PAID_STATUSES . ' AND created_at >= ? GROUP BY day ORDER BY day ASC';
        $rows = $this->db->all($sql, [$start . ' 00:00:00']);

        $indexed = [];
        foreach ($rows as $row) {
            $indexed[(string) $row['day']] = ['revenue' => (int) $row['revenue'], 'orders' => (int) $row['orders']];
        }

        $series = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $day = date('Y-m-d', strtotime('-' . $i . ' days'));
            $series[] = [
                'day' => $day,
                'revenue' => $indexed[$day]['revenue'] ?? 0,
                'orders' => $indexed[$day]['orders'] ?? 0,
            ];
        }

        return $series;
    }

    /** @return list<array<string, mixed>> */
    public function topProducts(int $limit = 4): array
    {
        $sql = 'SELECT oi.title, SUM(oi.quantity) AS units, SUM(oi.price_cents * oi.quantity) AS revenue'
            . ' FROM order_items oi JOIN orders o ON o.id = oi.order_id'
            . ' WHERE o.status IN ' . self::PAID_STATUSES
            . ' GROUP BY oi.title ORDER BY revenue DESC LIMIT ' . max(1, $limit);
        return $this->db->all($sql);
    }
}