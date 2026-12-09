<?php

declare(strict_types=1);

namespace App\Core;

use App\Support\Config;

final class Session
{
    public function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $secure = (bool) Config::get('session.secure', false);
        $name = (string) Config::get('session.name', 'fetachino_studio');

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.cookie_httponly', '1');
        ini_set('session.cookie_samesite', (string) Config::get('session.samesite', 'Lax'));
        ini_set('session.gc_maxlifetime', (string) Config::get('session.lifetime', 14400));

        session_name($name);
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => (string) Config::get('session.samesite', 'Lax'),
        ]);

        session_start();

        $now = time();
        $last = (int) ($_SESSION['_last_activity'] ?? $now);
        if ($now - $last > (int) Config::get('session.lifetime', 14400)) {
            $_SESSION = [];
            session_regenerate_id(true);
        }
        $_SESSION['_last_activity'] = $now;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public function put(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $_SESSION);
    }

    public function pull(string $key, mixed $default = null): mixed
    {
        $value = $_SESSION[$key] ?? $default;
        unset($_SESSION[$key]);
        return $value;
    }

    public function forget(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public function regenerate(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    public function destroy(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool) $params['secure'], (bool) $params['httponly']);
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    public function flash(string $type, string $message): void
    {
        $flashes = $_SESSION['_flash'] ?? [];
        $flashes[$type][] = $message;
        $_SESSION['_flash'] = $flashes;
    }

    /** @return array<string, list<string>> */
    public function takeFlashes(): array
    {
        return $this->pull('_flash', []);
    }

    /** @param array<string, string> $input */
    public function flashInput(array $input): void
    {
        unset($input['_token'], $input['password'], $input['password_confirmation'], $input['current_password']);
        $_SESSION['_old'] = $input;
    }

    public function old(string $key): mixed
    {
        return $_SESSION['_old'][$key] ?? null;
    }

    public function clearOld(): void
    {
        unset($_SESSION['_old']);
    }

    /** @param array<string, string> $errors */
    public function flashErrors(array $errors): void
    {
        $_SESSION['_errors'] = $errors;
    }

}
