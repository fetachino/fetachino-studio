<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;

final class AuthController extends Controller
{
    public function loginForm(Request $request): void
    {
        $this->view('auth/login', [
            'meta' => ['title' => 'Sign in — FETACHINO Studio', 'description' => 'Sign in to your FETACHINO account.'],
            'body_class' => 'page-auth',
        ], 'auth');
    }

    public function login(Request $request): void
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:190',
            'password' => 'required|min:1|max:200',
        ]);

        if ($validator->fails()) {
            $this->redirectWithErrors($request, $validator->errors(), '/login');
        }

        $email = (string) $request->input('email', '');
        if (! $this->app->auth->attempt($email, (string) $request->raw('password', ''), $request->ip())) {
            $this->redirectWithErrors($request, ['email' => $this->app->auth->lastError], '/login');
        }

        $this->app->session->flash('success', 'Welcome back to the studio.');
        Response::redirect($this->app->auth->intended($this->app->auth->isAdmin() ? '/admin' : '/account'));
    }

    public function registerForm(Request $request): void
    {
        $this->view('auth/register', [
            'meta' => ['title' => 'Join the studio — FETACHINO', 'description' => 'Create an account to follow editions and keep your collection in one place.'],
            'body_class' => 'page-auth',
        ], 'auth');
    }

    public function register(Request $request): void
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:2|max:120',
            'email' => 'required|email|max:190',
            'password' => 'required|min:10|max:200|confirmed',
            'terms' => 'required|in:1',
        ]);

        if ($validator->fails()) {
            $this->redirectWithErrors($request, $validator->errors(), '/register');
        }

        $errors = $this->app->auth->register([
            'name' => (string) $request->input('name'),
            'email' => (string) $request->input('email'),
            'password' => (string) $request->raw('password'),
        ]);

        if ($errors !== []) {
            $this->redirectWithErrors($request, $errors, '/register');
        }

        $this->app->session->flash('success', 'Your studio account is open. Welcome.');
        Response::redirect('/account');
    }

    public function logout(Request $request): void
    {
        $this->app->auth->logout();
        Response::redirect('/');
    }
}