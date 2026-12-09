<?php
declare(strict_types=1);
?>
<header class="auth-card__head">
    <span class="mono-label">01 / Create account</span>
    <h1>Join the<br><em>studio.</em></h1>
    <p>Keep your editions, addresses, and order history in one quiet place.</p>
</header>

<?php if ($errors !== []): ?>
    <div class="form-alert" role="alert"><strong>One or two details need attention.</strong> Check the fields below.</div>
<?php endif; ?>

<form class="auth-form" action="/register" method="post" novalidate>
    <?= csrf_field() ?>
    <div class="field">
        <label for="name">Your name</label>
        <input id="name" type="text" name="name" value="<?= e(old('name')) ?>" autocomplete="name" placeholder="Full name" required autofocus>
        <?php if (isset($errors['name'])): ?><p class="field-error"><?= e($errors['name']) ?></p><?php endif; ?>
    </div>
    <div class="field">
        <label for="email">Email address</label>
        <input id="email" type="email" name="email" value="<?= e(old('email')) ?>" autocomplete="email" placeholder="you@somewhere.com" required>
        <?php if (isset($errors['email'])): ?><p class="field-error"><?= e($errors['email']) ?></p><?php endif; ?>
    </div>
    <div class="field">
        <label for="password">Password</label>
        <div class="password-wrap">
            <input id="password" type="password" name="password" autocomplete="new-password" placeholder="At least 10 characters" minlength="10" required>
            <button type="button" class="password-toggle" data-password-toggle aria-label="Show password">Show</button>
        </div>
        <?php if (isset($errors['password'])): ?><p class="field-error"><?= e($errors['password']) ?></p><?php endif; ?>
    </div>
    <div class="field">
        <label for="password_confirmation">Confirm password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" placeholder="One more time" required>
    </div>
    <label class="checkbox">
        <input type="checkbox" name="terms" value="1" <?= old('terms') === '1' ? 'checked' : '' ?> required>
        <span>I agree to the studio's terms and privacy note.</span>
    </label>
    <?php if (isset($errors['terms'])): ?><p class="field-error"><?= e($errors['terms']) ?></p><?php endif; ?>
    <button class="button button--dark button--wide" type="submit">Open my account <span aria-hidden="true">↗</span></button>
</form>

<div class="auth-divider"><span>Already collecting?</span></div>
<a class="button button--outline button--wide" href="/login">Sign in</a>