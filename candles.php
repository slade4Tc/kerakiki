<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Κατάλογος Κεριών';
$search = trim($_GET['q'] ?? '');
$categoryId = (int) ($_GET['category_id'] ?? 0);
$categories = db()->query('SELECT * FROM categories ORDER BY sort_order ASC')->fetchAll();

$sql = 'SELECT c.*, cat.name as category_name FROM candles c LEFT JOIN categories cat ON cat.id = c.category_id WHERE c.is_active = 1';
$params = [];
if ($search !== '') {
    $sql .= ' AND (c.title LIKE :search OR c.scent_notes LIKE :search)';
    $params['search'] = '%' . $search . '%';
}
if ($categoryId > 0) {
    $sql .= ' AND c.category_id = :cat';
    $params['cat'] = $categoryId;
}
$sql .= ' ORDER BY c.created_at DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$candles = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<section class="section container">
    <h1>Όλα τα κεριά</h1>
    <form class="filters" method="get">
        <input type="search" name="q" placeholder="Αναζήτηση αρώματος ή τίτλου" value="<?= e($search) ?>">
        <select name="category_id">
            <option value="0">Όλες οι κατηγορίες</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id'] ?>" <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn" type="submit">Φιλτράρισμα</button>
    </form>
    <div class="grid cards-grid">
        <?php foreach ($candles as $candle) { include __DIR__ . '/partials/candle_card.php'; } ?>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php';
