<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class ProductRepository
{
    public function __construct(private readonly Database $db)
    {
    }

    /** @return list<array<string, mixed>> */
    public function published(string $search = '', string $medium = '', string $sort = 'curated'): array
    {
        $sql = "SELECT * FROM products WHERE status = 'published'";
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (title LIKE :search OR subtitle LIKE :search OR description LIKE :search)';
            $params['search'] = '%' . $search . '%';
        }

        if ($medium !== '' && $medium !== 'all') {
            $sql .= ' AND medium = :medium';
            $params['medium'] = $medium;
        }

        $sql .= match ($sort) {
            'price-asc' => ' ORDER BY price_cents ASC, title ASC',
            'price-desc' => ' ORDER BY price_cents DESC, title ASC',
            'newest' => ' ORDER BY created_at DESC, id DESC',
            default => ' ORDER BY featured DESC, sort_order ASC, id ASC',
        };

        return $this->db->all($sql, $params);
    }

    /** @return list<array<string, mixed>> */
    public function featured(int $limit = 4): array
    {
        return $this->db->all(
            "SELECT * FROM products WHERE status = 'published' AND featured = 1 ORDER BY sort_order ASC, id ASC LIMIT " . max(1, $limit),
        );
    }

    /** @return list<array<string, mixed>> */
    public function all(): array
    {
        return $this->db->all('SELECT * FROM products ORDER BY sort_order ASC, id ASC');
    }

    /** @return array<string, mixed>|null */
    public function findBySlug(string $slug): ?array
    {
        return $this->db->first("SELECT * FROM products WHERE slug = ? AND status = 'published'", [$slug]);
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        return $this->db->first('SELECT * FROM products WHERE id = ?', [$id]);
    }

    /** @return list<array<string, mixed>> */
    public function related(int $productId, string $medium, int $limit = 3): array
    {
        return $this->db->all(
            "SELECT * FROM products WHERE status = 'published' AND id <> ? AND medium = ? ORDER BY sort_order ASC LIMIT " . max(1, $limit),
            [$productId, $medium],
        );
    }

    /** @param array<string, mixed> $data */
    public function create(array $data): int
    {
        return $this->db->insert('products', $data);
    }

    /** @param array<string, mixed> $data */
    public function update(int $id, array $data): void
    {
        $this->db->update('products', $data, 'id = :id', ['id' => $id]);
    }

    public function delete(int $id): void
    {
        $this->db->run('DELETE FROM products WHERE id = ?', [$id]);
    }

    public function slugExists(string $slug, ?int $exceptId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM products WHERE slug = ?';
        $params = [$slug];
        if ($exceptId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $exceptId;
        }
        return (int) $this->db->value($sql, $params) > 0;
    }

    public function countPublished(): int
    {
        return (int) $this->db->value("SELECT COUNT(*) FROM products WHERE status = 'published'");
    }

    public function editionTotal(): int
    {
        return (int) $this->db->value("SELECT COALESCE(SUM(edition_size), 0) FROM products WHERE status = 'published'");
    }

    /** @return list<array<string, mixed>> */
    public function lowStock(int $threshold = 5): array
    {
        return $this->db->all("SELECT * FROM products WHERE status = 'published' AND stock <= ? ORDER BY stock ASC", [$threshold]);
    }

    /** @return list<string> */
    public function mediums(): array
    {
        $rows = $this->db->all("SELECT DISTINCT medium FROM products WHERE status = 'published' ORDER BY medium");
        return array_values(array_filter(array_map(static fn (array $row): string => (string) $row['medium'], $rows)));
    }
}