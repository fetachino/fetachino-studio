<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;

final class AdminOrderController extends Controller
{
    private const STATUSES = ['pending', 'paid', 'shipped', 'fulfilled', 'cancelled'];

    public function index(Request $request): void
    {
        $orders = $this->app->orders->recent(100);

        $this->view('admin/orders/index', [
            'orders' => $orders,
            'items' => $this->app->orders->itemsForOrders($orders),
            'meta' => ['title' => 'Orders — Studio console'],
            'body_class' => 'page-admin',
        ], 'admin');
    }

    public function show(Request $request, string $id): void
    {
        $order = $this->app->orders->find((int) $id);
        if ($order === null) {
            throw new HttpException(404, 'Order not found.', 'Missing order');
        }

        $this->view('admin/orders/show', [
            'order' => $order,
            'items' => $this->app->orders->items((int) $order['id']),
            'statuses' => self::STATUSES,
            'meta' => ['title' => 'Order ' . $order['number'] . ' — Studio console'],
            'body_class' => 'page-admin',
        ], 'admin');
    }

    public function export(Request $request): void
    {
        $orders = $this->app->orders->recent(1000);
        $items = $this->app->orders->itemsForOrders($orders);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="fetachino-orders-' . date('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'wb');
        if ($output === false) {
            exit;
        }

        fputcsv($output, ['number', 'placed_at', 'collector', 'email', 'status', 'items', 'subtotal', 'shipping', 'total'], ',', '"', '');
        foreach ($orders as $order) {
            $lines = [];
            foreach ($items[(int) $order['id']] ?? [] as $item) {
                $lines[] = $item['quantity'] . ' × ' . $item['title'];
            }
            fputcsv($output, [
                $order['number'],
                $order['created_at'],
                $order['name'],
                $order['email'],
                $order['status'],
                implode('; ', $lines),
                number_format((int) $order['subtotal_cents'] / 100, 2, '.', ''),
                number_format((int) $order['shipping_cents'] / 100, 2, '.', ''),
                number_format((int) $order['total_cents'] / 100, 2, '.', ''),
            ], ',', '"', '');
        }
        fclose($output);
        exit;
    }

    public function updateStatus(Request $request, string $id): void
    {
        $order = $this->app->orders->find((int) $id);
        if ($order === null) {
            throw new HttpException(404, 'Order not found.', 'Missing order');
        }

        $status = (string) $request->input('status', '');
        if (! in_array($status, self::STATUSES, true)) {
            $this->app->session->flash('error', 'Choose a valid order status.');
            Response::redirect('/admin/orders/' . $order['id']);
        }

        $this->app->orders->updateStatus((int) $order['id'], $status);
        $this->app->audit->log((int) $this->app->auth->user()['id'], 'changed order status', 'order', (int) $order['id'], [
            'from' => $order['status'],
            'to' => $status,
        ]);
        $this->app->session->flash('success', 'Order marked as ' . $status . '.');
        Response::redirect('/admin/orders/' . $order['id']);
    }
}