<?php

declare(strict_types=1);

/** @var array<string, mixed> $product @var int $index */
$index = $index ?? 0;
$editionLabel = ((int) $product['edition_size']) > 0 ? 'Edition of ' . (int) $product['edition_size'] : 'Open edition';
$soldOut = (int) $product['stock'] < 1;
$href = '/shop/' . $product['slug'];
?>
<article class="product-card reveal" style="--accent: <?= e($product['accent']) ?>; --reveal-delay: <?= (int) $index * 70 ?>ms">
    <a class="product-card__media" href="<?= e($href) ?>" aria-label="View <?= e($product['title']) ?>">
        <span class="product-card__number"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
        <img src="<?= asset((string) $product['image']) ?>" alt="<?= e($product['title']) ?> — <?= e($product['subtitle']) ?>" width="900" height="1125" loading="lazy">
        <span class="product-card__medium"><?= e($product['medium']) ?></span>
        <?php if ($soldOut): ?><span class="product-card__soldout">Sold out</span><?php endif; ?>
    </a>
    <div class="product-card__info">
        <div class="product-card__title-row">
            <h3><a href="<?= e($href) ?>"><?= e($product['title']) ?></a></h3>
            <span class="product-card__price"><?= money((int) $product['price_cents']) ?></span>
        </div>
        <div class="product-card__meta">
            <span><?= e($editionLabel) ?></span>
            <span><?= e($product['dimensions']) ?></span>
        </div>
        <?php if (! $soldOut): ?>
            <form class="quick-add" action="/cart/add" method="post" data-add-to-cart>
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" aria-label="Add <?= e($product['title']) ?> to bag">Quick add <span aria-hidden="true">+</span></button>
            </form>
        <?php endif; ?>
    </div>
</article>