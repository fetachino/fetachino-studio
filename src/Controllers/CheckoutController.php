<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use Throwable;

final class CheckoutController extends Controller
{
    public function index(Request $request): void
    {
        $cart = $this->app->cart->details();
        if ($cart['items'] === []) {
            $this->app->session->flash('info', 'Your bag is empty. Find an edition to begin.');
            Response::redirect('/shop');
        }

        $user = $this->app->auth->user();

        $this->view('checkout/index', [
            'cart' => $cart,
            'user' => $user,
            'meta' => [
                'title' => 'Checkout — FETACHINO',
                'description' => 'Complete your edition order. Secure, considered, and shipped flat.',
            ],
            'body_class' => 'page-checkout',
        ]);
    }

    public function store(Request $request): void
    {
        $cart = $this->app->cart->details();
        if ($cart['items'] === []) {
            $this->app->session->flash('error', 'Your bag emptied before checkout. Please start again.');
            Response::redirect('/shop');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|min:2|max:120',
            'email' => 'required|email|max:190',
            'address_line1' => 'required|min:3|max:190',
            'address_line2' => 'nullable|max:190',
            'city' => 'required|min:2|max:100',
            'postal_code' => 'required|min:2|max:24',
            'country' => 'required|min:2|max:80',
            'notes' => 'nullable|max:500',
        ]);

        if ($validator->fails()) {
            $this->redirectWithErrors($request, $validator->errors(), '/checkout');
        }

        $user = $this->app->auth->user();
        $now = date('Y-m-d H:i:s');
        $token = bin2hex(random_bytes(24));

        try {
            $orderId = $this->app->db->transaction(function () use ($request, $cart, $user, $now, $token): int {
                $number = $this->makeOrderNumber();

                $orderId = $this->app->orders->create([
                    'user_id' => $user !== null ? (int) $user['id'] : null,
                    'number' => $number,
                    'email' => mb_strtolower((string) $request->input('email')),
                    'name' => (string) $request->input('name'),
                    'address_line1' => (string) $request->input('address_line1'),
                    'address_line2' => (string) $request->input('address_line2', ''),
                    'city' => (string) $request->input('city'),
                    'postal_code' => (string) $request->input('postal_code'),
                    'country' => (string) $request->input('country'),
                    'subtotal_cents' => $cart['subtotal_cents'],
                    'shipping_cents' => $cart['shipping_cents'],
                    'total_cents' => $cart['total_cents'],
                    'status' => 'paid',
                    'public_token' => $token,
                    'notes' => (string) $request->input('notes', ''),
                    'created_at' => $now,
                ]);

                foreach ($cart['items'] as $item) {
                    $product = $item['product'];
                    $quantity = (int) $item['quantity'];
                    $updated = $this->app->db->run(
                        'UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?',
                        [$quantity, (int) $product['id'], $quantity],
                    )->rowCount();

                    if ($updated !== 1) {
                        throw new \RuntimeException('One of your editions just sold out. Please review your bag.');
                    }

                    $this->app->orders->addItem([
                        'order_id' => $orderId,
                        'product_id' => (int) $product['id'],
                        'title' => (string) $product['title'],
                        'price_cents' => (int) $product['price_cents'],
                        'quantity' => $quantity,
                    ]);
                }

                return $orderId;
            });
        } catch (Throwable $exception) {
            $this->app->session->flash('error', $exception->getMessage());
            Response::redirect('/cart');
        }

        $this->app->cart->clear();
        $this->app->audit->log($user !== null ? (int) $user['id'] : null, 'placed an order', 'order', $orderId);
        $this->app->session->flash('success', 'Order confirmed. Your edition is being prepared.');
        Response::redirect('/order/' . $token);
    }

    public function confirmation(Request $request, string $token): void
    {
        $order = $this->app->orders->findByToken($token);
        if ($order === null) {
            throw new HttpException(404, 'That order could not be found. Check the link in your confirmation email.', 'Order not found');
        }

        $this->view('checkout/confirmation', [
            'order' => $order,
            'items' => $this->app->orders->items((int) $order['id']),
            'meta' => [
                'title' => 'Order ' . $order['number'] . ' — FETACHINO',
                'description' => 'Your FETACHINO order confirmation.',
            ],
            'body_class' => 'page-confirmation',
        ]);
    }

    private function makeOrderNumber(): string
    {
        $year = date('y');
        $last = (int) $this->app->db->value(
            'SELECT COALESCE(MAX(CAST(SUBSTR(number, 6) AS INTEGER)), 99) FROM orders WHERE number LIKE ?',
            ['F-' . $year . '-%']
        );

        do {
            $last++;
            $number = sprintf('F-%s-%04d', $year, $last);
            $exists = (int) $this->app->db->value('SELECT COUNT(*) FROM orders WHERE number = ?', [$number]) > 0;
        } while ($exists);

        return $number;
    }
}