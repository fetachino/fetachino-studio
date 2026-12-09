<?php
declare(strict_types=1);

$published = count(array_filter($products, static fn (array $p): bool => $p['status'] === 'published'));
$low = count(array_filter($products, static fn (array $p): bool => (int) $p['stock'] <= 5));
?>
<div class="admin-page-head">
    <div>
        <span class="mono-label">Catalogue / <?= count($products) ?> works</span>
        <h1>Editions</h1>
        <p><?= $published ?> published · <?= $low ?> running low · one chapter at a time</p>
    </div>
    <div class="admin-page-head__actions">
        <a class="button button--admin" href="/admin/products/new">+ New edition</a>
    </div>
</div>

<?php if ($products === []): ?>
    <div class="admin-empty"><span class="mono-label">Empty archive</span><h2>No editions yet.</h2><p>Add the first work to open the chapter.</p><a class="button button--admin" href="/admin/products/new">+ New edition</a></div>
<?php else: ?>
    <section class="panel panel--table">
        <div class="admin-table admin-table--products">
            <div class="admin-table__head"><span>Edition</span><span>Status</span><span>Price</span><span>Stock</span><span>Sold</span><span></span></div>
            <?php foreach ($products as $product): ?>
                <div class="admin-table__row">
                    <div class="admin-product-cell">
                        <img src="<?= asset((string) $product['image']) ?>" alt="" width="900" height="1125">
                        <div><strong><?= e($product['title']) ?></strong><span><?= e($product['medium']) ?> · <?= e($product['slug']) ?></span></div>
                    </div>
                    <span><span class="status-pill status-pill--<?= e($product['status']) ?>"><?= e(ucfirst((string) $product['status'])) ?></span></span>
                    <span class="admin-mono"><?= money((int) $product['price_cents']) ?></span>
                    <span class="admin-stock <?= (int) $product['stock'] <= 3 ? 'is-low' : '' ?>"><?= (int) $product['stock'] ?><i>/<?= (int) $product['edition_size'] ?></i></span>
                    <span class="admin-mono"><?= (int) $product['edition_size'] - (int) $product['stock'] ?></span>
                    <span class="admin-row-actions">
                        <?php if ($product['status'] === 'published'): ?><a href="/shop/<?= e($product['slug']) ?>" target="_blank" rel="noopener" aria-label="View edition">↗</a><?php endif; ?>
                        <a class="admin-edit" href="/admin/products/<?= (int) $product['id'] ?>/edit">Edit</a>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <div class="admin-hint"><span aria-hidden="true">✳</span><p>Editions are numbered by hand. Set stock carefully — the storefront will close a work when it reaches zero.</p></div>
<?php endif; ?>