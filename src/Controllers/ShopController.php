<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\HttpException;
use App\Core\Request;

final class ShopController extends Controller
{
    public function index(Request $request): void
    {
        $search = trim((string) $request->query('q', ''));
        $medium = trim((string) $request->query('medium', 'all'));
        $sort = (string) $request->query('sort', 'curated');
        $allowedSorts = ['curated', 'price-asc', 'price-desc', 'newest'];
        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'curated';
        }

        $products = $this->app->products->published($search, $medium, $sort);

        $this->view('shop/index', [
            'products' => $products,
            'mediums' => $this->app->products->mediums(),
            'search' => $search,
            'medium' => $medium,
            'sort' => $sort,
            'meta' => [
                'title' => 'Editions — FETACHINO',
                'description' => 'Original limited editions from the FETACHINO studio. Printed on cotton rag, numbered by hand, shipped flat.',
                'type' => 'website',
            ],
            'body_class' => 'page-shop',
        ]);
    }

    public function show(Request $request, string $slug): void
    {
        $product = $this->app->products->findBySlug($slug);
        if ($product === null) {
            throw new HttpException(404, 'That edition is not in the current chapter.', 'Edition not found');
        }

        $related = $this->app->products->related((int) $product['id'], (string) $product['medium']);
        if (count($related) < 3) {
            foreach ($this->app->products->featured(6) as $candidate) {
                if ((int) $candidate['id'] === (int) $product['id']) {
                    continue;
                }
                if (in_array((int) $candidate['id'], array_map(static fn (array $row): int => (int) $row['id'], $related), true)) {
                    continue;
                }
                $related[] = $candidate;
                if (count($related) === 3) {
                    break;
                }
            }
        }

        $this->view('shop/show', [
            'product' => $product,
            'related' => array_slice($related, 0, 3),
            'meta' => [
                'title' => $product['title'] . ' — FETACHINO Editions',
                'description' => $product['subtitle'] . ' ' . mb_substr(strip_tags($product['description']), 0, 150),
                'image' => '/' . ltrim((string) $product['image'], '/'),
                'type' => 'product',
            ],
            'body_class' => 'page-product',
        ]);
    }
}