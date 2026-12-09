<?php
declare(strict_types=1);
?>
<div class="admin-page-head admin-page-head--order">
    <div>
        <a class="admin-back" href="/admin/orders">← All orders</a>
        <h1>Order <em><?= e($order['number']) ?></em></h1>
        <p>Placed <?= format_date($order['created_at'], 'F j, Y \a\t H:i') ?> · <?= e($order['email']) ?></p>
    </div>
    <div class="admin-page-head__actions">
        <span class="status-pill status-pill--<?= e($order['status']) ?> status-pill--large"><?= e(ucfirst((string) $order['status'])) ?></span>
        <a class="button button--admin-ghost" href="/order/<?= e($order['public_token']) ?>" target="_blank" rel="noopener">Customer view ↗</a>
    </div>
</div>

<div class="admin-order-grid">
    <div class="admin-order-main">
        <section class="panel form-panel">
            <div class="form-panel__head"><span class="mono-label">Line items</span><span class="mono-label"><?= count($items) ?> editions</span></div>
            <div class="admin-order-items">
                <?php foreach ($items as $item): ?>
                    <div class="admin-order-item">
                        <span class="admin-order-item__qty"><?= (int) $item['quantity'] ?></span>
                        <div><strong><?= e($item['title']) ?></strong><span>Edition · signed &amp; numbered</span></div>
                        <span><?= money((int) $item['price_cents'] * (int) $item['quantity']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <dl class="admin-totals">
                <div><dt>Subtotal</dt><dd><?= money((int) $order['subtotal_cents']) ?></dd></div>
                <div><dt>Shipping</dt><dd><?= (int) $order['shipping_cents'] === 0 ? 'Complimentary' : money((int) $order['shipping_cents']) ?></dd></div>
                <div class="admin-totals__total"><dt>Total</dt><dd><?= money((int) $order['total_cents']) ?></dd></div>
            </dl>
        </section>

        <?php if (($order['notes'] ?? '') !== ''): ?>
            <section class="panel form-panel">
                <div class="form-panel__head"><span class="mono-label">Collector note</span></div>
                <p class="admin-order-note">“<?= e($order['notes']) ?>”</p>
            </section>
        <?php endif; ?>
    </div>

    <aside class="admin-order-side">
        <section class="panel form-panel">
            <div class="form-panel__head"><span class="mono-label">Update status</span></div>
            <form action="/admin/orders/<?= (int) $order['id'] ?>/status" method="post">
                <?= csrf_field() ?>
                <div class="field"><label for="status">Order status</label><select id="status" name="status"><?php foreach ($statuses as $status): ?><option value="<?= e($status) ?>" <?= $order['status'] === $status ? 'selected' : '' ?>><?= e(ucfirst($status)) ?></option><?php endforeach; ?></select></div>
                <button class="button button--admin button--wide" type="submit">Update order</button>
            </form>
        </section>

        <section class="panel form-panel">
            <div class="form-panel__head"><span class="mono-label">Ship to</span></div>
            <div class="admin-address">
                <strong><?= e($order['name']) ?></strong>
                <p><?= e($order['address_line1']) ?><?php if (($order['address_line2'] ?? '') !== ''): ?><br><?= e($order['address_line2']) ?><?php endif; ?><br><?= e($order['city']) ?>, <?= e($order['postal_code']) ?><br><?= e($order['country']) ?></p>
                <a href="mailto:<?= e($order['email']) ?>"><?= e($order['email']) ?></a>
            </div>
        </section>

        <section class="panel form-panel">
            <div class="form-panel__head"><span class="mono-label">Payment</span></div>
            <div class="admin-payment"><span>◈</span><div><strong>Demo payment</strong><p>No real charge was made. Status is managed manually.</p></div></div>
        </section>
    </aside>
</div>