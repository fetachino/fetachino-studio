<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;

final class CartController extends Controller
{
    public function index(Request $request): void
    {
        $details = $this->app->cart->details();

        $this->view('cart/index', [
            'cart' => $details,
            'meta' => [
                'title' => 'Your bag — FETACHINO',
                'description' => 'Review your selected editions before checkout.',
            ],
            'body_class' => 'page-cart',
        ]);
    }

    public function add(Request $request): void
    {
        $productId = (int) $request->input('product_id', 0);
        $quantity = max(1, (int) $request->input('quantity', 1));
        $result = $this->app->cart->add($productId, $quantity);

        if ($request->wantsJson()) {
            $this->json([
                'ok' => $result['ok'],
                'message' => $result['message'],
                'cart' => $this->app->cart->toArray(),
            ], $result['ok'] ? 200 : 422);
        }

        $this->app->session->flash($result['ok'] ? 'success' : 'error', $result['message']);
        Response::back();
    }

    public function update(Request $request): void
    {
        $productId = (int) $request->input('product_id', 0);
        $quantity = (int) $request->input('quantity', 0);
        $result = $this->app->cart->setQuantity($productId, $quantity);

        if ($request->wantsJson()) {
            $this->json([
                'ok' => $result['ok'],
                'message' => $result['message'],
                'cart' => $this->app->cart->toArray(),
            ]);
        }

        $this->app->session->flash($result['ok'] ? 'success' : 'error', $result['message']);
        Response::redirect('/cart');
    }

    public function remove(Request $request): void
    {
        $productId = (int) $request->input('product_id', 0);
        $this->app->cart->remove($productId);

        if ($request->wantsJson()) {
            $this->json(['ok' => true, 'message' => 'Edition removed.', 'cart' => $this->app->cart->toArray()]);
        }

        $this->app->session->flash('success', 'Edition removed from your bag.');
        Response::redirect('/cart');
    }
}