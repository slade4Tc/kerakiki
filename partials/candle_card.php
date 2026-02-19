<article class="card reveal">
    <a href="/candle.php?slug=<?= e($candle['slug']) ?>">
        <div class="card-image-wrap">
            <img loading="lazy" src="<?= e(media_url($candle['cover_image'] ?? '', 'https://picsum.photos/500/600?blur=1')) ?>" alt="<?= e($candle['title']) ?>">
        </div>
        <div class="card-body">
            <h3><?= e($candle['title']) ?></h3>
            <p><?= e($candle['short_description']) ?></p>
            <small><?= e($candle['size']) ?> • <?= e($candle['burn_time']) ?></small>
            <span class="btn-link">Δες λεπτομέρειες</span>
        </div>
    </a>
</article>
