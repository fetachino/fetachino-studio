<?php
declare(strict_types=1);

$itemCount = (int) $cart['count'];
$threshold = 25000;
$progress = min(100, (int) round(($cart['subtotal_cents'] / $threshold) * 100));
$remaining = max(0, $threshold - $cart['subtotal_cents']);
?>
<section class="cart-page">
    <div class="cart-page__head">
        <div>
            <span class="mono-label">Your selection</span>
            <h1>The bag <sup><?= str_pad((string) $itemCount, 2, '0', STR_PAD_LEFT) ?></sup></h1>
        </div>
        <a class="text-link" href="/shop">Continue browsing</a>
    </div>

    <?php if ($cart['items'] === []): ?>
        <div class="empty-state empty-state--bag">
            <div class="empty-state__mark" aria-hidden="true">∅</div>
            <span class="mono-label">Nothing selected</span>
            <h2>A little room<br>for <em>something good.</em></h2>
            <p>Your bag is empty. The current chapter holds six editions, each numbered and made to last.</p>
            <a class="button button--dark" href="/shop">Find an edition <span aria-hidden="true">↗</span></a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <div class="cart-lines">
                <div class="cart-lines__head"><span>Edition</span><span>Quantity</span><span>Total</span></div>
                <?php foreach ($cart['items'] as $item): $product = $item['product']; ?>
                    <div class="cart-line">
                        <a class="cart-line__image" href="/shop/<?= e($product['slug']) ?>">
                            <img src="<?= asset((string) $product['image']) ?>" alt="<?= e($product['title']) ?>" width="900" height="1125">
                        </a>
                        <div class="cart-line__info">
                            <span class="mono-label"><?= e($product['medium']) ?></span>
                            <h2><a href="/shop/<?= e($product['slug']) ?>"><?= e($product['title']) ?></a></h2>
                            <p><?= e($product['dimensions']) ?> · Edition of <?= (int) $product['edition_size'] ?></p>
                            <span class="cart-line__unit"><?= money((int) $product['price_cents']) ?> each</span>
                            <form class="cart-line__remove" action="/cart/remove" method="post" data-remove-line>
                                <?= csrf_field() ?>
                                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                <button type="submit">Remove</button>
                            </form>
                        </div>
                        <form class="cart-line__qty" action="/cart/update" method="post" data-cart-qty>
                            <?= csrf_field() ?>
                            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                            <div class="quantity-control quantity-control--small">
                                <button type="submit" name="quantity" value="<?= max(0, (int) $item['quantity'] - 1) ?>" aria-label="Decrease quantity">−</button>
                                <input type="number" name="quantity" value="<?= (int) $item['quantity'] ?>" min="0" max="<?= min(10, (int) $product['stock']) ?>" aria-label="Quantity for <?= e($product['title']) ?>">
                                <button type="submit" name="quantity" value="<?= min(10, (int) $item['quantity'] + 1) ?>" aria-label="Increase quantity">+</button>
                            </div>
                        </form>
                        <span class="cart-line__total"><?= money((int) $item['line_total_cents']) ?></span>
                    </div>
                <?php endforeach; ?>

                <div class="shipping-meter">
                    <div class="shipping-meter__copy">
                        <?php if ($remaining === 0): ?>
                            <span>Your order qualifies for <strong>complimentary shipping.</strong></span>
                        <?php else: ?>
                            <span>You are <strong><?= money($remaining) ?></strong> from complimentary shipping.</span>
                        <?php endif; ?>
                        <span class="mono-label"><?= min(100, $progress) ?>%</span>
                    </div>
                    <div class="shipping-meter__track"><span style="width: <?= $progress ?>%"></span></div>
                </div>
            </div>

            <aside class="order-summary">
                <span class="mono-label">Order summary</span>
                <h2>Ready when<br><em>you are.</em></h2>
                <dl>
                    <div><dt>Subtotal</dt><dd><?= money((int) $cart['subtotal_cents']) ?></dd></div>
                    <div><dt>Shipping</dt><dd><?= $cart['shipping_cents'] === 0 ? 'Complimentary' : money((int) $cart['shipping_cents']) ?></dd></div>
                    <div><dt>Tax</dt><dd>Included</dd></div>
                </dl>
                <div class="order-summary__total"><span>Total</span><strong><?= money((int) $cart['total_cents']) ?></strong></div>
                <a class="button button--dark button--wide" href="/checkout">Proceed to checkout <span aria-hidden="true">↗</span></a>
                <p class="order-summary__note">Secure checkout. Editions ship flat, insured, and tracked. No payment is taken in this demo.</p>
                <div class="order-summary__marks"><span>SSL secured</span><span>Archival packing</span><span>Studio direct</span></div>
            </aside>
        </div>
    <?php endif; ?>
</section>