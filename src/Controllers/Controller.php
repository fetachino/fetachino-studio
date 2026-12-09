<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Application;
use App\Core\Request;
use App\Core\Response;

abstract class Controller
{
    public function __construct(protected readonly Application $app)
    {
    }

    /** @param array<string, mixed> $data */
    protected function view(string $template, array $data = [], string $layout = 'base'): void
    {
        echo $this->app->view->render($template, $data, $layout);
    }

    /** @param array<string, string> $errors */
    protected function redirectWithErrors(Request $request, array $errors, string $fallback = '/', int $status = 303): never
    {
        $this->app->session->flashErrors($errors);
        $this->app->session->flashInput($request->all());

        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        if (! is_string($referer) || $referer === '') {
            Response::redirect($fallback, $status);
        }

        Response::back($status);
    }

    protected function json(array $payload, int $status = 200): never
    {
        json_response($payload, $status);
    }
}