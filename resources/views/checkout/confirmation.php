<?php
declare(strict_types=1);

$statusLabels = ['paid' => 'Payment received', 'pending' => 'Awaiting payment', 'shipped' => 'On its way', 'fulfilled' => 'Delivered', 'cancelled' => 'Cancelled'];
$statusLabel = $statusLabels[$order['status']] ?? ucfirst((string) $order['status']);
?>
<section class="confirmation-page">
    <div class="confirmation-hero">
        <div class="confirmation-hero__mark" aria-hidden="true"><span>✓</span></div>
        <span class="mono-label">Order confirmed / <?= e($order['number']) ?></span>
        <h1>Thank you,<br><em><?= e(explode(' ', (string) $order['name'])[0]) ?>.</em></h1>
        <p>Your edition is now in the studio queue. We will prepare it by hand and send tracking details to <strong><?= e($order['email']) ?></strong>.</p>
        <div class="confirmation-hero__status"><i></i><?= e($statusLabel) ?> · <?= format_date($order['created_at'], 'F j, Y') ?></div>
    </div>

    <div class="confirmation-layout">
        <div class="confirmation-order">
            <div class="confirmation-order__head">
                <h2>Your order</h2>
                <span class="mono-label"><?= count($items) ?> edition<?= count($items) === 1 ? '' : 's' ?></span>
            </div>
            <div class="confirmation-items">
                <?php foreach ($items as $item): ?>
                    <div class="confirmation-item">
                        <span class="confirmation-item__qty"><?= (int) $item['quantity'] ?>×</span>
                        <div><strong><?= e($item['title']) ?></strong><span>Edition · signed &amp; numbered</span></div>
                        <span><?= money((int) $item['price_cents'] * (int) $item['quantity']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <dl class="confirmation-totals">
                <div><dt>Subtotal</dt><dd><?= money((int) $order['subtotal_cents']) ?></dd></div>
                <div><dt>Shipping</dt><dd><?= (int) $order['shipping_cents'] === 0 ? 'Complimentary' : money((int) $order['shipping_cents']) ?></dd></div>
                <div class="confirmation-totals__total"><dt>Total</dt><dd><?= money((int) $order['total_cents']) ?></dd></div>
            </dl>
        </div>

        <aside class="confirmation-aside">
            <div class="confirmation-card">
                <span class="mono-label">Shipping to</span>
                <p><strong><?= e($order['name']) ?></strong><br><?= e($order['address_line1']) ?><?php if (($order['address_line2'] ?? '') !== ''): ?><br><?= e($order['address_line2']) ?><?php endif; ?><br><?= e($order['city']) ?>, <?= e($order['postal_code']) ?><br><?= e($order['country']) ?></p>
            </div>
            <div class="confirmation-card confirmation-card--acid">
                <span class="mono-label">Keep this link</span>
                <p>Your order lives at a private address. Save it to return to your confirmation at any time.</p>
                <code><?= e(absolute_url('/order/' . $order['public_token'])) ?></code>
            </div>
            <div class="confirmation-timeline">
                <span class="mono-label">What happens next</span>
                <ol>
                    <li class="is-done"><span>01</span><p><strong>Order received</strong>Just now</p></li>
                    <li><span>02</span><p><strong>Prepared by hand</strong>Within 3–5 working days</p></li>
                    <li><span>03</span><p><strong>On its way</strong>Tracking sent by email</p></li>
                </ol>
            </div>
        </aside>
    </div>

    <div class="confirmation-actions">
        <a class="button button--dark" href="/shop">Continue collecting <span aria-hidden="true">↗</span></a>
        <?php if ($auth_user): ?><a class="text-link" href="/account">View your collection</a><?php else: ?><a class="text-link" href="/register">Open an account</a><?php endif; ?>
    </div>
</section>