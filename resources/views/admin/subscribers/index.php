<?php
declare(strict_types=1);

$domains = [];
foreach ($subscribers as $subscriber) {
    $domain = substr(strrchr((string) $subscriber['email'], '@') ?: '@unknown', 1);
    $domains[$domain] = ($domains[$domain] ?? 0) + 1;
}
arsort($domains);
$topDomain = array_key_first($domains);
?>
<div class="admin-page-head">
    <div>
        <span class="mono-label">The list / Studio dispatch</span>
        <h1>The list</h1>
        <p><?= count($subscribers) ?> subscribers · <?= $topDomain ? e($topDomain) . ' leads the pack' : 'waiting for the first name' ?></p>
    </div>
    <div class="admin-page-head__actions"><a class="button button--admin" href="/admin/subscribers.csv">Export CSV <span aria-hidden="true">↓</span></a></div>
</div>

<div class="subscriber-stats">
    <div><span class="mono-label">Total</span><strong><?= str_pad((string) count($subscribers), 2, '0', STR_PAD_LEFT) ?></strong></div>
    <div><span class="mono-label">This month</span><strong><?= count(array_filter($subscribers, static fn (array $s): bool => str_starts_with((string) $s['created_at'], date('Y-m')))) ?></strong></div>
    <div><span class="mono-label">Top domain</span><strong><?= $topDomain ? e($topDomain) : '—' ?></strong></div>
    <div class="subscriber-stats__note"><span class="mono-label">Dispatch note</span><p>Export the list for your email tool. No automated mail is sent from this demo.</p></div>
</div>

<?php if ($subscribers === []): ?>
    <div class="admin-empty"><span class="mono-label">Quiet inbox</span><h2>No subscribers yet.</h2><p>The newsletter form is live on the storefront and journal.</p></div>
<?php else: ?>
    <section class="panel panel--table">
        <div class="admin-table admin-table--subs">
            <div class="admin-table__head"><span>#</span><span>Email</span><span>Joined</span><span>Source</span></div>
            <?php foreach ($subscribers as $i => $subscriber): ?>
                <div class="admin-table__row">
                    <span class="admin-mono"><?= str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT) ?></span>
                    <span class="admin-sub-email"><?= e($subscriber['email']) ?></span>
                    <span class="admin-mono"><?= format_date($subscriber['created_at'], 'M j, Y') ?></span>
                    <span><span class="status-pill status-pill--published"><?= e($subscriber['source'] ?? 'studio') ?></span></span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>