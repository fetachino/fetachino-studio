<?php
declare(strict_types=1);

$orderCount = count($orders);
$spent = 0;
$editionsHeld = 0;
foreach ($orders as $order) {
    if (in_array($order['status'], ['paid', 'shipped', 'fulfilled'], true)) {
        $spent += (int) $order['total_cents'];
    }
    foreach (($orderItems[(int) $order['id']] ?? []) as $line) {
        $editionsHeld += (int) $line['quantity'];
    }
}
$statusLabels = ['paid' => 'Confirmed', 'pending' => 'Pending', 'shipped' => 'Shipped', 'fulfilled' => 'Delivered', 'cancelled' => 'Cancelled'];
?>
<section class="account-page">
    <header class="account-head">
        <div>
            <span class="mono-label">Collector file / <?= str_pad((string) $user['id'], 4, '0', STR_PAD_LEFT) ?></span>
            <h1>Your collection,<br><em><?= e(explode(' ', (string) $user['name'])[0]) ?>.</em></h1>
        </div>
        <div class="account-head__meta">
            <span>Member since <?= format_date($user['created_at'], 'F Y') ?></span>
            <form action="/logout" method="post"><?= csrf_field() ?><button type="submit" class="text-link">Sign out</button></form>
        </div>
    </header>

    <div class="account-stats">
        <div><span class="mono-label">Orders</span><strong><?= str_pad((string) $orderCount, 2, '0', STR_PAD_LEFT) ?></strong></div>
        <div><span class="mono-label">Editions held</span><strong><?= str_pad((string) $editionsHeld, 2, '0', STR_PAD_LEFT) ?></strong></div>
        <div><span class="mono-label">Collected</span><strong><?= money($spent) ?></strong></div>
        <div><span class="mono-label">Status</span><strong class="account-stats__status"><i></i>In good standing</strong></div>
    </div>

    <div class="account-layout">
        <div class="account-main">
            <div class="account-section-head">
                <div><span class="mono-label">01 / Orders</span><h2>Your editions</h2></div>
                <a class="text-link" href="/shop">Collect another</a>
            </div>

            <?php if ($orders === []): ?>
                <div class="account-empty">
                    <span class="account-empty__mark">∅</span>
                    <div><h3>No editions yet.</h3><p>The current chapter is open. Find a work that belongs in your space.</p><a class="button button--dark" href="/shop">Browse editions</a></div>
                </div>
            <?php else: ?>
                <div class="account-orders">
                    <?php foreach ($orders as $order): ?>
                        <article class="account-order">
                            <div class="account-order__head">
                                <div><span class="mono-label">Order <?= e($order['number']) ?></span><span><?= format_date($order['created_at'], 'M j, Y') ?></span></div>
                                <span class="status-pill status-pill--<?= e($order['status']) ?>"><?= e($statusLabels[$order['status']] ?? ucfirst((string) $order['status'])) ?></span>
                            </div>
                            <div class="account-order__body">
                                <div class="account-order__items">
                                    <?php foreach (($orderItems[(int) $order['id']] ?? []) as $line): ?>
                                        <div class="account-order__item"><span><?= (int) $line['quantity'] ?>×</span><strong><?= e($line['title']) ?></strong><span><?= money((int) $line['price_cents'] * (int) $line['quantity']) ?></span></div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="account-order__foot">
                                    <span>Total <strong><?= money((int) $order['total_cents']) ?></strong></span>
                                    <a class="text-link" href="/order/<?= e($order['public_token']) ?>">View order <span aria-hidden="true">↗</span></a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="account-section-head account-section-head--spaced" id="profile">
                <div><span class="mono-label">02 / Details</span><h2>Collector information</h2></div>
            </div>

            <div class="account-forms">
                <form class="account-form" action="/account/profile" method="post">
                    <?= csrf_field() ?>
                    <div class="field"><label for="name">Name</label><input id="name" type="text" name="name" value="<?= e(old('name', (string) $user['name'])) ?>" autocomplete="name" required><?php if (isset($errors['name'])): ?><p class="field-error"><?= e($errors['name']) ?></p><?php endif; ?></div>
                    <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="<?= e(old('email', (string) $user['email'])) ?>" autocomplete="email" required><?php if (isset($errors['email'])): ?><p class="field-error"><?= e($errors['email']) ?></p><?php endif; ?></div>
                    <button class="button button--dark" type="submit">Save details</button>
                </form>

                <form class="account-form" action="/account/password" method="post">
                    <?= csrf_field() ?>
                    <div class="field"><label for="current_password">Current password</label><input id="current_password" type="password" name="current_password" autocomplete="current-password" required><?php if (isset($errors['current_password'])): ?><p class="field-error"><?= e($errors['current_password']) ?></p><?php endif; ?></div>
                    <div class="field"><label for="password">New password</label><input id="password" type="password" name="password" autocomplete="new-password" minlength="10" required><p class="field-hint">At least 10 characters.</p><?php if (isset($errors['password'])): ?><p class="field-error"><?= e($errors['password']) ?></p><?php endif; ?></div>
                    <div class="field"><label for="password_confirmation">Confirm new password</label><input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required></div>
                    <button class="button button--outline" type="submit">Update password</button>
                </form>
            </div>
        </div>

        <aside class="account-aside">
            <div class="account-card account-card--acid">
                <span class="mono-label">Collector note</span>
                <p>Editions are released in chapters. When a chapter closes, the plates are retired and the archive remains.</p>
                <a href="/journal/the-edition-is-a-promise">Read the note <span aria-hidden="true">↗</span></a>
            </div>
            <div class="account-card">
                <span class="mono-label">Need a hand?</span>
                <p>Questions about framing, shipping, or a specific edition? The studio answers every note.</p>
                <a class="text-link" href="mailto:studio@fetachino.com">studio@fetachino.com</a>
            </div>
            <div class="account-card account-card--dark">
                <span class="mono-label mono-label--light">Your token</span>
                <p>Signed in as</p>
                <strong><?= e($user['email']) ?></strong>
                <span class="account-card__role"><?= $user['role'] === 'admin' ? 'Studio admin' : 'Collector' ?></span>
                <?php if ($user['role'] === 'admin'): ?><a class="text-link text-link--light" href="/admin">Open studio console ↗</a><?php endif; ?>
            </div>
        </aside>
    </div>
</section>