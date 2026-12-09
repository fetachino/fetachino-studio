<?php
declare(strict_types=1);

$hour = (int) date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
$firstName = explode(' ', (string) ($auth_user['name'] ?? 'Studio'))[0];

$chartW = 760;
$chartH = 244;
$padL = 18; $padR = 18; $padT = 24; $padB = 34;
$plotW = $chartW - $padL - $padR;
$plotH = $chartH - $padT - $padB;
$count = max(1, count($series));
$step = $count > 1 ? $plotW / ($count - 1) : $plotW;
$points = [];
foreach ($series as $i => $point) {
    $x = $padL + ($i * $step);
    $y = $padT + $plotH - (($point['revenue'] / $peak) * $plotH);
    $points[] = ['x' => round($x, 1), 'y' => round($y, 1), 'data' => $point];
}
$linePath = '';
foreach ($points as $i => $p) { $linePath .= ($i === 0 ? 'M' : 'L') . $p['x'] . ',' . $p['y'] . ' '; }
$areaPath = 'M' . $padL . ',' . ($padT + $plotH) . ' ' . str_replace(['M', 'L'], ['M', 'L'], $linePath) . 'L' . ($padL + $plotW) . ',' . ($padT + $plotH) . ' Z';
$periodRevenue = array_sum(array_column($series, 'revenue'));
$periodOrders = array_sum(array_column($series, 'orders'));
$statusTotal = max(1, array_sum($statusCounts));
?>
<div class="admin-page-head">
    <div>
        <span class="mono-label">Overview / <?= date('Y') ?></span>
        <h1><?= $greeting ?>, <em><?= e($firstName) ?>.</em></h1>
        <p>Here is how the studio is moving. <span class="admin-head-note">Last 14 days</span></p>
    </div>
    <div class="admin-page-head__actions">
        <a class="button button--admin-ghost" href="/admin/products/new">+ New edition</a>
        <a class="button button--admin" href="/admin/journal/new">Write a note <span aria-hidden="true">↗</span></a>
    </div>
</div>

<div class="metric-grid">
    <article class="metric-card metric-card--primary">
        <div class="metric-card__top"><span>Total revenue</span><span class="metric-card__tag">All time</span></div>
        <strong><?= money($metrics['revenue']) ?></strong>
        <div class="metric-card__foot"><span class="metric-up">↗</span><p><?= money($metrics['month']) ?> this month</p></div>
        <span class="metric-card__spark" aria-hidden="true"></span>
    </article>
    <article class="metric-card">
        <div class="metric-card__top"><span>Orders</span><span class="metric-card__tag">Lifetime</span></div>
        <strong><?= str_pad((string) $metrics['orders'], 2, '0', STR_PAD_LEFT) ?></strong>
        <div class="metric-card__foot"><span class="metric-dot"></span><p><?= $periodOrders ?> in the last 14 days</p></div>
    </article>
    <article class="metric-card">
        <div class="metric-card__top"><span>Average order</span><span class="metric-card__tag">Paid</span></div>
        <strong><?= money($metrics['average']) ?></strong>
        <div class="metric-card__foot"><span class="metric-dot"></span><p>Across <?= (int) $metrics['orders'] ?> orders</p></div>
    </article>
    <article class="metric-card">
        <div class="metric-card__top"><span>The list</span><span class="metric-card__tag">Studio dispatch</span></div>
        <strong><?= str_pad((string) $metrics['subscribers'], 2, '0', STR_PAD_LEFT) ?></strong>
        <div class="metric-card__foot"><span class="metric-dot"></span><p>A slower dispatch, sent occasionally</p></div>
    </article>
</div>

