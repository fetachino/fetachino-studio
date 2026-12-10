<?php
declare(strict_types=1);
?>
<section class="studio-hero" data-enter>
    <div class="studio-hero__top">
        <span class="mono-label">Studio / Practice</span>
        <span class="mono-label">Independent since 2026</span>
    </div>
    <h1>A studio for the space between<br><em>screen and shelf.</em></h1>
    <div class="studio-hero__bottom">
        <p>FETACHINO is the practice of Ahmed Tidiane Balde — designer, developer, and occasional printmaker. We make editions, identities, and interfaces with the same set of rules.</p>
        <div class="studio-hero__coords"><span>14.6928° N</span><span>17.4467° W</span><span>Dakar / Remote</span></div>
    </div>
</section>

<section class="studio-collage" aria-label="Studio materials">
    <div class="studio-collage__main">
        <img
            src="<?= asset('assets/photos/photo-d184.webp') ?>"
            srcset="<?= asset('assets/photos/photo-d184-500.webp') ?> 500w, <?= asset('assets/photos/photo-d184-960.webp') ?> 960w, <?= asset('assets/photos/photo-d184.webp') ?> 1280w"
            sizes="(max-width: 1023px) 100vw, 65vw"
            width="1280" height="853"
            alt="A grey wire spiral binding running through a squared-paper notebook"
            loading="lazy" decoding="async" data-source="library-057" data-subject="desk">
    </div>
    <div class="studio-collage__side">
        <img
            src="<?= asset('assets/photos/photo-c823.webp') ?>"
            srcset="<?= asset('assets/photos/photo-c823-500.webp') ?> 500w, <?= asset('assets/photos/photo-c823-960.webp') ?> 960w, <?= asset('assets/photos/photo-c823.webp') ?> 1280w"
            sizes="(max-width: 1023px) 100vw, 35vw"
            width="1280" height="1839"
            alt="Overlapping sheets of pale grey-green card scattered at angles, seen from above"
            loading="lazy" decoding="async" data-source="library-057" data-subject="texture">
    </div>
    <span class="studio-collage__stamp" aria-hidden="true">MADE<br>SLOWLY<br>IN SMALL<br>NUMBERS</span>
</section>

<section class="studio-intro">
    <div class="studio-intro__label"><span class="mono-label">01 / The practice</span><span class="studio-intro__glyph" aria-hidden="true">✳</span></div>
    <div class="studio-intro__copy">
        <p class="studio-intro__lead">We are interested in the moment a system becomes <em>felt</em> — when a grid turns into a rhythm, a colour becomes a mood, or a checkout becomes a small, dignified ritual.</p>
        <div class="studio-intro__cols">
            <p>The studio works across graphic design, creative development, and small-run production. Projects are kept few and deep. We prefer a long conversation to a fast brief, and a well-made object to a large campaign.</p>
            <p>Everything here is built in-house: the identity, the interface, the print files, the shop. That closeness is the point. It lets the work stay coherent from the first sketch to the last sheet of tissue paper.</p>
        </div>
    </div>
</section>

<section class="studio-services">
    <div class="studio-services__head"><span class="mono-label">02 / What we do</span><h2>Three disciplines,<br><em>one sensibility.</em></h2></div>
    <div class="service-list">
        <article class="service-row">
            <span class="service-row__no">01</span>
            <div class="service-row__title"><h3>Identity &amp; art direction</h3><span>Naming · Marks · Type · Systems</span></div>
            <p>A visual language with a spine. We build identities that can survive a thousand small decisions without losing their voice.</p>
            <span class="service-row__mark" aria-hidden="true">A</span>
        </article>
        <article class="service-row">
            <span class="service-row__no">02</span>
            <div class="service-row__title"><h3>Interfaces &amp; creative code</h3><span>Web · Product · Generative systems</span></div>
            <p>Experiences that feel authored, not assembled. We design and build the front end, the back end, and the small moments in between.</p>
            <span class="service-row__mark" aria-hidden="true">B</span>
        </article>
        <article class="service-row">
            <span class="service-row__no">03</span>
            <div class="service-row__title"><h3>Editions &amp; objects</h3><span>Prints · Publications · Small runs</span></div>
            <p>Physical evidence of a digital practice. Limited editions, printed with care, numbered by hand, and sent into the world.</p>
            <span class="service-row__mark" aria-hidden="true">C</span>
        </article>
    </div>
</section>

<section class="studio-process">
    <div class="studio-process__intro">
        <span class="mono-label mono-label--light">03 / How it works</span>
        <h2>Slow is a<br><em>feature.</em></h2>
        <p>Most projects move through four movements. No black boxes, no disappearing acts.</p>
    </div>
    <ol class="process-list">
        <li><span>01</span><div><h3>Listen</h3><p>We start with the real problem, not the brief. Context, constraints, and the thing you keep circling.</p></div></li>
        <li><span>02</span><div><h3>Frame</h3><p>A point of view, a structure, and a small set of rules that make the work inevitable.</p></div></li>
        <li><span>03</span><div><h3>Make</h3><p>Design and code in the same room. Prototypes early, polish late, no handoff cliff.</p></div></li>
        <li><span>04</span><div><h3>Release</h3><p>Ship it, document it, and stay close enough to fix what the real world reveals.</p></div></li>
    </ol>
</section>

<section class="studio-numbers">
    <div class="studio-numbers__head"><span class="mono-label">04 / The archive so far</span><span class="mono-label">Updated <?= date('M Y') ?></span></div>
    <div class="numbers-grid">
        <div><strong><?= str_pad((string) $stats['editions'], 2, '0', STR_PAD_LEFT) ?></strong><span>Editions released</span></div>
        <div><strong><?= number_format($stats['impressions']) ?></strong><span>Impressions promised</span></div>
        <div><strong><?= str_pad((string) $stats['collectors'], 2, '0', STR_PAD_LEFT) ?></strong><span>Collectors worldwide</span></div>
        <div><strong><?= str_pad((string) $stats['journal'], 2, '0', STR_PAD_LEFT) ?></strong><span>Field notes published</span></div>
    </div>
</section>

<section class="studio-contact">
    <div class="studio-contact__copy">
        <span class="mono-label">05 / Say hello</span>
        <h2>Have a good<br><em>problem?</em></h2>
        <p>Commissions, collaborations, and considered questions are welcome. A short note is enough to begin.</p>
        <a class="button button--acid" href="mailto:studio@fetachino.com">Write to the studio <span aria-hidden="true">↗</span></a>
    </div>
    <div class="studio-contact__card">
        <span class="mono-label">Direct</span>
        <a href="mailto:studio@fetachino.com">studio@fetachino.com</a>
        <span class="mono-label">Elsewhere</span>
        <a href="https://github.com/fetachino" target="_blank" rel="noopener">github.com/fetachino ↗</a>
        <div class="studio-contact__seal"><span>F</span><i>EST. 2026</i></div>
    </div>
</section>