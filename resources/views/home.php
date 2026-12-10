<?php
declare(strict_types=1);

$mediumNames = array_values(array_unique(array_map(static fn (array $p): string => (string) $p['medium'], $featured)));
$firstPost = $posts[0] ?? null;
?>
<section class="hero" data-enter>
    <div class="hero__intro">
        <span class="hero__eyebrow"><i class="pulse-dot"></i> Independent design practice · 2026</span>
        <h1 class="hero__title">
            <span class="hero__line">Digital</span>
            <span class="hero__line hero__line--italic">objects</span>
            <span class="hero__line">for the <em>physical</em></span>
            <span class="hero__line hero__line--last">world.</span>
        </h1>
        <div class="hero__aside">
            <p class="hero__lede">FETACHINO is an independent design practice in Dakar. We publish six limited-edition prints a year, and build the identities and interfaces around them.</p>
            <div class="hero__actions">
                <a class="button button--dark" href="/shop">Browse the editions <span aria-hidden="true">↗</span></a>
                <a class="text-link" href="/studio">Inside the practice</a>
            </div>
        </div>
    </div>

    <div class="hero__visual">
        <div class="hero-art">
            <canvas id="hero-canvas" aria-hidden="true"></canvas>
            <div class="hero-art__grid" aria-hidden="true"></div>
            <div class="hero-art__top">
                <span>Live study / 001</span>
                <span>Chromatics</span>
            </div>
            <div class="hero-art__center">
                <span class="hero-art__ring"></span>
                <span class="hero-art__cross">+</span>
            </div>
            <div class="hero-art__bottom">
                <span>Chromatic field</span>
                <span class="hero-art__counter" data-hero-counter>001</span>
            </div>
        </div>
    </div>

    <div class="hero__footer">
        <a class="scroll-cue" href="#editions"><span>Scroll to explore</span><i></i></a>
        <div class="hero__mediums"><?php foreach ($mediumNames as $medium): ?><span><?= e($medium) ?></span><?php endforeach; ?></div>
        <span class="hero__stamp">Made slowly<br>in small numbers</span>
    </div>
</section>

<div class="ticker" role="group" aria-label="The studio works across editions, identities, interfaces, and systems">
    <div class="ticker__track">
        <span>Editions</span><i aria-hidden="true">✳</i><span>Identities</span><i aria-hidden="true">✳</i><span>Interfaces</span><i aria-hidden="true">✳</i><span>Systems</span>
    </div>
</div>

<section class="section editions" id="editions">
    <div class="section-head">
        <div>
            <span class="mono-label">01 / Current chapter</span>
            <h2 class="section-title">Selected <em>editions</em></h2>
        </div>
        <div class="section-head__aside">
            <p>Six works, printed with care and numbered by hand. Each edition closes when the chapter does.</p>
            <a class="arrow-link" href="/shop"><span>View all editions</span><span class="arrow-link__count"><?= str_pad((string) count($featured), 2, '0', STR_PAD_LEFT) ?></span></a>
        </div>
    </div>

    <div class="product-grid product-grid--home">
        <?php foreach ($featured as $i => $product): ?>
            <?php $index = $i; require BASE_PATH . '/resources/views/partials/product-card.php'; ?>
        <?php endforeach; ?>
    </div>
</section>

<section class="manifesto">
    <div class="manifesto__figure">
        <img
            src="<?= asset('assets/photos/photo-c823.webp') ?>"
            srcset="<?= asset('assets/photos/photo-c823-500.webp') ?> 500w, <?= asset('assets/photos/photo-c823-960.webp') ?> 960w, <?= asset('assets/photos/photo-c823.webp') ?> 1280w"
            sizes="(max-width: 1023px) 100vw, 40vw"
            width="1280" height="1839"
            alt="Overlapping sheets of pale grey-green card scattered at angles, seen from above"
            loading="lazy" decoding="async" data-source="library-057" data-subject="texture">
    </div>
    <div class="manifesto__content">
        <span class="mono-label mono-label--light">02 / Position</span>
        <p class="manifesto__statement">We design at the seam where <em>code</em> becomes <em>matter</em>.</p>
        <div class="manifesto__body">
            <p>Every project starts with a set of rules and ends with something you can hold. A print with an edge. An interface with a pulse. A system that knows when to stop.</p>
            <p>The studio moves between graphic design, creative development, and small-run production. Same attention at every scale.</p>
        </div>
        <div class="manifesto__stats">
            <div><strong><?= str_pad((string) $stats['editions'], 2, '0', STR_PAD_LEFT) ?></strong><span>Editions in the current archive</span></div>
            <div><strong><?= number_format($stats['impressions']) ?></strong><span>Impressions promised</span></div>
            <div><strong><?= str_pad((string) $stats['journal'], 2, '0', STR_PAD_LEFT) ?></strong><span>Field notes published</span></div>
        </div>
        <a class="arrow-link arrow-link--light" href="/studio"><span>Read the studio notes</span><span aria-hidden="true">↗</span></a>
    </div>
