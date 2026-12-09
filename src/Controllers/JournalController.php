<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\HttpException;
use App\Core\Request;

final class JournalController extends Controller
{
    public function index(Request $request): void
    {
        $posts = $this->app->posts->published(20);

        $this->view('journal/index', [
            'posts' => $posts,
            'featured' => $posts[0] ?? null,
            'rest' => array_slice($posts, 1),
            'meta' => [
                'title' => 'Journal — FETACHINO',
                'description' => 'Field notes on editions, generative systems, typography, and the objects we keep.',
            ],
            'body_class' => 'page-journal',
        ]);
    }

    public function show(Request $request, string $slug): void
    {
        $post = $this->app->posts->findBySlug($slug);
        if ($post === null) {
            throw new HttpException(404, 'That field note is not in the archive.', 'Journal entry not found');
        }

        $this->view('journal/show', [
            'post' => $post,
            'adjacent' => $this->app->posts->adjacent($post),
            'meta' => [
                'title' => $post['title'] . ' — FETACHINO Journal',
                'description' => $post['excerpt'],
                'type' => 'article',
            ],
            'body_class' => 'page-article',
        ]);
    }
}