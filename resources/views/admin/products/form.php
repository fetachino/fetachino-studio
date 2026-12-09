<?php
declare(strict_types=1);

$isEdit = $mode === 'edit';
$priceValue = number_format(((int) $product['price_cents']) / 100, 2, '.', '');
$fieldError = static fn (string $key): string => isset($errors[$key]) ? '<p class="field-error">' . e($errors[$key]) . '</p>' : '';
?>
<div class="admin-page-head">
    <div>
        <a class="admin-back" href="/admin/products">← All editions</a>
        <h1><?= $isEdit ? 'Edit edition' : 'New <em>edition</em>' ?></h1>
        <p><?= $isEdit ? 'Refine the work, its story, and its availability.' : 'Add a work to the current chapter.' ?></p>
    </div>
    <div class="admin-page-head__actions">
        <?php if ($isEdit && $product['status'] === 'published'): ?><a class="button button--admin-ghost" href="/shop/<?= e($product['slug']) ?>" target="_blank" rel="noopener">View live ↗</a><?php endif; ?>
    </div>
</div>

<form class="admin-form" action="<?= $isEdit ? '/admin/products/' . (int) $product['id'] : '/admin/products' ?>" method="post">
    <?= csrf_field() ?>
    <div class="admin-form__main">
        <section class="panel form-panel">
            <div class="form-panel__head"><span class="mono-label">01 / The work</span></div>
            <div class="field"><label for="title">Title</label><input id="title" type="text" name="title" value="<?= e(old('title', (string) $product['title'])) ?>" required><?= $fieldError('title') ?></div>
            <div class="field"><label for="subtitle">Subtitle</label><input id="subtitle" type="text" name="subtitle" value="<?= e(old('subtitle', (string) $product['subtitle'])) ?>" placeholder="A short line that sets the tone"><?= $fieldError('subtitle') ?></div>
            <div class="field"><label for="slug">Slug</label><input id="slug" type="text" name="slug" value="<?= e(old('slug', (string) $product['slug'])) ?>" placeholder="chromatic-drift" required><p class="field-hint">Lowercase, hyphens only. This forms the URL.</p><?= $fieldError('slug') ?></div>
            <div class="field"><label for="description">Description</label><textarea id="description" name="description" rows="9"><?= e(old('description', (string) $product['description'])) ?></textarea><?= $fieldError('description') ?></div>
        </section>

        <section class="panel form-panel">
            <div class="form-panel__head"><span class="mono-label">02 / Specification</span></div>
            <div class="form-grid">
                <div class="field"><label for="price">Price (USD)</label><input id="price" type="number" name="price" value="<?= e(old('price', $priceValue)) ?>" min="5" max="100000" step="0.01" required><?= $fieldError('price') ?></div>
                <div class="field"><label for="edition_size">Edition size</label><input id="edition_size" type="number" name="edition_size" value="<?= e(old('edition_size', (string) $product['edition_size'])) ?>" min="1" max="10000" required><?= $fieldError('edition_size') ?></div>
                <div class="field"><label for="stock">Available stock</label><input id="stock" type="number" name="stock" value="<?= e(old('stock', (string) $product['stock'])) ?>" min="0" max="10000" required><?= $fieldError('stock') ?></div>
                <div class="field"><label for="sort_order">Sort order</label><input id="sort_order" type="number" name="sort_order" value="<?= e(old('sort_order', (string) $product['sort_order'])) ?>" min="0"><?= $fieldError('sort_order') ?></div>
                <div class="field"><label for="medium">Medium</label><input id="medium" type="text" name="medium" value="<?= e(old('medium', (string) $product['medium'])) ?>" required><?= $fieldError('medium') ?></div>
                <div class="field"><label for="dimensions">Dimensions</label><input id="dimensions" type="text" name="dimensions" value="<?= e(old('dimensions', (string) $product['dimensions'])) ?>" required><?= $fieldError('dimensions') ?></div>
            </div>
        </section>

        <section class="panel form-panel">
            <div class="form-panel__head"><span class="mono-label">03 / Image</span></div>
            <div class="admin-media">
                <div class="admin-media__preview"><img src="<?= asset((string) $product['image']) ?>" alt="Selected artwork preview" data-image-preview width="900" height="1125"></div>
                <div class="admin-media__fields">
                    <div class="field"><label for="image">Artwork file</label><select id="image" name="image" data-image-select><?php foreach ($media as $option): ?><option value="<?= e($option) ?>" <?= $product['image'] === $option ? 'selected' : '' ?>><?= e(basename($option)) ?></option><?php endforeach; ?></select><?= $fieldError('image') ?></div>
                    <div class="field"><label for="accent">Accent colour</label><div class="color-input"><input id="accent" type="color" name="accent" value="<?= e($product['accent']) ?>" data-color-input><input type="text" value="<?= e($product['accent']) ?>" data-color-text maxlength="7" aria-label="Accent hex value"></div><?= $fieldError('accent') ?></div>
                    <p class="field-hint">Artwork files live in <code>public/assets/art</code>. Add a new SVG there and it will appear in this list.</p>
                </div>
            </div>
        </section>
    </div>

    <aside class="admin-form__side">
        <section class="panel form-panel">
            <div class="form-panel__head"><span class="mono-label">Publishing</span></div>
            <div class="field"><label for="status">Status</label><select id="status" name="status"><option value="draft" <?= $product['status'] === 'draft' ? 'selected' : '' ?>>Draft</option><option value="published" <?= $product['status'] === 'published' ? 'selected' : '' ?>>Published</option><option value="archived" <?= $product['status'] === 'archived' ? 'selected' : '' ?>>Archived</option></select><?= $fieldError('status') ?></div>
            <label class="checkbox checkbox--admin"><input type="checkbox" name="featured" value="1" <?= (int) $product['featured'] === 1 ? 'checked' : '' ?>><span>Feature on the home page</span></label>
            <button class="button button--admin button--wide" type="submit"><?= $isEdit ? 'Save changes' : 'Add edition' ?> <span aria-hidden="true">↗</span></button>
            <p class="form-panel__note">Changes go live immediately when published.</p>
        </section>

        <?php if ($isEdit): ?>
            <section class="panel form-panel form-panel--danger">
                <div class="form-panel__head"><span class="mono-label">Danger zone</span></div>
                <p>Removing an edition deletes it from the archive. Existing orders retain their line items.</p>
                <button class="button button--danger button--wide" type="submit" form="delete-product" data-confirm="Remove this edition from the archive? This cannot be undone.">Remove edition</button>
            </section>
        <?php endif; ?>
    </aside>
</form>

<?php if ($isEdit): ?>
    <form id="delete-product" action="/admin/products/<?= (int) $product['id'] ?>/delete" method="post">
        <?= csrf_field() ?>
    </form>
<?php endif; ?>