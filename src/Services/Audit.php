<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

final class Audit
{
    public function __construct(private readonly Database $db)
    {
    }

    /** @param array<string, mixed> $meta */
    public function log(?int $actorId, string $action, string $entity, ?int $entityId = null, array $meta = []): void
    {
        $this->db->insert('audit_log', [
            'actor_id' => $actorId,
            'action' => $action,
            'entity' => $entity,
            'entity_id' => $entityId,
            'meta' => json_encode($meta, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /** @return list<array<string, mixed>> */
    public function recent(int $limit = 12): array
    {
        return $this->db->all(
            'SELECT a.*, u.name AS actor_name FROM audit_log a LEFT JOIN users u ON u.id = a.actor_id ORDER BY a.created_at DESC, a.id DESC LIMIT ' . max(1, $limit),
        );
    }
}