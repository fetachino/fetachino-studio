<?php
declare(strict_types=1);

$paid = array_filter($orders, static fn (array $o): bool => in_array($o['status'], ['paid', 'shipped', 'fulfilled'], true));
$revenue = array_sum(array_map(static fn (array $o): int => (int) $o['total_cents'], $paid));
?>
<div class="admin-page-head">
    <div>
        <span class="mono-label">Commerce / <?= count($orders) ?> orders</span>
        <h1>Orders</h1>
        <p><?= count($paid) ?> paid · <?= money($revenue) ?> collected</p>
    </div>
    <div class="admin-page-head__actions"><a class="button button--admin-ghost" href="/admin/orders.csv">Export orders</a></div>
</div>

<?php if ($orders === []): ?>
    <div class="admin-empty"><span class="mono-label">Quiet</span><h2>No orders yet.</h2><p>The storefront is open and waiting for its first collector.</p><a class="button button--admin" href="/shop" target="_blank" rel="noopener">View storefront ↗</a></div>
<?php else: ?>
    <section class="panel panel--table">
        <div class="admin-table admin-table--orders">
            <div class="admin-table__head"><span>Order</span><span>Collector</span><span>Placed</span><span>Total</span><span>Status</span><span></span></div>
            <?php foreach ($orders as $order): ?>
                <a class="admin-table__row" href="/admin/orders/<?= (int) $order['id'] ?>">
                    <span class="admin-table__order"><strong><?= e($order['number']) ?></strong><span><?= e($order['email']) ?></span></span>
                    <span class="admin-customer"><span class="admin-customer__avatar"><?= e(initials((string) $order['name'])) ?></span><?= e($order['name']) ?></span>
                    <span class="admin-mono"><?= format_date($order['created_at'], 'M j, Y') ?></span>
                    <span class="admin-mono"><?= money((int) $order['total_cents']) ?></span>
                    <span><span class="status-pill status-pill--<?= e($order['status']) ?>"><?= e(ucfirst((string) $order['status'])) ?></span></span>
                    <span class="admin-table__arrow">↗</span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>