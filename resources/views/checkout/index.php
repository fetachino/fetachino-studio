<?php
declare(strict_types=1);

$fieldError = static fn (string $key): string => isset($errors[$key]) ? '<p class="field-error">' . e($errors[$key]) . '</p>' : '';
?>
<section class="checkout-page">
    <div class="checkout-page__head">
        <div>
            <span class="mono-label">Checkout / Secure</span>
            <h1>Complete the <em>edition.</em></h1>
        </div>
        <div class="checkout-steps" aria-label="Checkout progress">
            <span class="is-done">01 Bag</span><i></i><span class="is-current">02 Details</span><i></i><span>03 Confirmed</span>
        </div>
    </div>

    <form class="checkout-layout" action="/checkout" method="post" novalidate>
        <?= csrf_field() ?>
        <div class="checkout-form">
            <?php if ($errors !== []): ?>
                <div class="form-alert" role="alert"><strong>Almost there.</strong> Please check the highlighted fields below.</div>
            <?php endif; ?>

            <fieldset class="form-section">
                <legend><span>01</span> Contact</legend>
                <div class="form-grid">
                    <div class="field field--full">
                        <label for="name">Full name</label>
                        <input id="name" type="text" name="name" value="<?= e(old('name', (string) ($user['name'] ?? ''))) ?>" autocomplete="name" required>
                        <?= $fieldError('name') ?>
                    </div>
                    <div class="field field--full">
                        <label for="email">Email address</label>
                        <input id="email" type="email" name="email" value="<?= e(old('email', (string) ($user['email'] ?? ''))) ?>" autocomplete="email" required>
                        <?= $fieldError('email') ?>
                        <p class="field-hint">Your confirmation and edition certificate will be sent here.</p>
                    </div>
                </div>
            </fieldset>

            <fieldset class="form-section">
                <legend><span>02</span> Shipping address</legend>
                <div class="form-grid">
                    <div class="field field--full">
                        <label for="address_line1">Address</label>
                        <input id="address_line1" type="text" name="address_line1" value="<?= e(old('address_line1')) ?>" autocomplete="address-line1" placeholder="Street and number" required>
                        <?= $fieldError('address_line1') ?>
                    </div>
                    <div class="field field--full">
                        <label for="address_line2">Apartment, studio, etc. <span>Optional</span></label>
                        <input id="address_line2" type="text" name="address_line2" value="<?= e(old('address_line2')) ?>" autocomplete="address-line2">
                        <?= $fieldError('address_line2') ?>
                    </div>
                    <div class="field">
                        <label for="city">City</label>
                        <input id="city" type="text" name="city" value="<?= e(old('city')) ?>" autocomplete="address-level2" required>
                        <?= $fieldError('city') ?>
                    </div>
                    <div class="field">
                        <label for="postal_code">Postal code</label>
                        <input id="postal_code" type="text" name="postal_code" value="<?= e(old('postal_code')) ?>" autocomplete="postal-code" required>
                        <?= $fieldError('postal_code') ?>
                    </div>
                    <div class="field field--full">
                        <label for="country">Country</label>
                        <select id="country" name="country" autocomplete="country-name" required>
                            <?php $selectedCountry = old('country', 'United States'); foreach (['United States', 'United Kingdom', 'Canada', 'France', 'Germany', 'Netherlands', 'Senegal', 'Japan', 'Australia', 'Other'] as $country): ?>
                                <option value="<?= e($country) ?>" <?= $selectedCountry === $country ? 'selected' : '' ?>><?= e($country) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?= $fieldError('country') ?>
                    </div>
                </div>
            </fieldset>

            <fieldset class="form-section">
                <legend><span>03</span> A note for the studio <span class="legend-optional">Optional</span></legend>
                <div class="field">
                    <label for="notes">Gift note, framing question, or delivery instruction</label>
                    <textarea id="notes" name="notes" rows="4" maxlength="500"><?= e(old('notes')) ?></textarea>
                    <?= $fieldError('notes') ?>
                </div>
            </fieldset>

            <div class="checkout-payment">
                <div class="checkout-payment__head"><span class="mono-label">Payment</span><span class="demo-badge">Demo mode</span></div>
                <div class="checkout-payment__body">
                    <span class="payment-icon" aria-hidden="true">◈</span>
                    <div><strong>Studio checkout</strong><p>No real payment is taken. This is a working demonstration of the commerce flow.</p></div>
                </div>
            </div>

            <button class="button button--dark button--wide checkout-submit" type="submit">Place order — <?= money((int) $cart['total_cents']) ?> <span aria-hidden="true">↗</span></button>
            <p class="checkout-terms">By placing this order you agree to the studio's shipping and returns policy. Your details are used only to fulfil the order.</p>
        </div>

        <aside class="checkout-summary">
            <div class="checkout-summary__head"><span class="mono-label">Your selection</span><a href="/cart">Edit</a></div>
            <div class="checkout-summary__items">
                <?php foreach ($cart['items'] as $item): $product = $item['product']; ?>
                    <div class="checkout-item">
                        <div class="checkout-item__image"><img src="<?= asset((string) $product['image']) ?>" alt="<?= e($product['title']) ?>" width="900" height="1125"><span><?= (int) $item['quantity'] ?></span></div>
                        <div class="checkout-item__copy"><strong><?= e($product['title']) ?></strong><span><?= e($product['medium']) ?> · <?= e($product['dimensions']) ?></span></div>
                        <span class="checkout-item__price"><?= money((int) $item['line_total_cents']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <dl class="checkout-summary__totals">
                <div><dt>Subtotal</dt><dd><?= money((int) $cart['subtotal_cents']) ?></dd></div>
                <div><dt>Shipping</dt><dd><?= $cart['shipping_cents'] === 0 ? 'Complimentary' : money((int) $cart['shipping_cents']) ?></dd></div>
                <div class="checkout-summary__total"><dt>Total</dt><dd><?= money((int) $cart['total_cents']) ?></dd></div>
            </dl>
            <div class="checkout-summary__note">
                <span aria-hidden="true">✳</span>
                <p>Every order is packed by hand and includes a numbered certificate. You will receive a confirmation link for this order.</p>
            </div>
        </aside>
    </form>
</section>