<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class SubscriberRepository
{
    public function __construct(private readonly Database $db)
    {
    }

    public function exists(string $email): bool
    {
        return (int) $this->db->value('SELECT COUNT(*) FROM subscribers WHERE email = ?', [$email]) > 0;
    }

    public function add(string $email): void
    {
        $this->db->insert('subscribers', ['email' => $email, 'created_at' => date('Y-m-d H:i:s')]);
    }

    /** @return list<array<string, mixed>> */
    public function all(): array
    {
        return $this->db->all('SELECT * FROM subscribers ORDER BY created_at DESC');
    }

    public function count(): int
    {
        return (int) $this->db->value('SELECT COUNT(*) FROM subscribers');
    }
}