<?php
declare(strict_types=1);

$isEdit = $mode === 'edit';
$publishedValue = date('Y-m-d\TH:i', strtotime((string) $post['published_at']));
$fieldError = static fn (string $key): string => isset($errors[$key]) ? '<p class="field-error">' . e($errors[$key]) . '</p>' : '';
?>
<div class="admin-page-head">
    <div>
        <a class="admin-back" href="/admin/journal">← All field notes</a>
        <h1><?= $isEdit ? 'Edit field note' : 'New <em>field note</em>' ?></h1>
        <p><?= $isEdit ? 'Refine the thought, then send it out.' : 'A note from the workbench, kept for the archive.' ?></p>
    </div>
    <div class="admin-page-head__actions">
        <?php if ($isEdit && $post['status'] === 'published'): ?><a class="button button--admin-ghost" href="/journal/<?= e($post['slug']) ?>" target="_blank" rel="noopener">View live ↗</a><?php endif; ?>
    </div>
</div>

<form class="admin-form admin-form--post" action="<?= $isEdit ? '/admin/journal/' . (int) $post['id'] : '/admin/journal' ?>" method="post">
    <?= csrf_field() ?>
    <div class="admin-form__main">
        <section class="panel form-panel">
            <div class="form-panel__head"><span class="mono-label">01 / The note</span></div>
            <div class="field field--title"><label for="title">Title</label><input id="title" type="text" name="title" value="<?= e(old('title', (string) $post['title'])) ?>" placeholder="A title with a pulse" required><?= $fieldError('title') ?></div>
            <div class="field"><label for="slug">Slug</label><input id="slug" type="text" name="slug" value="<?= e(old('slug', (string) $post['slug'])) ?>" placeholder="notes-on-a-softer-machine" required><?= $fieldError('slug') ?></div>
            <div class="field"><label for="excerpt">Excerpt</label><textarea id="excerpt" name="excerpt" rows="3" maxlength="400" required><?= e(old('excerpt', (string) $post['excerpt'])) ?></textarea><p class="field-hint">One or two sentences. Appears in the journal index and feed.</p><?= $fieldError('excerpt') ?></div>
        </section>

        <section class="panel form-panel">
            <div class="form-panel__head"><span class="mono-label">02 / Body</span><span class="mono-label">Markdown-lite</span></div>
            <div class="field"><label for="body">Entry</label><textarea id="body" name="body" rows="24" class="body-editor" required><?= e(old('body', (string) $post['body'])) ?></textarea><p class="field-hint">Use <code>##</code> for a heading, <code>&gt;</code> for a pull quote, and <code>-</code> for a list item.</p><?= $fieldError('body') ?></div>
        </section>
    </div>

    <aside class="admin-form__side">
        <section class="panel form-panel">
            <div class="form-panel__head"><span class="mono-label">Publishing</span></div>
            <div class="field"><label for="status">Status</label><select id="status" name="status"><option value="draft" <?= $post['status'] === 'draft' ? 'selected' : '' ?>>Draft</option><option value="published" <?= $post['status'] === 'published' ? 'selected' : '' ?>>Published</option></select><?= $fieldError('status') ?></div>
            <div class="field"><label for="published_at">Publish date</label><input id="published_at" type="datetime-local" name="published_at" value="<?= e(old('published_at', $publishedValue)) ?>" required><?= $fieldError('published_at') ?></div>
            <div class="field"><label for="category">Category</label><input id="category" type="text" name="category" value="<?= e(old('category', (string) $post['category'])) ?>" required><?= $fieldError('category') ?></div>
            <div class="field"><label for="accent">Accent colour</label><div class="color-input"><input id="accent" type="color" name="accent" value="<?= e($post['accent']) ?>" data-color-input><input type="text" value="<?= e($post['accent']) ?>" data-color-text maxlength="7" aria-label="Accent hex value"></div><?= $fieldError('accent') ?></div>
            <label class="checkbox checkbox--admin"><input type="checkbox" name="featured" value="1" <?= (int) $post['featured'] === 1 ? 'checked' : '' ?>><span>Feature this note</span></label>
            <button class="button button--admin button--wide" type="submit"><?= $isEdit ? 'Save note' : 'Publish note' ?> <span aria-hidden="true">↗</span></button>
        </section>

        <section class="panel form-panel form-panel--ink">
            <span class="mono-label mono-label--light">Writing room</span>
            <p>“The best notes start with something you cannot quite explain yet.”</p>
            <span class="form-panel__sig">— Studio</span>
        </section>

        <?php if ($isEdit): ?>
            <section class="panel form-panel form-panel--danger">
                <div class="form-panel__head"><span class="mono-label">Danger zone</span></div>
                <p>Removing a field note takes it out of the archive permanently.</p>
                <button class="button button--danger button--wide" type="submit" form="delete-post" data-confirm="Remove this field note from the archive?">Remove note</button>
            </section>
        <?php endif; ?>
    </aside>
</form>

<?php if ($isEdit): ?>
    <form id="delete-post" action="/admin/journal/<?= (int) $post['id'] ?>/delete" method="post"><?= csrf_field() ?></form>
<?php endif; ?>