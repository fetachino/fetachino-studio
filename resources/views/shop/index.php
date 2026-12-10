<?php
declare(strict_types=1);

$buildQuery = static function (array $overrides = []) use ($search, $medium, $sort): string {
    $params = array_filter(array_merge(['q' => $search, 'medium' => $medium, 'sort' => $sort], $overrides), static fn ($value): bool => $value !== '' && $value !== null);
    return '/shop' . ($params !== [] ? '?' . http_build_query($params) : '');
};
$activeFilters = ($search !== '' ? 1 : 0) + ($medium !== 'all' ? 1 : 0);
?>
<section class="page-intro page-intro--shop" data-enter>
    <div class="page-intro__top">
        <span class="mono-label">Editions / Chapter 01</span>
        <span class="mono-label"><?= str_pad((string) count($products), 2, '0', STR_PAD_LEFT) ?> works</span>
    </div>
    <div class="page-intro__grid">
        <h1>Objects<br>with an <em>edge.</em></h1>
        <div class="page-intro__aside">
            <p>Original editions from the studio. Printed on cotton rag, numbered by hand, and shipped flat with a certificate. When an edition closes, it stays closed.</p>
            <div class="page-intro__facts">
                <div><span>01</span><p>Archival pigment on 310gsm cotton rag</p></div>
                <div><span>02</span><p>Signed, numbered, and sealed by the studio</p></div>
                <div><span>03</span><p>Flat-packed and insured, worldwide</p></div>
            </div>
        </div>
    </div>
</section>

<section class="shop-catalogue">
    <div class="shop-toolbar">
        <form class="shop-search" action="/shop" method="get" role="search">
            <label class="sr-only" for="shop-q">Search editions</label>
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5"/></svg>
            <input id="shop-q" type="search" name="q" value="<?= e($search) ?>" placeholder="Search the archive">
            <?php if ($medium !== 'all'): ?><input type="hidden" name="medium" value="<?= e($medium) ?>"><?php endif; ?>
            <?php if ($sort !== 'curated'): ?><input type="hidden" name="sort" value="<?= e($sort) ?>"><?php endif; ?>
            <button type="submit">Search</button>
        </form>

        <div class="shop-filters" role="group" aria-label="Filter by medium">
            <a class="filter-pill <?= $medium === 'all' ? 'is-active' : '' ?>" href="<?= e($buildQuery(['medium' => 'all'])) ?>">All</a>
            <?php foreach ($mediums as $option): ?>
                <a class="filter-pill <?= $medium === $option ? 'is-active' : '' ?>" href="<?= e($buildQuery(['medium' => $option])) ?>"><?= e($option) ?></a>
            <?php endforeach; ?>
        </div>

        <form class="shop-sort" action="/shop" method="get">
            <?php if ($search !== ''): ?><input type="hidden" name="q" value="<?= e($search) ?>"><?php endif; ?>
            <?php if ($medium !== 'all'): ?><input type="hidden" name="medium" value="<?= e($medium) ?>"><?php endif; ?>
            <label for="sort">Sort</label>
            <select id="sort" name="sort">
                <option value="curated" <?= $sort === 'curated' ? 'selected' : '' ?>>Curated</option>
                <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
                <option value="price-asc" <?= $sort === 'price-asc' ? 'selected' : '' ?>>Price ↑</option>
                <option value="price-desc" <?= $sort === 'price-desc' ? 'selected' : '' ?>>Price ↓</option>
            </select>
            <button type="submit" class="sr-only">Apply sort</button>
        </form>
    </div>

    <?php if ($activeFilters > 0 || $search !== ''): ?>
        <div class="active-filters">
            <span><?= count($products) ?> result<?= count($products) === 1 ? '' : 's' ?></span>
            <?php if ($search !== ''): ?><a href="<?= e($buildQuery(['q' => ''])) ?>">“<?= e($search) ?>” ×</a><?php endif; ?>
            <?php if ($medium !== 'all'): ?><a href="<?= e($buildQuery(['medium' => 'all'])) ?>"><?= e($medium) ?> ×</a><?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ($products === []): ?>
        <div class="empty-state empty-state--shop">
            <span class="mono-label">No results</span>
            <h2>Nothing in this corner <em>yet.</em></h2>
            <p>Try a different search, or return to the full chapter.</p>
            <a class="button button--dark" href="/shop">View all editions</a>
        </div>
    <?php else: ?>
        <div class="product-grid shop-grid">
            <?php foreach ($products as $i => $product): ?>
                <?php $index = $i; require BASE_PATH . '/resources/views/partials/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="catalogue-note">
        <span class="mono-label">A note on collecting</span>
        <p>Every edition is produced in a single run. Prices include a signed certificate of authenticity. Questions about a work? <a href="mailto:studio@fetachino.com">Write to the studio</a>.</p>
    </div>
</section>