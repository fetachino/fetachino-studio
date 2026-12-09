<?php

declare(strict_types=1);

namespace App\Core;

use App\Repositories\OrderRepository;
use App\Repositories\PostRepository;
use App\Repositories\ProductRepository;
use App\Repositories\SubscriberRepository;
use App\Services\Audit;
use App\Services\Cart;
use Throwable;

final class Application
{
    public readonly Database $db;
    public readonly Session $session;
    public readonly Csrf $csrf;
    public readonly Auth $auth;
    public readonly View $view;
    public readonly Router $router;
    public readonly ProductRepository $products;
    public readonly PostRepository $posts;
    public readonly OrderRepository $orders;
    public readonly SubscriberRepository $subscribers;
    public readonly Cart $cart;
    public readonly Audit $audit;

    /** @param array<string, mixed> $config */
    public function __construct(public readonly array $config)
    {
        $this->db = new Database($config['db']);
        $this->session = new Session();

        if (PHP_SAPI !== 'cli') {
            $this->session->start();
        }

        $this->csrf = new Csrf($this->session);
        $this->auth = new Auth($this->db, $this->session);
        $this->products = new ProductRepository($this->db);
        $this->posts = new PostRepository($this->db);
        $this->orders = new OrderRepository($this->db);
        $this->subscribers = new SubscriberRepository($this->db);
        $this->cart = new Cart($this->db, $this->session, $this->products, $config);
        $this->view = new View(BASE_PATH . '/resources/views');
        $this->audit = new Audit($this->db);

        app($this);

        $this->router = new Router($this);
    }

    public function run(): void
    {
        $this->securityHeaders();
        $request = Request::capture();

        try {
            if ($request->isPost()) {
                $this->csrf->verify($request);
            }

            $this->router->dispatch($request);
        } catch (HttpException $exception) {
            $this->renderError($exception->status, $exception->title ?: 'Something went wrong', $exception->getMessage(), $request);
        } catch (Throwable $exception) {
            $this->log($exception);
            $message = $this->config['debug']
                ? $exception->getMessage() . ' in ' . $exception->getFile() . ':' . $exception->getLine()
                : 'The studio hit an unexpected error. Please try again in a moment.';
            $this->renderError(500, '500 — Studio error', $message, $request);
        }
    }

    private function securityHeaders(): void
    {
        header_remove('X-Powered-By');
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
        header('Cross-Origin-Opener-Policy: same-origin');
        header("Content-Security-Policy: default-src 'self'; base-uri 'self'; frame-ancestors 'none'; form-action 'self'; img-src 'self' data:; font-src 'self'; style-src 'self' 'unsafe-inline'; script-src 'self'; connect-src 'self'");

        if (($this->config['env'] ?? 'production') === 'production') {
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        }
    }

    private function renderError(int $status, string $title, string $message, Request $request): void
    {
        http_response_code($status);

        if ($request->wantsJson()) {
            json_response(['error' => $title, 'message' => $message], $status);
        }

        try {
            echo $this->view->render('errors/error', [
                'status' => $status,
                'title' => $title,
                'message' => $message,
                'meta' => [
                    'title' => $title . ' — FETACHINO',
                    'description' => $message,
                ],
            ]);
        } catch (Throwable $viewError) {
            $this->log($viewError);
            echo '<!doctype html><title>' . $status . '</title><h1>' . htmlspecialchars($title, ENT_QUOTES) . '</h1><p>' . htmlspecialchars($message, ENT_QUOTES) . '</p>';
        }
    }

    private function log(Throwable $exception): void
    {
        $directory = BASE_PATH . '/storage/logs';
        if (! is_dir($directory)) {
            @mkdir($directory, 0775, true);
        }

        $line = sprintf(
            "[%s] %s: %s in %s:%d\n%s\n\n",
            date('Y-m-d H:i:s'),
            $exception::class,
            $exception->getMessage(),
            $exception->getFile(),
            $exception->getLine(),
            $exception->getTraceAsString(),
        );

        @file_put_contents($directory . '/app.log', $line, FILE_APPEND | LOCK_EX);
    }
}