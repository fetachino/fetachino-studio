<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class View
{
    /** @var array<string, mixed> */
    private array $oldInput = [];

    public function __construct(private readonly string $basePath)
    {
    }

    public function old(string $key): mixed
    {
        return $this->oldInput[$key] ?? null;
    }

    /** @param array<string, mixed> $data */
    public function render(string $template, array $data = [], string $layout = 'base'): string
    {
        $data = array_merge($this->shared(), $data);
        $content = $this->partial($template, $data);

        if ($layout === '') {
            return $content;
        }

        $data['content'] = $content;
        return $this->partial('layouts/' . $layout, $data);
    }

    /** @param array<string, mixed> $data */
    public function partial(string $template, array $data = []): string
    {
        $file = $this->basePath . '/' . str_replace('.', '/', $template) . '.php';

        if (! is_file($file)) {
            throw new RuntimeException('View not found: ' . $template);
        }

        extract($data, EXTR_SKIP);
        ob_start();

        try {
            require $file;
        } catch (\Throwable $exception) {
            ob_end_clean();
            throw $exception;
        }

        return (string) ob_get_clean();
    }

    /** @return array<string, mixed> */
    private function shared(): array
    {
        $session = app()->session;
        $errors = $session->pull('_errors', []);
        $old = $session->pull('_old', []);
        $this->oldInput = is_array($old) ? $old : [];
        $flashes = $session->takeFlashes();

        return [
            'auth_user' => app()->auth->user(),
            'cart_count' => app()->cart->count(),
            'errors' => is_array($errors) ? $errors : [],
            'old_input' => $this->oldInput,
            'flash_success' => $flashes['success'] ?? [],
            'flash_error' => $flashes['error'] ?? [],
            'flash_info' => $flashes['info'] ?? [],
            'csrf_token' => app()->csrf->token(),
            'current_path' => current_path(),
            'meta' => [
                'title' => 'FETACHINO — Digital objects for the physical world',
                'description' => 'An independent design practice exploring code, image, and object. Original editions, interfaces, and field notes.',
                'image' => '/assets/art/chromatic-drift.svg',
                'type' => 'website',
            ],
        ];
    }
}