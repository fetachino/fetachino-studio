<?php
declare(strict_types=1);

$pageTitle = $meta['title'] ?? 'FETACHINO Studio';
$pageDescription = $meta['description'] ?? 'Enter the FETACHINO studio.';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#0e0e0c">
    <link rel="icon" href="<?= asset('assets/favicon.svg') ?>" type="image/svg+xml">
    <link rel="preload" href="<?= asset('assets/fonts/instrument-serif.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= asset('assets/fonts/manrope.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
    <script src="<?= asset('assets/js/app.js') ?>" defer></script>
</head>
<body class="page-auth <?= e($body_class ?? '') ?>">
    <div class="auth-shell">
        <aside class="auth-visual">
            <div class="auth-visual__top">
                <a class="wordmark wordmark--light" href="/"><span class="wordmark__name">FETACHINO</span><span class="wordmark__reg">®</span></a>
                <span class="mono-label mono-label--light">Collector access</span>
            </div>
            <div class="auth-visual__art" aria-hidden="true">
                <img src="<?= asset('assets/art/chromatic-drift.svg') ?>" alt="">
                <span class="auth-visual__frame"></span>
            </div>
            <blockquote class="auth-visual__quote">
                <p>“The edition is a small argument for the value of an ending.”</p>
                <cite>— Field note 01, The edition is a promise</cite>
            </blockquote>
            <div class="auth-visual__foot">
                <span>Studio for digital objects</span>
                <span>EST. 2026</span>
            </div>
        </aside>

        <main class="auth-main" id="main">
            <div class="auth-main__top">
                <a class="text-link" href="/">← Back to the studio</a>
                <span class="mono-label">Secure area</span>
            </div>

            <div class="auth-card">
                <?= $content ?>
            </div>

            <div class="auth-main__foot">
                <span>© <?= date('Y') ?> FETACHINO</span>
                <div><a href="/shop">Editions</a><a href="/journal">Journal</a><a href="/studio">Studio</a></div>
            </div>
        </main>
    </div>

    <div class="toast-stack" aria-live="polite">
        <?php foreach (($flash_success ?? []) as $message): ?><div class="toast toast--success" data-toast><span class="toast__dot"></span><p><?= e($message) ?></p><button type="button" data-toast-close aria-label="Dismiss">×</button></div><?php endforeach; ?>
        <?php foreach (($flash_error ?? []) as $message): ?><div class="toast toast--error" data-toast><span class="toast__dot"></span><p><?= e($message) ?></p><button type="button" data-toast-close aria-label="Dismiss">×</button></div><?php endforeach; ?>
    </div>
</body>
</html>