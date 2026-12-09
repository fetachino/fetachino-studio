<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;

final class AdminDashboardController extends Controller
{
    public function index(Request $request): void
    {
        $series = $this->app->orders->dailySeries(14);
        $peak = max(1, max(array_map(static fn (array $point): int => $point['revenue'], $series)));
        $recentOrders = $this->app->orders->recent(6);

        $this->view('admin/dashboard', [
            'series' => $series,
            'peak' => $peak,
            'recentOrders' => $recentOrders,
            'recentItems' => $this->app->orders->itemsForOrders($recentOrders),
            'topProducts' => $this->app->orders->topProducts(4),
            'lowStock' => $this->app->products->lowStock(5),
            'statusCounts' => $this->app->orders->statusCounts(),
            'metrics' => [
                'revenue' => $this->app->orders->totalRevenue(),
                'month' => $this->app->orders->monthRevenue(),
                'orders' => $this->app->orders->count(),
                'average' => $this->app->orders->averageOrder(),
                'collectors' => $this->app->orders->collectorCount(),
                'subscribers' => $this->app->subscribers->count(),
                'editions' => $this->app->products->countPublished(),
                'journal' => $this->app->posts->countPublished(),
            ],
            'audit' => $this->app->audit->recent(8),
            'meta' => ['title' => 'Studio console — FETACHINO', 'description' => 'Operations for the FETACHINO studio.'],
            'body_class' => 'page-admin',
        ], 'admin');
    }
}