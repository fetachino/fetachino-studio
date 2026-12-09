<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;

final class AdminPostController extends Controller
{
    public function index(Request $request): void
    {
        $this->view('admin/posts/index', [
            'posts' => $this->app->posts->all(),
            'meta' => ['title' => 'Journal — Studio console'],
            'body_class' => 'page-admin',
        ], 'admin');
    }

    public function create(Request $request): void
    {
        $this->view('admin/posts/form', [
            'post' => [
                'id' => null,
                'title' => '',
                'slug' => '',
                'excerpt' => '',
                'body' => "## A new field note\n\nBegin here. Blank lines become paragraphs. Prefix a line with ## for a heading, > for a pull quote, and - for a list item.",
                'category' => 'Field notes',
                'accent' => '#D8FF3E',
                'status' => 'draft',
                'featured' => 0,
                'published_at' => date('Y-m-d\TH:i'),
                'read_minutes' => 4,
            ],
            'mode' => 'create',
            'meta' => ['title' => 'New journal entry — Studio console'],
            'body_class' => 'page-admin',
        ], 'admin');
    }

    public function store(Request $request): void
    {
        [$payload, $errors] = $this->payload($request, null);
        if ($errors !== []) {
            $this->redirectWithErrors($request, $errors, '/admin/journal/new');
        }

        $payload['author_id'] = (int) $this->app->auth->user()['id'];
        $payload['created_at'] = date('Y-m-d H:i:s');
        $id = $this->app->posts->create($payload);
        $this->app->audit->log((int) $this->app->auth->user()['id'], 'published a field note', 'post', $id, ['title' => $payload['title']]);
        $this->app->session->flash('success', 'Journal entry saved.');
        Response::redirect('/admin/journal');
    }

    public function edit(Request $request, string $id): void
    {
        $post = $this->app->posts->find((int) $id);
        if ($post === null) {
            throw new HttpException(404, 'Journal entry not found.', 'Missing entry');
        }

        $this->view('admin/posts/form', [
            'post' => $post,
            'mode' => 'edit',
            'meta' => ['title' => 'Edit ' . $post['title'] . ' — Studio console'],
            'body_class' => 'page-admin',
        ], 'admin');
    }

    public function update(Request $request, string $id): void
    {
        $post = $this->app->posts->find((int) $id);
        if ($post === null) {
            throw new HttpException(404, 'Journal entry not found.', 'Missing entry');
        }

        [$payload, $errors] = $this->payload($request, (int) $post['id']);
        if ($errors !== []) {
            $this->redirectWithErrors($request, $errors, '/admin/journal/' . $post['id'] . '/edit');
        }

        $this->app->posts->update((int) $post['id'], $payload);
        $this->app->audit->log((int) $this->app->auth->user()['id'], 'updated a field note', 'post', (int) $post['id'], ['title' => $payload['title']]);
        $this->app->session->flash('success', 'Journal entry updated.');
        Response::redirect('/admin/journal');
    }

    public function destroy(Request $request, string $id): void
    {
        $post = $this->app->posts->find((int) $id);
        if ($post === null) {
            throw new HttpException(404, 'Journal entry not found.', 'Missing entry');
        }

        $this->app->posts->delete((int) $post['id']);
        $this->app->audit->log((int) $this->app->auth->user()['id'], 'removed a field note', 'post', (int) $post['id'], ['title' => $post['title']]);
        $this->app->session->flash('success', 'Journal entry removed.');
        Response::redirect('/admin/journal');
    }

    /** @return array{0: array<string, mixed>, 1: array<string, string>} */
    private function payload(Request $request, ?int $exceptId): array
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|min:2|max:180',
            'slug' => 'required|slug|max:190',
            'excerpt' => 'required|min:20|max:400',
            'body' => 'required|min:40|max:30000',
            'category' => 'required|min:2|max:50',
            'accent' => 'required|max:7',
            'status' => 'required|in:draft,published',
            'published_at' => 'required|date',
        ]);

        $errors = $validator->errors();
        if (! preg_match('/^#[0-9A-Fa-f]{6}$/', (string) $request->input('accent', ''))) {
            $errors['accent'] = 'Accent must be a six-digit hex colour.';
        }
        if ($this->app->posts->slugExists((string) $request->input('slug'), $exceptId)) {
            $errors['slug'] = 'That slug is already in use.';
        }

        if ($errors !== []) {
            return [[], $errors];
        }

        $body = (string) $request->input('body');

        return [[
            'slug' => (string) $request->input('slug'),
            'title' => (string) $request->input('title'),
            'excerpt' => (string) $request->input('excerpt'),
            'body' => $body,
            'category' => (string) $request->input('category'),
            'accent' => (string) $request->input('accent'),
            'read_minutes' => reading_time($body),
            'status' => (string) $request->input('status'),
            'featured' => $request->input('featured') === '1' ? 1 : 0,
            'published_at' => date('Y-m-d H:i:s', strtotime((string) $request->input('published_at'))),
        ], []];
    }
}