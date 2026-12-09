<?php
declare(strict_types=1);

$accountError = $errors['email'] ?? $errors['password'] ?? null;
?>
<header class="auth-card__head">
    <span class="mono-label">01 / Sign in</span>
    <h1>Welcome<br><em>back.</em></h1>
    <p>Access your collection, order history, and collector details.</p>
</header>

<?php if ($accountError !== null): ?>
    <div class="form-alert" role="alert"><strong>Could not sign in.</strong> <?= e($accountError) ?></div>
<?php endif; ?>

<form class="auth-form" action="/login" method="post" novalidate>
    <?= csrf_field() ?>
    <div class="field">
        <label for="email">Email address</label>
        <input id="email" type="email" name="email" value="<?= e(old('email')) ?>" autocomplete="email" placeholder="you@somewhere.com" required autofocus>
    </div>
    <div class="field">
        <div class="field__label-row"><label for="password">Password</label><span class="field__hint-link">Minimum 10 characters</span></div>
        <div class="password-wrap">
            <input id="password" type="password" name="password" autocomplete="current-password" placeholder="••••••••••" required>
            <button type="button" class="password-toggle" data-password-toggle aria-label="Show password">Show</button>
        </div>
    </div>
    <button class="button button--dark button--wide" type="submit">Enter the studio <span aria-hidden="true">↗</span></button>
</form>

<div class="auth-divider"><span>New to the studio?</span></div>
<a class="button button--outline button--wide" href="/register">Create an account</a>

<details class="demo-access">
    <summary>Demo access <span>+</span></summary>
    <div class="demo-access__body">
        <p><strong>Studio console</strong><br><code>studio@fetachino.com</code> / <code>atelier-2026</code></p>
        <p><strong>Collector account</strong><br><code>collector@fetachino.com</code> / <code>collector-2026</code></p>
        <p class="demo-access__note">These are seeded demo credentials. Change them before any real deployment.</p>
    </div>
</details>