<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;

final class NewsletterController extends Controller
{
    public function store(Request $request): void
    {
        if (trim((string) $request->input('website', '')) !== '') {
            Response::redirect('/');
        }

        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:190',
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                $this->json(['ok' => false, 'message' => $validator->errors()['email'] ?? 'Enter a valid email.'], 422);
            }
            $this->redirectWithErrors($request, $validator->errors(), '/');
        }

        $email = mb_strtolower((string) $request->input('email'));
        if ($this->app->subscribers->exists($email)) {
            $message = 'You are already on the studio list.';
        } else {
            $this->app->subscribers->add($email);
            $message = 'You are on the list. The next dispatch will find you.';
        }

        if ($request->wantsJson()) {
            $this->json(['ok' => true, 'message' => $message]);
        }

        $this->app->session->flash('success', $message);
        Response::back();
    }
}