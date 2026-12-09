<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;

final class SystemController extends Controller
{
    public function sitemap(Request $request): void
    {
        header('Content-Type: application/xml; charset=utf-8');
        $urls = [
            ['loc' => absolute_url('/'), 'priority' => '1.0'],
            ['loc' => absolute_url('/shop'), 'priority' => '0.9'],
            ['loc' => absolute_url('/journal'), 'priority' => '0.8'],
            ['loc' => absolute_url('/studio'), 'priority' => '0.6'],
        ];

        foreach ($this->app->products->published() as $product) {
            $urls[] = ['loc' => absolute_url('/shop/' . $product['slug']), 'priority' => '0.8'];
        }
        foreach ($this->app->posts->published() as $post) {
            $urls[] = ['loc' => absolute_url('/journal/' . $post['slug']), 'priority' => '0.7'];
        }

        echo '<?xml version="1.0" encoding="UTF-8"?>';
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as $url) {
            echo '<url><loc>' . e($url['loc']) . '</loc><priority>' . $url['priority'] . '</priority></url>';
        }
        echo '</urlset>';
        exit;
    }

    public function feed(Request $request): void
    {
        header('Content-Type: application/rss+xml; charset=utf-8');
        echo '<?xml version="1.0" encoding="UTF-8"?>';
        echo '<rss version="2.0"><channel>';
        echo '<title>FETACHINO Journal</title>';
        echo '<link>' . e(absolute_url('/journal')) . '</link>';
        echo '<description>Field notes on editions, systems, and the objects we keep.</description>';
        echo '<language>en</language>';
        foreach ($this->app->posts->published() as $post) {
            echo '<item>';
            echo '<title>' . e($post['title']) . '</title>';
            echo '<link>' . e(absolute_url('/journal/' . $post['slug'])) . '</link>';
            echo '<guid>' . e(absolute_url('/journal/' . $post['slug'])) . '</guid>';
            echo '<pubDate>' . date(DATE_RSS, strtotime($post['published_at'])) . '</pubDate>';
            echo '<description>' . e($post['excerpt']) . '</description>';
            echo '</item>';
        }
        echo '</channel></rss>';
        exit;
    }

    public function robots(Request $request): void
    {
        header('Content-Type: text/plain; charset=utf-8');
        echo "User-agent: *\n";
        echo "Disallow: /admin\n";
        echo "Disallow: /account\n";
        echo "Disallow: /checkout\n";
        echo "Disallow: /cart\n";
        echo "Allow: /\n\n";
        echo 'Sitemap: ' . absolute_url('/sitemap.xml') . "\n";
        exit;
    }

    public function health(Request $request): void
    {
        try {
            $this->app->db->value('SELECT 1');
            header('Cache-Control: no-store');
            Response::json([
                'status' => 'ok',
                'service' => 'fetachino-studio',
                'time' => gmdate('c'),
                'database' => 'connected',
            ]);
        } catch (\Throwable $exception) {
            Response::json(['status' => 'degraded', 'database' => 'unavailable'], 503);
        }
    }
}