<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var list<array{method: string, path: string, regex: string, handler: callable|array{0: class-string, 1: string}, middleware: list<string>}> */
    private array $routes = [];

    public function __construct(private readonly Application $app)
    {
        $router = $this;
        require BASE_PATH . '/routes/web.php';
    }

    /** @param callable|array{0: class-string, 1: string} $handler @param list<string> $middleware */
    public function get(string $path, callable|array $handler, array $middleware = []): void
    {
        $this->add('GET', $path, $handler, $middleware);
    }

    /** @param callable|array{0: class-string, 1: string} $handler @param list<string> $middleware */
    public function post(string $path, callable|array $handler, array $middleware = []): void
    {
        $this->add('POST', $path, $handler, $middleware);
    }

    /** @param callable|array{0: class-string, 1: string} $handler @param list<string> $middleware */
    private function add(string $method, string $path, callable|array $handler, array $middleware): void
    {
        $path = $path === '/' ? '/' : '/' . trim($path, '/');
        $regex = preg_replace_callback(
            '/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/',
            static fn (array $matches): string => '(?P<' . $matches[1] . '>[^/]+)',
            $path,
        );

        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'regex' => '#^' . $regex . '$#',
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }

    public function dispatch(Request $request): void
    {
        $method = $request->method();
        $path = $request->path();
        $pathMatched = false;

        foreach ($this->routes as $route) {
            if (preg_match($route['regex'], $path, $matches) !== 1) {
                continue;
            }

            if ($route['method'] !== $method && ! ($method === 'HEAD' && $route['method'] === 'GET')) {
                $pathMatched = true;
                continue;
            }

            foreach ($route['middleware'] as $middleware) {
                $this->runMiddleware($middleware, $request);
            }

            $params = array_filter($matches, static fn (string|int $key): bool => is_string($key), ARRAY_FILTER_USE_KEY);
            $params = array_map('rawurldecode', $params);
            $this->call($route['handler'], $request, array_values($params));
            return;
        }

        if ($pathMatched) {
            throw new HttpException(405, 'That method is not supported for this address.', 'Method not allowed');
        }

        throw new HttpException(404, 'The page you are looking for has moved, sold out, or never existed.', '404 — Not found');
    }

    private function runMiddleware(string $middleware, Request $request): void
    {
        match ($middleware) {
            'auth' => $this->app->auth->requireUser($request->path()),
            'admin' => $this->app->auth->requireAdmin(),
            'guest' => $this->guest(),
            default => null,
        };
    }

    private function guest(): void
    {
        if ($this->app->auth->check()) {
            Response::redirect('/account', 302);
        }
    }

    /** @param callable|array{0: class-string, 1: string} $handler @param list<string> $params */
    private function call(callable|array $handler, Request $request, array $params): void
    {
        if (is_array($handler)) {
            [$class, $method] = $handler;
            $controller = new $class($this->app);
            $result = $controller->{$method}($request, ...$params);
        } else {
            $result = $handler($request, ...$params);
        }

        if (is_string($result)) {
            echo $result;
        }
    }
}