<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class PostRepository
{
    public function __construct(private readonly Database $db)
    {
    }

    /** @return list<array<string, mixed>> */
    public function published(int $limit = 20): array
    {
        return $this->db->all(
            "SELECT * FROM posts WHERE status = 'published' AND published_at <= ? ORDER BY published_at DESC LIMIT " . max(1, $limit),
            [date('Y-m-d H:i:s')],
        );
    }

    /** @return list<array<string, mixed>> */
    public function all(): array
    {
        return $this->db->all('SELECT * FROM posts ORDER BY published_at DESC, id DESC');
    }

    /** @return array<string, mixed>|null */
    public function findBySlug(string $slug): ?array
    {
        return $this->db->first(
            "SELECT * FROM posts WHERE slug = ? AND status = 'published' AND published_at <= ?",
            [$slug, date('Y-m-d H:i:s')],
        );
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        return $this->db->first('SELECT * FROM posts WHERE id = ?', [$id]);
    }

    /** @param array<string, mixed> $post @return array{previous: array<string, mixed>|null, next: array<string, mixed>|null} */
    public function adjacent(array $post): array
    {
        $previous = $this->db->first(
            "SELECT title, slug FROM posts WHERE status = 'published' AND published_at < ? ORDER BY published_at DESC LIMIT 1",
            [$post['published_at']],
        );
        $next = $this->db->first(
            "SELECT title, slug FROM posts WHERE status = 'published' AND published_at > ? ORDER BY published_at ASC LIMIT 1",
            [$post['published_at']],
        );

        return ['previous' => $previous, 'next' => $next];
    }

    /** @param array<string, mixed> $data */
    public function create(array $data): int
    {
        return $this->db->insert('posts', $data);
    }

    /** @param array<string, mixed> $data */
    public function update(int $id, array $data): void
    {
        $this->db->update('posts', $data, 'id = :id', ['id' => $id]);
    }

    public function delete(int $id): void
    {
        $this->db->run('DELETE FROM posts WHERE id = ?', [$id]);
    }

    public function slugExists(string $slug, ?int $exceptId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM posts WHERE slug = ?';
        $params = [$slug];
        if ($exceptId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $exceptId;
        }
        return (int) $this->db->value($sql, $params) > 0;
    }

    public function countPublished(): int
    {
        return (int) $this->db->value("SELECT COUNT(*) FROM posts WHERE status = 'published'");
    }
}