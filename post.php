<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
$slug = $_GET['slug'] ?? '';
$stmt = db()->prepare('SELECT * FROM posts WHERE slug = :slug AND is_published = 1 LIMIT 1');
$stmt->execute(['slug' => $slug]);
$post = $stmt->fetch();
if (!$post) {
    http_response_code(404);
    exit('Το άρθρο δεν βρέθηκε.');
}
$pageTitle = $post['title'];
$relatedStmt = db()->prepare('SELECT * FROM posts WHERE is_published = 1 AND id != :id ORDER BY published_at DESC LIMIT 3');
$relatedStmt->execute(['id' => $post['id']]);
$relatedPosts = $relatedStmt->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<article class="section container post-single">
    <img src="<?= e(media_url($post['cover_image'] ?? '', 'https://picsum.photos/1200/600')) ?>" alt="<?= e($post['title']) ?>">
    <h1><?= e($post['title']) ?></h1>
    <small><?= e(date('d/m/Y', strtotime($post['published_at'] ?: $post['created_at']))) ?></small>
    <div><?= $post['content'] ?></div>
</article>
<section class="section container"><h2>Σχετικά άρθρα</h2><div class="grid blog-grid"><?php foreach ($relatedPosts as $post) { include __DIR__ . '/partials/post_card.php'; } ?></div></section>
<?php include __DIR__ . '/includes/footer.php';
