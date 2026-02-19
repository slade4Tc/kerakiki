<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$stmt = db()->prepare('SELECT * FROM candles WHERE slug = :slug AND is_active = 1 LIMIT 1');
$stmt->execute(['slug' => $slug]);
$candle = $stmt->fetch();
if (!$candle) {
    http_response_code(404);
    exit('Το κερί δεν βρέθηκε.');
}
$pageTitle = $candle['title'];
$imagesStmt = db()->prepare('SELECT * FROM candle_images WHERE candle_id = :id ORDER BY sort_order ASC, id ASC');
$imagesStmt->execute(['id' => $candle['id']]);
$images = $imagesStmt->fetchAll();
$relatedStmt = db()->prepare('SELECT * FROM candles WHERE category_id = :category_id AND id != :id AND is_active = 1 LIMIT 4');
$relatedStmt->execute(['category_id' => $candle['category_id'], 'id' => $candle['id']]);
$related = $relatedStmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<section class="section container detail-layout">
    <div>
        <img class="detail-main" src="<?= e(media_url($candle['cover_image'] ?? '', 'https://picsum.photos/900/1000')) ?>" alt="<?= e($candle['title']) ?>">
        <?php if ($images): ?><div class="thumbs"><?php foreach ($images as $img): ?><img loading="lazy" src="<?= e(media_url($img['image_path'] ?? '')) ?>" alt="thumb"><?php endforeach; ?></div><?php endif; ?>
    </div>
    <article>
        <h1><?= e($candle['title']) ?></h1>
        <p><?= nl2br(e($candle['description'])) ?></p>
        <ul class="specs">
            <li><strong>Νότες:</strong> <?= e($candle['scent_notes']) ?></li>
            <li><strong>Υλικά:</strong> <?= e($candle['materials']) ?></li>
            <li><strong>Χρόνος καύσης:</strong> <?= e($candle['burn_time']) ?></li>
            <li><strong>Μέγεθος:</strong> <?= e($candle['size']) ?></li>
        </ul>
        <a class="btn" href="/contact.php?subject=<?= urlencode('Ενδιαφέρομαι για το κερί: ' . $candle['title']) ?>">Ρώτα διαθεσιμότητα / Παράγγειλε κατόπιν επικοινωνίας</a>
    </article>
</section>
<section class="section container">
    <h2>Σχετικά κεριά</h2>
    <div class="grid cards-grid"><?php foreach ($related as $candle) { include __DIR__ . '/partials/candle_card.php'; } ?></div>
</section>
<?php include __DIR__ . '/includes/footer.php';
