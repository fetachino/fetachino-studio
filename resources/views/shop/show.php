<?php
declare(strict_types=1);

$stock = (int) $product['stock'];
$edition = max(1, (int) $product['edition_size']);
$claimed = max(0, $edition - $stock);
$claimedPct = min(100, (int) round(($claimed / $edition) * 100));
$soldOut = $stock < 1;
?>
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="/">Index</a><span>/</span><a href="/shop">Editions</a><span>/</span><span aria-current="page"><?= e($product['title']) ?></span>
</nav>

<article class="product-detail">
    <div class="product-detail__visual">
        <div class="product-detail__image" style="--accent: <?= e($product['accent']) ?>">
            <img src="<?= asset((string) $product['image']) ?>" alt="<?= e($product['title']) ?> — <?= e($product['subtitle']) ?>" width="900" height="1125">
            <span class="product-detail__vertical"><?= e($product['medium']) ?></span>
        </div>
        <div class="product-detail__caption">
            <span class="mono-label">Plate <?= str_pad((string) $product['id'], 2, '0', STR_PAD_LEFT) ?></span>
            <p><?= e($product['dimensions']) ?> · <?= (int) $product['edition_size'] ?> editions · <?= e($product['medium']) ?></p>
        </div>
    </div>

    <div class="product-detail__info">
        <div class="product-detail__sticky">
            <span class="mono-label"><?= e($product['medium']) ?> / <?= (int) $product['edition_size'] ?> editions</span>
            <h1><?= e($product['title']) ?></h1>
            <p class="product-detail__subtitle"><?= e($product['subtitle']) ?></p>
            <div class="product-detail__price-row">
                <span class="product-detail__price"><?= money((int) $product['price_cents']) ?></span>
                <span class="product-detail__stock <?= $soldOut ? 'is-soldout' : '' ?>"><?= $soldOut ? 'Edition closed' : ($stock <= 3 ? 'Only ' . $stock . ' remaining' : 'In the edition') ?></span>
            </div>

            <div class="edition-meter">
                <div class="edition-meter__labels"><span><?= $claimed ?> claimed</span><span><?= $stock ?> remaining</span></div>
                <div class="edition-meter__track"><span style="width: <?= $claimedPct ?>%"></span></div>
            </div>

            <p class="product-detail__description"><?= nl2br(e($product['description'])) ?></p>

            <?php if (! $soldOut): ?>
                <form class="product-buy" action="/cart/add" method="post" data-add-to-cart>
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <div class="quantity-control" data-quantity>
                        <button type="button" data-qty-minus aria-label="Decrease quantity">−</button>
                        <label class="sr-only" for="quantity">Quantity</label>
                        <input id="quantity" type="number" name="quantity" value="1" min="1" max="<?= min(10, $stock) ?>" inputmode="numeric">
                        <button type="button" data-qty-plus aria-label="Increase quantity">+</button>
                    </div>
                    <button class="button button--dark product-buy__button" type="submit">Add to bag <span aria-hidden="true">↗</span></button>
                </form>
            <?php else: ?>
                <div class="product-buy product-buy--closed">
                    <p>This edition has closed. Join the list to hear about the next chapter.</p>
                    <a class="button button--outline" href="#newsletter">Join the studio list</a>
                </div>
            <?php endif; ?>

            <div class="product-detail__assurances">
                <div><span>01</span><p>Signed &amp; numbered<br>by the studio</p></div>
                <div><span>02</span><p>Flat-packed<br>and fully insured</p></div>
                <div><span>03</span><p>Ships within<br>3–5 working days</p></div>
            </div>

            <div class="accordion">
                <details open>
                    <summary>Materials &amp; process <span>+</span></summary>
                    <div class="accordion__body"><p>Printed with archival pigment inks on 310gsm cotton rag. Each sheet is inspected, signed, numbered, and sealed with the studio stamp. Colour may vary slightly from screen to paper — that is part of the object.</p></div>
                </details>
                <details>
                    <summary>Shipping &amp; returns <span>+</span></summary>
                    <div class="accordion__body"><p>Editions ship flat in a rigid archival box, fully insured and tracked. Complimentary shipping over $250. If the work is not right for your space, write within 14 days of delivery.</p></div>
                </details>
                <details>
                    <summary>Certificate &amp; care <span>+</span></summary>
                    <div class="accordion__body"><p>Each order includes a numbered certificate of authenticity. Keep the print out of direct sunlight and handle the surface with clean, dry hands. Frame with UV-filtering glass.</p></div>
                </details>
            </div>
        </div>
    </div>
</article>

<?php if ($related !== []): ?>
    <section class="section related">
        <div class="section-head section-head--compact">
            <div><span class="mono-label">Continue the chapter</span><h2 class="section-title">Works in <em>conversation</em></h2></div>
            <a class="text-link" href="/shop">All editions</a>
        </div>
        <div class="product-grid product-grid--three">
            <?php foreach ($related as $i => $item): ?>
                <?php $product = $item; $index = $i; require BASE_PATH . '/resources/views/partials/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>