</section>

<section class="section practice">
    <div class="section-head section-head--compact">
        <div>
            <span class="mono-label">03 / What we do</span>
            <h2 class="section-title">Three ways of <em>looking</em></h2>
        </div>
        <a class="text-link" href="/studio">The full practice</a>
    </div>
    <div class="practice-grid">
        <article class="practice-card">
            <span class="practice-card__index">01</span>
            <div class="practice-card__art practice-card__art--identity" aria-hidden="true"><span>F</span><i></i></div>
            <h3>Identity &amp; direction</h3>
            <p>Names, marks, type systems, and the rules that make them feel inevitable.</p>
        </article>
        <article class="practice-card">
            <span class="practice-card__index">02</span>
            <div class="practice-card__art practice-card__art--interface" aria-hidden="true"><span></span><span></span><span></span></div>
            <h3>Interfaces &amp; code</h3>
            <p>Web experiences with a point of view, built on a small, honest technical stack.</p>
        </article>
        <article class="practice-card">
            <span class="practice-card__index">03</span>
            <div class="practice-card__art practice-card__art--edition" aria-hidden="true"><span>01</span><span>40</span><span>∞</span></div>
            <h3>Editions &amp; objects</h3>
            <p>Limited prints and small-run objects, made with paper, ink, and a little patience.</p>
        </article>
    </div>
</section>

<section class="section journal-preview">
    <div class="section-head">
        <div>
            <span class="mono-label">04 / From the journal</span>
            <h2 class="section-title">Notes from <em>the studio</em></h2>
        </div>
        <a class="arrow-link" href="/journal"><span>Read the journal</span><span class="arrow-link__count"><?= str_pad((string) count($posts), 2, '0', STR_PAD_LEFT) ?></span></a>
    </div>
    <div class="journal-grid">
        <?php foreach ($posts as $i => $post): ?>
            <article class="journal-card journal-card--<?= $i === 0 ? 'lead' : 'small' ?>" style="--accent: <?= e($post['accent']) ?>">
                <a href="/journal/<?= e($post['slug']) ?>" class="journal-card__link">
                    <div class="journal-card__meta"><span><?= e($post['category']) ?></span><span><?= format_date($post['published_at'], 'M j, Y') ?></span></div>
                    <?php if ($i === 0): ?>
                        <div class="journal-card__media">
                            <img
                                src="<?= asset('assets/photos/photo-d184.webp') ?>"
                                srcset="<?= asset('assets/photos/photo-d184-500.webp') ?> 500w, <?= asset('assets/photos/photo-d184-960.webp') ?> 960w, <?= asset('assets/photos/photo-d184.webp') ?> 1280w"
                                sizes="(max-width: 639px) 100vw, (max-width: 1023px) 100vw, 50vw"
                                width="1280" height="853"
                                alt="A grey wire spiral binding running through a squared-paper notebook"
                                loading="lazy" decoding="async" data-source="library-057" data-subject="desk">
                        </div>
                    <?php else: ?>
                        <div class="journal-card__shape" aria-hidden="true"><span></span><i></i></div>
                    <?php endif; ?>
                    <h3><?= e($post['title']) ?></h3>
                    <p><?= e($post['excerpt']) ?></p>
                    <span class="journal-card__read"><?= (int) $post['read_minutes'] ?> min read <span aria-hidden="true">↗</span></span>
                </a>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="home-cta">
    <div class="home-cta__inner">
        <span class="mono-label">The next chapter</span>
        <h2>Start with<br><em>one edition.</em></h2>
        <a class="button button--dark" href="/shop">Find your edition <span aria-hidden="true">↗</span></a>
    </div>
    <div class="home-cta__art">
        <img
            src="<?= asset('assets/photos/photo-c877.webp') ?>"
            srcset="<?= asset('assets/photos/photo-c877-500.webp') ?> 500w, <?= asset('assets/photos/photo-c877-960.webp') ?> 960w, <?= asset('assets/photos/photo-c877.webp') ?> 1280w"
            sizes="(max-width: 1023px) 100vw, 36vw"
            width="1280" height="854"
            alt="Stacked books and printed volumes seen edge-on"
            loading="lazy" decoding="async" data-source="library-057" data-subject="desk">
    </div>
    <span class="home-cta__index" aria-hidden="true">FETACHINO / 2026</span>
</section>