<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;

final class HomeController extends Controller
{
    public function index(Request $request): void
    {
        $featured = $this->app->products->featured(4);
        $posts = $this->app->posts->published(3);

        $this->view('home', [
            'featured' => $featured,
            'posts' => $posts,
            'stats' => [
                'editions' => $this->app->products->countPublished(),
                'impressions' => $this->app->products->editionTotal(),
                'collectors' => $this->app->orders->collectorCount(),
                'journal' => $this->app->posts->countPublished(),
            ],
            'meta' => [
                'title' => 'FETACHINO — Digital objects for the physical world',
                'description' => 'An independent studio for editions, identities, and interfaces. Original prints and field notes, made at the seam where code becomes matter.',
                'image' => '/assets/art/chromatic-drift.svg',
                'type' => 'website',
            ],
            'body_class' => 'page-home',
        ]);
    }
}