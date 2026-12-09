<?php

declare(strict_types=1);

namespace App\Core;

final class Csrf
{
    public function __construct(private readonly Session $session)
    {
    }

    public function token(): string
    {
        $token = $this->session->get('_csrf');
        if (! is_string($token) || strlen($token) < 32) {
            $token = bin2hex(random_bytes(32));
            $this->session->put('_csrf', $token);
        }

        return $token;
    }

    public function verify(Request $request): void
    {
        $submitted = $request->raw('_token') ?? $request->header('X-CSRF-Token');
        $known = $this->session->get('_csrf');

        if (! is_string($submitted) || ! is_string($known) || ! hash_equals($known, $submitted)) {
            throw new HttpException(419, 'Your session expired. Refresh the page and try again.', 'Session expired');
        }
    }
}