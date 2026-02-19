<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
$slug = $_GET['slug'] ?? '';
$stmt = db()->prepare('SELECT * FROM categories WHERE slug = :slug LIMIT 1');
$stmt->execute(['slug' => $slug]);
$category = $stmt->fetch();
if (!$category) {
    http_response_code(404);
    exit('Η συλλογή δεν βρέθηκε.');
}
$pageTitle = $category['name'];
$candlesStmt = db()->prepare('SELECT * FROM candles WHERE category_id = :id AND is_active = 1 ORDER BY created_at DESC');
$candlesStmt->execute(['id' => $category['id']]);
$candles = $candlesStmt->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<section class="section container">
    <h1><?= e($category['name']) ?></h1>
    <p><?= e($category['description']) ?></p>
    <div class="grid cards-grid"><?php foreach ($candles as $candle) { include __DIR__ . '/partials/candle_card.php'; } ?></div>
</section>
<?php include __DIR__ . '/includes/footer.php';
