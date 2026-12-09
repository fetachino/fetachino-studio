<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;

final class StudioController extends Controller
{
    public function index(Request $request): void
    {
        $this->view('studio/index', [
            'stats' => [
                'editions' => $this->app->products->countPublished(),
                'impressions' => $this->app->products->editionTotal(),
                'collectors' => $this->app->orders->collectorCount(),
                'journal' => $this->app->posts->countPublished(),
            ],
            'meta' => [
                'title' => 'Studio — FETACHINO',
                'description' => 'FETACHINO is an independent design practice working between code, image, and object.',
            ],
            'body_class' => 'page-studio',
        ]);
    }
}