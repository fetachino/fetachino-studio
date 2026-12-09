<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;

final class AdminSubscriberController extends Controller
{
    public function index(Request $request): void
    {
        $this->view('admin/subscribers/index', [
            'subscribers' => $this->app->subscribers->all(),
            'meta' => ['title' => 'The list — Studio console'],
            'body_class' => 'page-admin',
        ], 'admin');
    }

    public function export(Request $request): void
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="fetachino-subscribers-' . date('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'wb');
        if ($output === false) {
            exit;
        }

        fputcsv($output, ['email', 'joined_at'], ',', '"', '');
        foreach ($this->app->subscribers->all() as $subscriber) {
            fputcsv($output, [$subscriber['email'], $subscriber['created_at']], ',', '"', '');
        }
        fclose($output);
        exit;
    }
}