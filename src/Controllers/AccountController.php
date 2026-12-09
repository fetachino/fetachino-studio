<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;

final class AccountController extends Controller
{
    public function index(Request $request): void
    {
        $user = $this->app->auth->user();
        if ($user === null) {
            Response::redirect('/login');
        }

        $orders = $this->app->orders->forUser((int) $user['id'], (string) $user['email']);

        $this->view('account/index', [
            'user' => $user,
            'orders' => $orders,
            'orderItems' => $this->app->orders->itemsForOrders($orders),
            'meta' => [
                'title' => 'Your collection — FETACHINO',
                'description' => 'Your studio account, orders, and collector details.',
            ],
            'body_class' => 'page-account',
        ]);
    }

    public function updateProfile(Request $request): void
    {
        $user = $this->app->auth->user();
        if ($user === null) {
            Response::redirect('/login');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|min:2|max:120',
            'email' => 'required|email|max:190',
        ]);

        if ($validator->fails()) {
            $this->redirectWithErrors($request, $validator->errors(), '/account');
        }

        $errors = $this->app->auth->updateProfile(
            (int) $user['id'],
            (string) $request->input('name'),
            (string) $request->input('email'),
        );

        if ($errors !== []) {
            $this->redirectWithErrors($request, $errors, '/account');
        }

        $this->app->session->flash('success', 'Collector details updated.');
        Response::redirect('/account');
    }

    public function updatePassword(Request $request): void
    {
        $user = $this->app->auth->user();
        if ($user === null) {
            Response::redirect('/login');
        }

        $validator = Validator::make($request->all(), [
            'current_password' => 'required|min:1|max:200',
            'password' => 'required|min:10|max:200|confirmed',
        ]);

        if ($validator->fails()) {
            $this->redirectWithErrors($request, $validator->errors(), '/account');
        }

        if (! $this->app->auth->updatePassword(
            (int) $user['id'],
            (string) $request->raw('current_password'),
            (string) $request->raw('password'),
        )) {
            $this->redirectWithErrors($request, ['current_password' => 'Your current password is incorrect.'], '/account');
        }

        $this->app->session->regenerate();
        $this->app->session->flash('success', 'Password updated. Keep it somewhere safe.');
        Response::redirect('/account');
    }
}