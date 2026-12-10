<?php
declare(strict_types=1);
?>
<section class="page-intro page-intro--journal" data-enter>
    <div class="page-intro__top">
        <span class="mono-label">Journal / Field notes</span>
        <span class="mono-label"><?= str_pad((string) count($posts), 2, '0', STR_PAD_LEFT) ?> entries</span>
    </div>
    <div class="page-intro__grid">
        <h1>Notes from<br>a <em>slower</em> internet.</h1>
        <div class="page-intro__aside">
            <p>Essays, process notes, and fragments from the studio. On editions, generative systems, typography, and the objects we decide to keep.</p>
            <a class="text-link" href="/feed.xml">Subscribe via RSS <span aria-hidden="true">↗</span></a>
        </div>
    </div>
</section>

<?php if ($featured !== null): ?>
    <section class="journal-featured" style="--accent: <?= e($featured['accent']) ?>">
        <a href="/journal/<?= e($featured['slug']) ?>" class="journal-featured__link">
            <div class="journal-featured__copy">
                <div class="journal-featured__meta"><span><?= e($featured['category']) ?></span><span>Featured / <?= format_date($featured['published_at'], 'M j, Y') ?></span></div>
                <h2><?= e($featured['title']) ?></h2>
                <p><?= e($featured['excerpt']) ?></p>
                <span class="journal-featured__read">Read the note <span aria-hidden="true">↗</span></span>
            </div>
            <div class="journal-featured__art">
                <img
                    src="<?= asset('assets/photos/photo-c877.webp') ?>"
                    srcset="<?= asset('assets/photos/photo-c877-500.webp') ?> 500w, <?= asset('assets/photos/photo-c877-960.webp') ?> 960w, <?= asset('assets/photos/photo-c877.webp') ?> 1280w"
                    sizes="(max-width: 899px) 100vw, 48vw"
                    width="1280" height="853"
                    alt="A tall stack of well-read books, their page edges turned toward the light"
                    loading="lazy" decoding="async" data-source="library-057" data-subject="books">
                <span class="journal-featured__index">01</span>
                <span class="journal-featured__time"><?= (int) $featured['read_minutes'] ?> min</span>
            </div>
        </a>
    </section>
<?php endif; ?>

<section class="journal-archive">
    <div class="journal-archive__head">
        <span class="mono-label">The archive</span>
        <span class="mono-label">Newest first</span>
    </div>
    <div class="journal-list">
        <?php foreach ($rest as $i => $post): ?>
            <article class="journal-row" style="--accent: <?= e($post['accent']) ?>">
                <a href="/journal/<?= e($post['slug']) ?>" class="journal-row__link">
                    <span class="journal-row__index"><?= str_pad((string) ($i + 2), 2, '0', STR_PAD_LEFT) ?></span>
                    <div class="journal-row__copy">
                        <div class="journal-row__meta"><span><?= e($post['category']) ?></span><span><?= format_date($post['published_at'], 'M j, Y') ?> · <?= (int) $post['read_minutes'] ?> min</span></div>
                        <h3><?= e($post['title']) ?></h3>
                        <p><?= e($post['excerpt']) ?></p>
                    </div>
                    <div class="journal-row__shape" aria-hidden="true"><span></span></div>
                    <span class="journal-row__arrow" aria-hidden="true">↗</span>
                </a>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="journal-subscribe">
    <div>
        <span class="mono-label">A slower dispatch</span>
        <h2>New notes,<br><em>occasionally.</em></h2>
    </div>
    <form class="newsletter-form newsletter-form--light" action="/newsletter" method="post" data-newsletter-form>
        <?= csrf_field() ?>
        <label class="sr-only" for="journal-newsletter-email">Email address</label>
        <div class="newsletter-form__row">
            <input id="journal-newsletter-email" type="email" name="email" placeholder="you@somewhere.com" autocomplete="email" required>
            <button type="submit">Join the list <span aria-hidden="true">↗</span></button>
        </div>
        <label class="honeypot" aria-hidden="true">Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
        <p class="newsletter-form__note">No noise. Unsubscribe whenever you like.</p>
    </form>
</section>