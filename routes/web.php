<?php

declare(strict_types=1);

use App\Controllers\AccountController;
use App\Controllers\Admin\AdminDashboardController;
use App\Controllers\Admin\AdminOrderController;
use App\Controllers\Admin\AdminPostController;
use App\Controllers\Admin\AdminProductController;
use App\Controllers\Admin\AdminSubscriberController;
use App\Controllers\ApiController;
use App\Controllers\AuthController;
use App\Controllers\CartController;
use App\Controllers\CheckoutController;
use App\Controllers\HomeController;
use App\Controllers\JournalController;
use App\Controllers\NewsletterController;
use App\Controllers\ShopController;
use App\Controllers\StudioController;
use App\Controllers\SystemController;

$router->get('/', [HomeController::class, 'index']);
$router->get('/shop', [ShopController::class, 'index']);
$router->get('/shop/{slug}', [ShopController::class, 'show']);

$router->get('/cart', [CartController::class, 'index']);
$router->post('/cart/add', [CartController::class, 'add']);
$router->post('/cart/update', [CartController::class, 'update']);
$router->post('/cart/remove', [CartController::class, 'remove']);

$router->get('/checkout', [CheckoutController::class, 'index']);
$router->post('/checkout', [CheckoutController::class, 'store']);
$router->get('/order/{token}', [CheckoutController::class, 'confirmation']);

$router->get('/journal', [JournalController::class, 'index']);
$router->get('/journal/{slug}', [JournalController::class, 'show']);
$router->get('/studio', [StudioController::class, 'index']);
$router->post('/newsletter', [NewsletterController::class, 'store']);

$router->get('/login', [AuthController::class, 'loginForm'], ['guest']);
$router->post('/login', [AuthController::class, 'login'], ['guest']);
$router->get('/register', [AuthController::class, 'registerForm'], ['guest']);
$router->post('/register', [AuthController::class, 'register'], ['guest']);
$router->post('/logout', [AuthController::class, 'logout'], ['auth']);

$router->get('/account', [AccountController::class, 'index'], ['auth']);
$router->post('/account/profile', [AccountController::class, 'updateProfile'], ['auth']);
$router->post('/account/password', [AccountController::class, 'updatePassword'], ['auth']);

$router->get('/api/products', [ApiController::class, 'products']);
$router->get('/api/journal', [ApiController::class, 'journal']);
$router->get('/api/cart', [ApiController::class, 'cart']);
$router->get('/api/stats', [ApiController::class, 'stats']);

$router->get('/sitemap.xml', [SystemController::class, 'sitemap']);
$router->get('/feed.xml', [SystemController::class, 'feed']);
$router->get('/robots.txt', [SystemController::class, 'robots']);
$router->get('/health', [SystemController::class, 'health']);

$router->get('/admin', [AdminDashboardController::class, 'index'], ['admin']);

$router->get('/admin/products', [AdminProductController::class, 'index'], ['admin']);
$router->get('/admin/products/new', [AdminProductController::class, 'create'], ['admin']);
$router->post('/admin/products', [AdminProductController::class, 'store'], ['admin']);
$router->get('/admin/products/{id}/edit', [AdminProductController::class, 'edit'], ['admin']);
$router->post('/admin/products/{id}', [AdminProductController::class, 'update'], ['admin']);
$router->post('/admin/products/{id}/delete', [AdminProductController::class, 'destroy'], ['admin']);

$router->get('/admin/orders', [AdminOrderController::class, 'index'], ['admin']);
$router->get('/admin/orders.csv', [AdminOrderController::class, 'export'], ['admin']);
$router->get('/admin/orders/{id}', [AdminOrderController::class, 'show'], ['admin']);
$router->post('/admin/orders/{id}/status', [AdminOrderController::class, 'updateStatus'], ['admin']);

$router->get('/admin/journal', [AdminPostController::class, 'index'], ['admin']);
$router->get('/admin/journal/new', [AdminPostController::class, 'create'], ['admin']);
$router->post('/admin/journal', [AdminPostController::class, 'store'], ['admin']);
$router->get('/admin/journal/{id}/edit', [AdminPostController::class, 'edit'], ['admin']);
$router->post('/admin/journal/{id}', [AdminPostController::class, 'update'], ['admin']);
$router->post('/admin/journal/{id}/delete', [AdminPostController::class, 'destroy'], ['admin']);

$router->get('/admin/subscribers', [AdminSubscriberController::class, 'index'], ['admin']);
$router->get('/admin/subscribers.csv', [AdminSubscriberController::class, 'export'], ['admin']);