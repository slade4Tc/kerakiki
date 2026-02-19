<?php
require_once __DIR__ . '/../includes/admin_header.php';

$categories = db()->query('SELECT * FROM categories ORDER BY sort_order ASC')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        exit('CSRF');
    }

    $title = trim($_POST['title']);
    $baseSlug = slugify($_POST['slug'] ?: $title);
    $slug = generate_unique_slug('candles', $baseSlug);
    $description = trim($_POST['description']);
    $short_description = trim($_POST['short_description']);
    $category_id = (int) $_POST['category_id'];
    $scent_notes = trim($_POST['scent_notes']);
    $materials = trim($_POST['materials']);
    $burn_time = trim($_POST['burn_time']);
    $size = trim($_POST['size']);
    $featured = isset($_POST['featured']) ? 1 : 0;
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $cover_image = upload_image('cover_image');

    $stmt = db()->prepare('INSERT INTO candles (title,slug,description,short_description,category_id,scent_notes,materials,burn_time,size,featured,is_active,cover_image) VALUES (:title,:slug,:description,:short_description,:category_id,:scent_notes,:materials,:burn_time,:size,:featured,:is_active,:cover_image)');
    $stmt->execute(compact('title', 'slug', 'description', 'short_description', 'category_id', 'scent_notes', 'materials', 'burn_time', 'size', 'featured', 'is_active', 'cover_image'));

    flash('success', 'Το κερί δημιουργήθηκε.');
    redirect('/admin/candles_list.php');
}
?>
<h1>Νέο κερί</h1>
<form method="post" enctype="multipart/form-data" class="admin-form">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <?php include __DIR__ . '/fields_candle.php'; ?>
    <button type="submit">Αποθήκευση</button>
</form>
<?php require_once __DIR__ . '/../includes/admin_footer.php';
