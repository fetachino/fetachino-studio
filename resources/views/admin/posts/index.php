<?php
declare(strict_types=1);

$published = count(array_filter($posts, static fn (array $p): bool => $p['status'] === 'published'));
?>
<div class="admin-page-head">
    <div>
        <span class="mono-label">Journal / <?= count($posts) ?> entries</span>
        <h1>Field notes</h1>
        <p><?= $published ?> published · writing from the workbench</p>
    </div>
    <div class="admin-page-head__actions"><a class="button button--admin" href="/admin/journal/new">+ New field note</a></div>
</div>

<?php if ($posts === []): ?>
    <div class="admin-empty"><span class="mono-label">Blank page</span><h2>No notes yet.</h2><p>Write the first field note from the studio.</p><a class="button button--admin" href="/admin/journal/new">+ New field note</a></div>
<?php else: ?>
    <section class="panel panel--table">
        <div class="admin-table admin-table--posts">
            <div class="admin-table__head"><span>Entry</span><span>Category</span><span>Published</span><span>Read</span><span>Status</span><span></span></div>
            <?php foreach ($posts as $post): ?>
                <div class="admin-table__row">
                    <div class="admin-post-cell"><span class="admin-post-cell__mark" style="--accent: <?= e($post['accent']) ?>"><?= str_pad((string) $post['id'], 2, '0', STR_PAD_LEFT) ?></span><div><strong><?= e($post['title']) ?></strong><span><?= e($post['slug']) ?></span></div></div>
                    <span><?= e($post['category']) ?></span>
                    <span class="admin-mono"><?= format_date($post['published_at'], 'M j, Y') ?></span>
                    <span class="admin-mono"><?= (int) $post['read_minutes'] ?> min</span>
                    <span><span class="status-pill status-pill--<?= e($post['status']) ?>"><?= e(ucfirst((string) $post['status'])) ?></span></span>
                    <span class="admin-row-actions">
                        <?php if ($post['status'] === 'published'): ?><a href="/journal/<?= e($post['slug']) ?>" target="_blank" rel="noopener" aria-label="View entry">↗</a><?php endif; ?>
                        <a class="admin-edit" href="/admin/journal/<?= (int) $post['id'] ?>/edit">Edit</a>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>