<section class="error-page">
    <div class="error-page__copy">
        <span class="mono-label">System note / <?= (int) $status ?></span>
        <h1><?= e((string) $status) ?></h1>
        <h2><?= e($title) ?></h2>
        <p><?= e($message) ?></p>
        <div class="error-page__actions">
            <a class="button button--dark" href="/">Return to the studio <span aria-hidden="true">↗</span></a>
            <a class="text-link" href="/shop">Browse editions</a>
        </div>
    </div>
    <div class="error-page__art" aria-hidden="true">
        <span>F</span><span>E</span><span>T</span><span>A</span>
        <div class="error-page__disc"></div>
    </div>
</section>