<div class="admin-grid admin-grid--top">
    <section class="panel panel--chart">
        <div class="panel__head">
            <div><span class="mono-label">Revenue / 14 days</span><h2><?= money($periodRevenue) ?></h2></div>
            <div class="chart-legend"><span><i></i>Paid revenue</span><span class="chart-legend__muted"><?= $periodOrders ?> orders</span></div>
        </div>
        <div class="chart-wrap">
            <svg class="revenue-chart" viewBox="0 0 760 244" role="img" aria-label="Revenue over the last 14 days">
                <defs>
                    <linearGradient id="chart-fill" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#d8ff3e" stop-opacity="0.32"/>
                        <stop offset="100%" stop-color="#d8ff3e" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <?php for ($g = 0; $g <= 3; $g++): $gy = $padT + ($plotH / 3) * $g; ?>
                    <line x1="<?= $padL ?>" y1="<?= round($gy, 1) ?>" x2="<?= $padL + $plotW ?>" y2="<?= round($gy, 1) ?>" stroke="#2a2a26" stroke-width="1" stroke-dasharray="2 6"/>
                <?php endfor; ?>
                <path d="<?= $areaPath ?>" fill="url(#chart-fill)"/>
                <path d="<?= trim($linePath) ?>" fill="none" stroke="#d8ff3e" stroke-width="2.2" stroke-linejoin="round" stroke-linecap="round"/>
                <?php foreach ($points as $i => $p): ?>
                    <?php if ($p['data']['revenue'] > 0): ?>
                        <circle cx="<?= $p['x'] ?>" cy="<?= $p['y'] ?>" r="3.4" fill="#0e0e0c" stroke="#d8ff3e" stroke-width="2"><title><?= format_date($p['data']['day'], 'M j') ?> — <?= money($p['data']['revenue']) ?></title></circle>
                    <?php endif; ?>
                    <?php if ($i % 2 === 0 || $i === count($points) - 1): ?>
                        <text x="<?= $p['x'] ?>" y="<?= $chartH - 8 ?>" text-anchor="middle" fill="#77776f" font-family="monospace" font-size="9"><?= strtoupper(format_date($p['data']['day'], 'M j')) ?></text>
                    <?php endif; ?>
                <?php endforeach; ?>
            </svg>
            <div class="chart-max"><span>Peak</span><strong><?= money($peak) ?></strong></div>
        </div>
    </section>

    <section class="panel panel--status">
        <div class="panel__head"><div><span class="mono-label">Order pipeline</span><h2>Status</h2></div><a class="panel__link" href="/admin/orders">All orders ↗</a></div>
        <div class="status-bars">
            <?php foreach ($statusCounts as $status => $count): $pct = (int) round(($count / $statusTotal) * 100); ?>
                <div class="status-bar">
                    <div><span class="status-pill status-pill--<?= e($status) ?>"><?= e(ucfirst($status)) ?></span><strong><?= $count ?></strong></div>
                    <div class="status-bar__track"><span class="status-bar__fill status-bar__fill--<?= e($status) ?>" style="width: <?= $pct ?>%"></span></div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="panel-note"><span aria-hidden="true">✳</span><p><?= (int) $metrics['editions'] ?> editions live · <?= (int) $metrics['journal'] ?> field notes published</p></div>
    </section>
</div>

<div class="admin-grid admin-grid--bottom">
    <section class="panel panel--orders">
        <div class="panel__head"><div><span class="mono-label">Latest</span><h2>Recent orders</h2></div><a class="panel__link" href="/admin/orders">View all ↗</a></div>
        <?php if ($recentOrders === []): ?>
            <p class="panel-empty">No orders yet. The first one will appear here.</p>
        <?php else: ?>
            <div class="admin-table admin-table--compact">
                <div class="admin-table__head"><span>Order</span><span>Collector</span><span>Total</span><span>Status</span><span></span></div>
                <?php foreach ($recentOrders as $order): ?>
                    <a class="admin-table__row" href="/admin/orders/<?= (int) $order['id'] ?>">
                        <span class="admin-table__order"><strong><?= e($order['number']) ?></strong><span><?= format_date($order['created_at'], 'M j') ?></span></span>
                        <span><?= e($order['name']) ?></span>
                        <span><?= money((int) $order['total_cents']) ?></span>
                        <span><span class="status-pill status-pill--<?= e($order['status']) ?>"><?= e(ucfirst((string) $order['status'])) ?></span></span>
                        <span class="admin-table__arrow">↗</span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="panel panel--top">
        <div class="panel__head"><div><span class="mono-label">Editions</span><h2>Top sellers</h2></div></div>
        <?php if ($topProducts === []): ?><p class="panel-empty">Sales will surface here.</p><?php else: ?>
            <ol class="top-list">
                <?php foreach ($topProducts as $i => $product): ?>
                    <li><span class="top-list__index"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span><div><strong><?= e($product['title']) ?></strong><span><?= (int) $product['units'] ?> units</span></div><span><?= money((int) $product['revenue']) ?></span></li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>
        <?php if ($lowStock !== []): ?>
            <div class="low-stock">
                <span class="mono-label">Low stock</span>
                <?php foreach ($lowStock as $product): ?><a href="/admin/products/<?= (int) $product['id'] ?>/edit"><span><?= e($product['title']) ?></span><strong><?= (int) $product['stock'] ?> left</strong></a><?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<div class="admin-grid admin-grid--foot">
    <section class="panel">
        <div class="panel__head"><div><span class="mono-label">Audit</span><h2>Recent activity</h2></div></div>
        <?php if ($audit === []): ?><p class="panel-empty">Studio activity will appear here.</p><?php else: ?>
            <ul class="activity-list">
                <?php foreach ($audit as $entry): ?>
                    <li><span class="activity-list__dot"></span><div><strong><?= e($entry['action']) ?></strong><span><?= e($entry['entity'] ?? 'studio') ?><?= ! empty($entry['entity_id']) ? ' #' . (int) $entry['entity_id'] : '' ?> · <?= format_date($entry['created_at'], 'M j, H:i') ?></span></div></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
    <section class="panel panel--dispatch">
        <span class="mono-label mono-label--light">Dispatch</span>
        <h2>The studio is<br><em>open.</em></h2>
        <p><?= (int) $metrics['subscribers'] ?> people on the list. The next field note is always one good sentence away.</p>
        <a class="button button--acid" href="/admin/journal/new">Write the next note <span aria-hidden="true">↗</span></a>
    </section>
</div>