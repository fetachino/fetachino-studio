<?php
declare(strict_types=1);

$pageTitle = $meta['title'] ?? 'Studio console — FETACHINO';
$admin = $auth_user ?? null;
$path = $current_path ?? '/admin';
$nav = [
    ['/admin', 'Overview', '00'],
    ['/admin/products', 'Editions', '01'],
    ['/admin/orders', 'Orders', '02'],
    ['/admin/journal', 'Journal', '03'],
    ['/admin/subscribers', 'The list', '04'],
];
$active = static function (string $href) use ($path): bool {
    if ($href === '/admin') {
        return $path === '/admin';
    }
    return str_starts_with($path, $href);
};
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#0e0e0c">
    <link rel="icon" href="<?= asset('assets/favicon.svg') ?>" type="image/svg+xml">
    <link rel="preload" href="<?= asset('assets/fonts/instrument-serif.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= asset('assets/fonts/manrope.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
    <script src="<?= asset('assets/js/app.js') ?>" defer></script>
</head>
<body class="page-admin <?= e($body_class ?? '') ?>">
    <div class="admin-shell">
        <aside class="admin-sidebar" id="studio-navigation" data-admin-sidebar>
            <div class="admin-sidebar__brand">
                <a class="wordmark wordmark--light" href="/admin"><span class="wordmark__name">FETACHINO</span><span class="wordmark__reg">®</span></a>
                <span class="admin-sidebar__console">Studio console</span>
            </div>

            <nav class="admin-nav" aria-label="Studio console">
                <span class="admin-nav__label">Operations</span>
                <?php foreach ($nav as [$href, $label, $index]): ?>
                    <a class="admin-nav__link <?= $active($href) ? 'is-active' : '' ?>" href="<?= $href ?>">
                        <span class="admin-nav__index"><?= $index ?></span><span><?= $label ?></span>
                        <?php if ($href === '/admin/orders'): ?><span class="admin-nav__badge"><?= (int) app()->orders->count() ?></span><?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <div class="admin-sidebar__quick">
                <span class="admin-nav__label">Quick actions</span>
                <a href="/admin/products/new">+ New edition</a>
                <a href="/admin/journal/new">+ New field note</a>
            </div>

            <div class="admin-sidebar__foot">
                <div class="admin-user">
                    <span class="admin-user__avatar"><?= e(initials((string) ($admin['name'] ?? 'F'))) ?></span>
                    <div><strong><?= e($admin['name'] ?? 'Studio') ?></strong><span><?= e($admin['email'] ?? '') ?></span></div>
                </div>
                <div class="admin-sidebar__links">
                    <a href="/" target="_blank" rel="noopener">Storefront ↗</a>
                    <form action="/logout" method="post"><?= csrf_field() ?><button type="submit">Sign out</button></form>
                </div>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <button class="admin-menu-toggle" type="button" data-admin-menu aria-label="Open console navigation" aria-controls="studio-navigation" aria-expanded="false"><span></span><span></span></button>
                <div class="admin-topbar__crumb"><span>Console</span><i>/</i><strong><?= e(explode('—', $pageTitle)[0]) ?></strong></div>
                <div class="admin-topbar__right">
                    <span class="admin-topbar__date"><?= date('D, M j Y') ?></span>
                    <span class="admin-topbar__live"><i></i>Live</span>
                    <a class="admin-topbar__site" href="/" target="_blank" rel="noopener">View site ↗</a>
                </div>
            </header>

            <div class="toast-stack toast-stack--admin" aria-live="polite">
                <?php foreach (($flash_success ?? []) as $message): ?><div class="toast toast--success" data-toast><span class="toast__dot"></span><p><?= e($message) ?></p><button type="button" data-toast-close aria-label="Dismiss">×</button></div><?php endforeach; ?>
                <?php foreach (($flash_error ?? []) as $message): ?><div class="toast toast--error" data-toast><span class="toast__dot"></span><p><?= e($message) ?></p><button type="button" data-toast-close aria-label="Dismiss">×</button></div><?php endforeach; ?>
            </div>

            <main class="admin-content" id="main">
                <?= $content ?>
            </main>

            <footer class="admin-footer">
                <span>FETACHINO Studio console · v1.0</span>
                <span>PHP <?= PHP_VERSION ?> · SQLite</span>
            </footer>
        </div>
    </div>
</body>
</html>