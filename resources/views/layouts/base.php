<?php

declare(strict_types=1);

$pageTitle = $meta['title'] ?? 'FETACHINO — Digital objects for the physical world';
$pageDescription = $meta['description'] ?? 'An independent design practice exploring code, image, and object.';
$ogImage = absolute_url($meta['image'] ?? '/assets/art/chromatic-drift.svg');
$canonical = absolute_url($current_path ?? '/');
$bodyClass = $body_class ?? '';
$user = $auth_user ?? null;
$cartCount = $cart_count ?? 0;
?>
<!doctype html>
<html lang="en" data-type="product">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="page-type" content="product">
    <meta name="site-kind" content="other">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <meta name="theme-color" content="#f1ece1">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:type" content="<?= e($meta['type'] ?? 'website') ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="<?= asset('assets/favicon.svg') ?>" type="image/svg+xml">
    <link rel="preload" href="<?= asset('assets/fonts/instrument-serif.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= asset('assets/fonts/manrope.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
    <script src="<?= asset('assets/js/app.js') ?>" defer></script>
</head>
<body class="<?= e($bodyClass) ?>" data-page="<?= e($current_path ?? '/') ?>">
    <a class="skip-link" href="#main">Skip to content</a>

    <div class="announcement">
        <div class="announcement__track">
            <span>Complimentary shipping over $250</span><span class="announcement__dot">●</span>
            <span>Chapter 01 · six editions, now live</span><span class="announcement__dot">●</span>
            <span>Each print numbered and sealed by the studio</span><span class="announcement__dot">●</span>
        </div>
        <span class="announcement__edition">Index / 001</span>
    </div>

    <header class="site-header" data-header>
        <a class="wordmark" href="/" aria-label="FETACHINO home">
            <span class="wordmark__name">FETACHINO</span><span class="wordmark__reg">®</span>
            <span class="wordmark__sub">Studio for digital objects</span>
        </a>

        <nav class="primary-nav" aria-label="Primary">
            <a class="nav-link <?= active_path('/shop') ?>" href="/shop"><span class="nav-link__index">01</span>Editions</a>
            <a class="nav-link <?= active_path('/journal') ?>" href="/journal"><span class="nav-link__index">02</span>Journal</a>
            <a class="nav-link <?= active_path('/studio') ?>" href="/studio"><span class="nav-link__index">03</span>Studio</a>
            <a class="nav-link <?= active_path('/account') ?>" href="<?= $user ? '/account' : '/login' ?>"><span class="nav-link__index">04</span><?= $user ? 'Account' : 'Sign in' ?></a>
        </nav>

        <div class="header-actions">
            <a class="header-icon" href="/shop?q=" aria-label="Search editions">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5"/></svg>
            </a>
            <a class="bag-link" href="/cart" data-cart-open aria-label="Open bag, <?= (int) $cartCount ?> items">
                <span class="bag-link__label">Bag</span>
                <span class="bag-link__count" data-cart-count><?= str_pad((string) (int) $cartCount, 2, '0', STR_PAD_LEFT) ?></span>
            </a>
            <button class="menu-toggle" type="button" data-menu-open aria-expanded="false" aria-controls="mobile-menu">
                <span></span><span></span><span class="sr-only">Open menu</span>
            </button>
        </div>
    </header>

    <div class="mobile-menu" id="mobile-menu" data-mobile-menu aria-hidden="true">
        <div class="mobile-menu__head">
            <span class="mono-label">FETACHINO / MENU</span>
            <button class="menu-close" type="button" data-menu-close aria-label="Close menu">Close</button>
        </div>
        <nav class="mobile-menu__nav" aria-label="Mobile">
            <a href="/shop"><span>01</span>Editions</a>
            <a href="/journal"><span>02</span>Journal</a>
            <a href="/studio"><span>03</span>Studio</a>
            <a href="<?= $user ? '/account' : '/login' ?>"><span>04</span><?= $user ? 'Account' : 'Sign in' ?></a>
            <a href="/cart"><span>05</span>Bag (<?= (int) $cartCount ?>)</a>
        </nav>
        <div class="mobile-menu__foot">
            <p>An independent design practice working between code, image, and object.</p>
            <a href="mailto:studio@fetachino.com">studio@fetachino.com</a>
        </div>
    </div>

    <div class="drawer-overlay" data-drawer-overlay hidden></div>
    <aside class="cart-drawer" data-cart-drawer aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="cart-drawer-title">
        <div class="cart-drawer__head">
            <div>
                <span class="mono-label">Your selection</span>
                <h2 id="cart-drawer-title">The bag <span data-cart-count-label>(<?= (int) $cartCount ?>)</span></h2>
            </div>
            <button class="icon-button" type="button" data-cart-close aria-label="Close bag">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5l14 14M19 5 5 19"/></svg>
            </button>
        </div>
        <div class="cart-drawer__body" data-cart-body>
            <p class="cart-drawer__loading">Opening your bag…</p>
        </div>
        <div class="cart-drawer__foot">
            <div class="cart-drawer__subtotal"><span>Subtotal</span><strong data-cart-subtotal>···</strong></div>
            <p class="cart-drawer__note">Taxes are included. Shipping is calculated at checkout. Editions ship flat, insured, and tracked.</p>
            <a class="button button--dark button--wide" href="/checkout">Continue to checkout</a>
            <a class="text-link text-link--center" href="/cart">Review the full bag</a>
        </div>
    </aside>

    <div class="toast-stack" aria-live="polite" aria-atomic="false">
        <?php foreach (($flash_success ?? []) as $message): ?>
            <div class="toast toast--success" data-toast><span class="toast__dot"></span><p><?= e($message) ?></p><button type="button" data-toast-close aria-label="Dismiss">×</button></div>
        <?php endforeach; ?>
        <?php foreach (($flash_error ?? []) as $message): ?>
            <div class="toast toast--error" data-toast><span class="toast__dot"></span><p><?= e($message) ?></p><button type="button" data-toast-close aria-label="Dismiss">×</button></div>
        <?php endforeach; ?>
        <?php foreach (($flash_info ?? []) as $message): ?>
            <div class="toast toast--info" data-toast><span class="toast__dot"></span><p><?= e($message) ?></p><button type="button" data-toast-close aria-label="Dismiss">×</button></div>
        <?php endforeach; ?>
    </div>

    <main id="main" tabindex="-1">
        <?= $content ?>
    </main>

    <footer class="site-footer">
        <div class="footer-newsletter">
            <div class="footer-newsletter__copy">
                <span class="mono-label mono-label--light">A slower dispatch</span>
                <h2>Field notes,<br><em>occasionally.</em></h2>
            </div>
            <form class="newsletter-form" action="/newsletter" method="post" data-newsletter-form>
                <?= csrf_field() ?>
                <label class="sr-only" for="newsletter-email">Email address</label>
                <div class="newsletter-form__row">
                    <input id="newsletter-email" type="email" name="email" placeholder="you@somewhere.com" autocomplete="email" required>
                    <button type="submit">Join the list <span aria-hidden="true">↗</span></button>
                </div>
                <label class="honeypot" aria-hidden="true">Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                <p class="newsletter-form__note">New editions, process notes, and the occasional studio fragment. No noise.</p>
            </form>
        </div>

        <div class="footer-grid">
            <div class="footer-brand">
                <a class="wordmark wordmark--footer" href="/"><span class="wordmark__name">FETACHINO</span><span class="wordmark__reg">®</span></a>
                <p>An independent design practice exploring the seam between code, image, and object.</p>
                <a class="text-link text-link--light" href="mailto:studio@fetachino.com">studio@fetachino.com</a>
            </div>
            <div class="footer-col">
                <span class="mono-label mono-label--light">Explore</span>
                <a href="/shop">Editions</a>
                <a href="/journal">Journal</a>
                <a href="/studio">Studio</a>
                <a href="/account">Account</a>
            </div>
            <div class="footer-col">
                <span class="mono-label mono-label--light">Practical</span>
                <a href="/shop">Shipping &amp; returns</a>
                <a href="/studio">About the editions</a>
                <a href="/feed.xml">RSS feed</a>
                <a href="https://github.com/fetachino" target="_blank" rel="noopener">GitHub ↗</a>
            </div>
            <div class="footer-col footer-col--time">
                <span class="mono-label mono-label--light">Studio time</span>
                <span class="footer-clock" data-studio-clock>--:--</span>
                <span class="footer-date" data-studio-date>--</span>
                <span class="footer-status"><i></i>Open for notes</span>
            </div>
        </div>

        <div class="footer-bottom">
            <span>© <?= date('Y') ?> FETACHINO Studio. All editions reserved.</span>
            <span>PHP 8.4 · SQLite · Vanilla JS</span>
            <div class="footer-bottom__links"><a href="/sitemap.xml">Sitemap</a><a href="/health">Status</a></div>
        </div>
        <p class="footer-credit">Photographs, cropped and toned: <a href="https://commons.wikimedia.org/wiki/File:Scattered_white_paper_(Unsplash).jpg" target="_blank" rel="noopener">Brandi Redd</a> (<a href="https://creativecommons.org/publicdomain/zero/1.0/" target="_blank" rel="noopener">CC0</a>), <a href="https://commons.wikimedia.org/wiki/File:Close-up_of_stacked_books._(51539890528).jpg" target="_blank" rel="noopener">Nenad Stojkovic</a> (<a href="https://creativecommons.org/licenses/by/2.0/" target="_blank" rel="noopener">CC BY 2.0</a>), <span>Dietmar Rabich</span> (<a href="https://commons.wikimedia.org/wiki/File:Spiralbinder%C3%BCcken_--_2022_--_9722.jpg" target="_blank" rel="noopener">binding</a>, <a href="https://commons.wikimedia.org/wiki/File:Papierkanten_--_2020_--_9535.jpg" target="_blank" rel="noopener">hero</a>; <a href="https://creativecommons.org/licenses/by-sa/4.0/" target="_blank" rel="noopener">CC BY-SA 4.0</a>).</p>
    </footer>
</body>
</html>