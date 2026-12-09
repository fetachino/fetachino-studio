<?php
declare(strict_types=1);

$previous = $adjacent['previous'] ?? null;
$next = $adjacent['next'] ?? null;
?>
<div class="reading-progress" data-reading-progress aria-hidden="true"><span></span></div>
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="/">Index</a><span>/</span><a href="/journal">Journal</a><span>/</span><span aria-current="page"><?= e($post['category']) ?></span>
</nav>

<article class="article">
    <header class="article__head" style="--accent: <?= e($post['accent']) ?>">
        <div class="article__meta">
            <span class="article__category"><?= e($post['category']) ?></span>
            <span><?= format_date($post['published_at'], 'F j, Y') ?></span>
            <span><?= (int) $post['read_minutes'] ?> min read</span>
        </div>
        <h1><?= e($post['title']) ?></h1>
        <p class="article__excerpt"><?= e($post['excerpt']) ?></p>
        <div class="article__byline">
            <span class="byline-mark">F</span>
            <div><strong>FETACHINO Studio</strong><span>Written from the workbench</span></div>
            <span class="article__issue">Issue <?= str_pad((string) $post['id'], 2, '0', STR_PAD_LEFT) ?></span>
        </div>
    </header>

    <div class="article__banner" style="--accent: <?= e($post['accent']) ?>" aria-hidden="true">
        <span class="article__banner-quote">&ldquo;</span>
        <span class="article__banner-word"><?= e(explode(' ', (string) $post['title'])[0]) ?></span>
        <span class="article__banner-meta">FETACHINO / JOURNAL / <?= str_pad((string) $post['id'], 3, '0', STR_PAD_LEFT) ?></span>
    </div>

    <div class="article__layout">
        <aside class="article__aside">
            <div class="article__aside-block">
                <span class="mono-label">Filed under</span>
                <p><?= e($post['category']) ?></p>
            </div>
            <div class="article__aside-block">
                <span class="mono-label">Published</span>
                <p><?= format_date($post['published_at'], 'M j, Y') ?></p>
            </div>
            <div class="article__aside-block">
                <span class="mono-label">Share</span>
                <a href="mailto:?subject=<?= rawurlencode((string) $post['title']) ?>&amp;body=<?= rawurlencode(absolute_url('/journal/' . $post['slug'])) ?>">Email</a>
                <a href="https://github.com/fetachino" target="_blank" rel="noopener">GitHub ↗</a>
            </div>
        </aside>

        <div class="article__body">
            <?php $body = (string) $post['body']; require BASE_PATH . '/resources/views/partials/article-body.php'; ?>
            <div class="article__end"><span>✳</span><p>End of note</p></div>
        </div>
    </div>

    <footer class="article__foot">
        <div class="article__next">
            <?php if ($previous !== null): ?>
                <a href="/journal/<?= e($previous['slug']) ?>"><span class="mono-label">← Previous</span><strong><?= e($previous['title']) ?></strong></a>
            <?php endif; ?>
            <?php if ($next !== null): ?>
                <a class="article__next-right" href="/journal/<?= e($next['slug']) ?>"><span class="mono-label">Next →</span><strong><?= e($next['title']) ?></strong></a>
            <?php endif; ?>
        </div>
    </footer>
</article>

<section class="article-cta">
    <div>
        <span class="mono-label">The work behind the note</span>
        <h2>Six editions,<br><em>one chapter.</em></h2>
    </div>
    <a class="button button--acid" href="/shop">Explore the editions <span aria-hidden="true">↗</span></a>
</section>