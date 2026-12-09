<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;

final class AdminProductController extends Controller
{
    public function index(Request $request): void
    {
        $this->view('admin/products/index', [
            'products' => $this->app->products->all(),
            'meta' => ['title' => 'Editions — Studio console'],
            'body_class' => 'page-admin',
        ], 'admin');
    }

    public function create(Request $request): void
    {
        $this->view('admin/products/form', [
            'product' => [
                'id' => null,
                'title' => '',
                'slug' => '',
                'subtitle' => '',
                'description' => '',
                'price_cents' => 12000,
                'edition_size' => 50,
                'medium' => 'Giclée print',
                'dimensions' => '50 × 70 cm',
                'image' => 'assets/art/chromatic-drift.svg',
                'accent' => '#D8FF3E',
                'status' => 'draft',
                'featured' => 0,
                'stock' => 20,
                'sort_order' => 10,
            ],
            'media' => $this->mediaOptions(),
            'mode' => 'create',
            'meta' => ['title' => 'New edition — Studio console'],
            'body_class' => 'page-admin',
        ], 'admin');
    }

    public function store(Request $request): void
    {
        [$payload, $errors] = $this->payload($request, null);
        if ($errors !== []) {
            $this->redirectWithErrors($request, $errors, '/admin/products/new');
        }

        $payload['created_at'] = date('Y-m-d H:i:s');
        $id = $this->app->products->create($payload);
        $this->app->audit->log((int) $this->app->auth->user()['id'], 'created edition', 'product', $id, ['title' => $payload['title']]);
        $this->app->session->flash('success', 'Edition added to the archive.');
        Response::redirect('/admin/products');
    }

    public function edit(Request $request, string $id): void
    {
        $product = $this->app->products->find((int) $id);
        if ($product === null) {
            throw new HttpException(404, 'Edition not found.', 'Missing edition');
        }

        $this->view('admin/products/form', [
            'product' => $product,
            'media' => $this->mediaOptions(),
            'mode' => 'edit',
            'meta' => ['title' => 'Edit ' . $product['title'] . ' — Studio console'],
            'body_class' => 'page-admin',
        ], 'admin');
    }

    public function update(Request $request, string $id): void
    {
        $product = $this->app->products->find((int) $id);
        if ($product === null) {
            throw new HttpException(404, 'Edition not found.', 'Missing edition');
        }

        [$payload, $errors] = $this->payload($request, (int) $product['id']);
        if ($errors !== []) {
            $this->redirectWithErrors($request, $errors, '/admin/products/' . $product['id'] . '/edit');
        }

        $this->app->products->update((int) $product['id'], $payload);
        $this->app->audit->log((int) $this->app->auth->user()['id'], 'updated edition', 'product', (int) $product['id'], ['title' => $payload['title']]);
        $this->app->session->flash('success', 'Edition updated.');
        Response::redirect('/admin/products');
    }

    public function destroy(Request $request, string $id): void
    {
        $product = $this->app->products->find((int) $id);
        if ($product === null) {
            throw new HttpException(404, 'Edition not found.', 'Missing edition');
        }

        $this->app->products->delete((int) $product['id']);
        $this->app->audit->log((int) $this->app->auth->user()['id'], 'removed edition', 'product', (int) $product['id'], ['title' => $product['title']]);
        $this->app->session->flash('success', 'Edition removed from the archive.');
        Response::redirect('/admin/products');
    }

    /** @return list<string> */
    private function mediaOptions(): array
    {
        $files = glob(BASE_PATH . '/public/assets/art/*.svg') ?: [];
        $options = array_map(static fn (string $path): string => 'assets/art/' . basename($path), $files);
        sort($options);
        return $options !== [] ? $options : ['assets/art/chromatic-drift.svg'];
    }

    /** @return array{0: array<string, mixed>, 1: array<string, string>} */
    private function payload(Request $request, ?int $exceptId): array
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|min:2|max:160',
            'slug' => 'required|slug|max:180',
            'subtitle' => 'nullable|max:220',
            'description' => 'nullable|max:5000',
            'price' => 'required|numeric',
            'edition_size' => 'required|integer',
            'stock' => 'required|integer',
            'medium' => 'required|min:2|max:80',
            'dimensions' => 'required|min:2|max:80',
            'image' => 'required|max:255',
            'accent' => 'required|max:7',
            'status' => 'required|in:draft,published,archived',
            'sort_order' => 'nullable|integer',
        ]);

        $errors = $validator->errors();
        $price = (float) $request->input('price', 0);
        if ($price < 5 || $price > 100000) {
            $errors['price'] = 'Price must be between $5 and $100,000.';
        }
        if (! preg_match('/^#[0-9A-Fa-f]{6}$/', (string) $request->input('accent', ''))) {
            $errors['accent'] = 'Accent must be a six-digit hex colour.';
        }
        if ((int) $request->input('edition_size', 0) < 1) {
            $errors['edition_size'] = 'Edition size must be at least 1.';
        }
        if ((int) $request->input('stock', 0) < 0) {
            $errors['stock'] = 'Stock cannot be negative.';
        }
        if ($this->app->products->slugExists((string) $request->input('slug'), $exceptId)) {
            $errors['slug'] = 'That slug is already in use.';
        }

        $image = 'assets/art/' . basename((string) $request->input('image', 'chromatic-drift.svg'));
        if (! is_file(BASE_PATH . '/public/' . $image)) {
            $errors['image'] = 'Choose an artwork file from the studio archive.';
        }

        if ($errors !== []) {
            return [[], $errors];
        }

        return [[
            'slug' => (string) $request->input('slug'),
            'title' => (string) $request->input('title'),
            'subtitle' => (string) $request->input('subtitle', ''),
            'description' => (string) $request->input('description', ''),
            'price_cents' => (int) round($price * 100),
            'edition_size' => (int) $request->input('edition_size'),
            'medium' => (string) $request->input('medium'),
            'dimensions' => (string) $request->input('dimensions'),
            'image' => $image,
            'accent' => (string) $request->input('accent'),
            'status' => (string) $request->input('status'),
            'featured' => $request->input('featured') === '1' ? 1 : 0,
            'stock' => (int) $request->input('stock'),
            'sort_order' => (int) ($request->input('sort_order') ?? 0),
        ], []];
    }
}