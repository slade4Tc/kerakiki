<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Αρχική';
$heroSlides = [
    ['image' => 'https://picsum.photos/1600/900?random=11', 'title' => 'Premium Χειροποίητα Κεριά Σόγιας', 'subtitle' => 'Αρωματικές δημιουργίες για χώρους με χαρακτήρα.'],
    ['image' => 'https://picsum.photos/1600/900?random=12', 'title' => 'Boutique Συλλογές KerakiKi', 'subtitle' => 'Minimal luxury αισθητική με καθαρές νότες αρώματος.'],
    ['image' => 'https://picsum.photos/1600/900?random=13', 'title' => 'Artisan Craftsmanship', 'subtitle' => 'Κάθε κερί χυτεύεται στο χέρι με φροντίδα και ποιότητα.'],
];

$featured = db()->query('SELECT * FROM candles WHERE featured = 1 AND is_active = 1 ORDER BY created_at DESC LIMIT 6')->fetchAll();
$newArrivals = db()->query('SELECT * FROM candles WHERE is_active = 1 ORDER BY created_at DESC LIMIT 6')->fetchAll();
$collections = db()->query('SELECT * FROM categories ORDER BY sort_order ASC, created_at DESC LIMIT 6')->fetchAll();
$posts = db()->query('SELECT * FROM posts WHERE is_published = 1 ORDER BY published_at DESC LIMIT 3')->fetchAll();

include __DIR__ . '/includes/header.php';
include __DIR__ . '/partials/hero.php';
?>
<section class="section container">
    <div class="section-head"><h2>Featured Candles</h2></div>
    <div class="grid cards-grid">
        <?php foreach ($featured as $candle) { include __DIR__ . '/partials/candle_card.php'; } ?>
    </div>
</section>

<section class="section container">
    <div class="section-head"><h2>Collections</h2></div>
    <div class="grid tiles-grid">
        <?php foreach ($collections as $cat): ?>
            <a class="tile reveal" href="/collection.php?slug=<?= e($cat['slug']) ?>" style="background-image:url('<?= e(media_url($cat['image'] ?? '', 'https://picsum.photos/700/500?random=22')) ?>')">
                <span><?= e($cat['name']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="section container">
    <div class="section-head"><h2>New Arrivals</h2></div>
    <div class="grid cards-grid">
        <?php foreach ($newArrivals as $candle) { include __DIR__ . '/partials/candle_card.php'; } ?>
    </div>
</section>

<section class="section container">
    <div class="section-head"><h2>Blog</h2></div>
    <div class="grid blog-grid">
        <?php foreach ($posts as $post) { include __DIR__ . '/partials/post_card.php'; } ?>
    </div>
</section>

<section class="section instagram-cta">
    <div class="container">
        <h2>Ακολούθησε το KerakiKi στο Instagram</h2>
        <a class="btn" href="<?= e(setting('instagram_url', '#')) ?>" target="_blank">Instagram</a>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php';
