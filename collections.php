<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Συλλογές';
$categories = db()->query('SELECT * FROM categories ORDER BY sort_order ASC, created_at DESC')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<section class="section container">
    <h1>Συλλογές</h1>
    <div class="grid tiles-grid">
        <?php foreach ($categories as $cat): ?>
            <a class="tile reveal" href="/collection.php?slug=<?= e($cat['slug']) ?>" style="background-image:url('<?= e(media_url($cat['image'] ?? '', 'https://picsum.photos/600/450')) ?>')">
                <span><?= e($cat['name']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php';
