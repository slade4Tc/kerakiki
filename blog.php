<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Blog';
$posts = db()->query('SELECT * FROM posts WHERE is_published = 1 ORDER BY published_at DESC')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<section class="section container">
    <h1>Blog</h1>
    <div class="grid blog-grid"><?php foreach ($posts as $post) { include __DIR__ . '/partials/post_card.php'; } ?></div>
</section>
<?php include __DIR__ . '/includes/footer.php';
