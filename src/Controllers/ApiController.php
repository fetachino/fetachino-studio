<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;

final class ApiController extends Controller
{
    public function products(Request $request): void
    {
        $products = $this->app->products->published();
        $payload = array_map(static fn (array $product): array => [
            'id' => (int) $product['id'],
            'slug' => $product['slug'],
            'title' => $product['title'],
            'subtitle' => $product['subtitle'],
            'price_cents' => (int) $product['price_cents'],
            'price' => money((int) $product['price_cents']),
            'medium' => $product['medium'],
            'edition_size' => (int) $product['edition_size'],
            'stock' => (int) $product['stock'],
            'image' => '/' . ltrim((string) $product['image'], '/'),
            'accent' => $product['accent'],
            'url' => absolute_url('/shop/' . $product['slug']),
        ], $products);

        header('Cache-Control: public, max-age=60');
        Response::json(['data' => $payload, 'count' => count($payload)]);
    }

    public function journal(Request $request): void
    {
        $posts = $this->app->posts->published();
        $payload = array_map(static fn (array $post): array => [
            'slug' => $post['slug'],
            'title' => $post['title'],
            'excerpt' => $post['excerpt'],
            'category' => $post['category'],
            'read_minutes' => (int) $post['read_minutes'],
            'published_at' => $post['published_at'],
            'url' => absolute_url('/journal/' . $post['slug']),
        ], $posts);

        header('Cache-Control: public, max-age=60');
        Response::json(['data' => $payload, 'count' => count($payload)]);
    }

    public function cart(Request $request): void
    {
        header('Cache-Control: no-store');
        Response::json($this->app->cart->toArray());
    }

    public function stats(Request $request): void
    {
        header('Cache-Control: public, max-age=120');
        Response::json([
            'editions' => $this->app->products->countPublished(),
            'impressions' => $this->app->products->editionTotal(),
            'collectors' => $this->app->orders->collectorCount(),
            'orders' => $this->app->orders->count(),
            'journal_entries' => $this->app->posts->countPublished(),
            'currency' => 'USD',
        ]);
    }
}