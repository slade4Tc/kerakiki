<article class="post-card reveal">
    <a href="/post.php?slug=<?= e($post['slug']) ?>">
        <img loading="lazy" src="<?= e(media_url($post['cover_image'] ?? '', 'https://picsum.photos/600/400')) ?>" alt="<?= e($post['title']) ?>">
        <h3><?= e($post['title']) ?></h3>
        <p><?= e($post['excerpt']) ?></p>
        <small><?= e(date('d/m/Y', strtotime($post['published_at'] ?: $post['created_at']))) ?></small>
    </a>
</article>
