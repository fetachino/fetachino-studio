<?php

declare(strict_types=1);

namespace App\Core;

use App\Support\Config;

final class Auth
{
    /** @var array<string, mixed>|null */
    private ?array $cachedUser = null;
    private bool $resolved = false;
    public string $lastError = '';

    public function __construct(private readonly Database $db, private readonly Session $session)
    {
    }

    /** @return array<string, mixed>|null */
    public function user(): ?array
    {
        if ($this->resolved) {
            return $this->cachedUser;
        }

        $this->resolved = true;
        $id = $this->session->get('user_id');

        if (! is_int($id) && ! ctype_digit((string) $id)) {
            return null;
        }

        $user = $this->db->first('SELECT id, name, email, role, created_at FROM users WHERE id = ?', [(int) $id]);
        if ($user === null) {
            $this->session->forget('user_id');
            return null;
        }

        $this->cachedUser = $user;
        return $this->cachedUser;
    }

    public function check(): bool
    {
        return $this->user() !== null;
    }

    public function isAdmin(): bool
    {
        return ($this->user()['role'] ?? null) === 'admin';
    }

    public function attempt(string $email, string $password, string $ip): bool
    {
        $email = mb_strtolower(trim($email));
        $window = date('Y-m-d H:i:s', time() - 900);

        $attempts = (int) $this->db->value(
            'SELECT COUNT(*) FROM login_attempts WHERE attempted_at >= ? AND (email = ? OR ip = ?)',
            [$window, $email, $ip],
        );

        if ($attempts >= 8) {
            $this->lastError = 'Too many attempts. Wait 15 minutes before trying again.';
            return false;
        }

        $user = $this->db->first('SELECT * FROM users WHERE email = ?', [$email]);
        $hash = $user['password_hash'] ?? '$2y$12$Q3nF8XJ5f0K8g0x7BDw3n.9gN1nF6Qb4hQ7n5Q7Z7u5V8J1c9m3vS';
        $valid = password_verify($password, (string) $hash);

        if ($user === null || ! $valid) {
            $this->db->insert('login_attempts', [
                'email' => $email,
                'ip' => $ip,
                'attempted_at' => date('Y-m-d H:i:s'),
            ]);
            $this->lastError = 'Those credentials do not match our records.';
            return false;
        }

        $this->db->run('DELETE FROM login_attempts WHERE email = ? OR ip = ?', [$email, $ip]);
        $this->login($user);
        return true;
    }

    /** @param array<string, mixed> $user */
    public function login(array $user): void
    {
        $this->session->regenerate();
        $this->session->put('user_id', (int) $user['id']);
        $this->session->put('_last_activity', time());
        $this->cachedUser = $user;
        $this->resolved = true;
    }

    public function logout(): void
    {
        $this->session->destroy();
        $this->cachedUser = null;
        $this->resolved = true;
    }

    /** @param array<string, mixed> $data @return array<string, string> */
    public function register(array $data): array
    {
        $errors = [];
        $email = mb_strtolower(trim((string) ($data['email'] ?? '')));
        $name = trim((string) ($data['name'] ?? ''));
        $password = (string) ($data['password'] ?? '');

        if ($this->db->value('SELECT COUNT(*) FROM users WHERE email = ?', [$email]) > 0) {
            $errors['email'] = 'An account with that email already exists.';
            return $errors;
        }

        $id = $this->db->insert('users', [
            'name' => $name,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'customer',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $this->login([
            'id' => $id,
            'name' => $name,
            'email' => $email,
            'role' => 'customer',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return [];
    }

    /** @return array<string, string> */
    public function updateProfile(int $id, string $name, string $email): array
    {
        $email = mb_strtolower(trim($email));
        $existing = $this->db->first('SELECT id FROM users WHERE email = ? AND id <> ?', [$email, $id]);
        if ($existing !== null) {
            return ['email' => 'That email is already in use.'];
        }

        $this->db->run('UPDATE users SET name = ?, email = ? WHERE id = ?', [trim($name), $email, $id]);
        $this->resolved = false;
        $this->cachedUser = null;
        return [];
    }

    public function updatePassword(int $id, string $current, string $new): bool
    {
        $user = $this->db->first('SELECT password_hash FROM users WHERE id = ?', [$id]);
        if ($user === null || ! password_verify($current, (string) $user['password_hash'])) {
            return false;
        }

        $this->db->run('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($new, PASSWORD_DEFAULT), $id]);
        return true;
    }

    public function requireUser(string $intended): void
    {
        if ($this->check()) {
            return;
        }

        $this->session->put('_intended', $intended);
        $this->session->flash('info', 'Sign in to continue.');
        Response::redirect('/login');
    }

    public function requireAdmin(): void
    {
        if ($this->isAdmin()) {
            return;
        }

        if (! $this->check()) {
            $this->session->put('_intended', '/admin');
            $this->session->flash('info', 'Studio access requires an administrator account.');
            Response::redirect('/login');
        }

        throw new HttpException(403, 'This area is reserved for studio administrators.', 'Access restricted');
    }

    public function intended(string $fallback = '/account'): string
    {
        $intended = $this->session->pull('_intended');
        if (! is_string($intended) || ! str_starts_with($intended, '/') || str_starts_with($intended, '//')) {
            return $fallback;
        }
        return $intended;
    }
}