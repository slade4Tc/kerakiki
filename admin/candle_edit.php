<?php
require_once __DIR__ . '/../includes/admin_header.php';

$id = (int) ($_GET['id'] ?? 0);
$categories = db()->query('SELECT * FROM categories ORDER BY sort_order ASC')->fetchAll();
$stmt = db()->prepare('SELECT * FROM candles WHERE id=:id');
$stmt->execute(['id' => $id]);
$candle = $stmt->fetch();

if (!$candle) {
    exit('Not found');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        exit('CSRF');
    }

    $title = trim($_POST['title']);
    $baseSlug = slugify($_POST['slug'] ?: $title);
    $slug = generate_unique_slug('candles', $baseSlug, $id);
    $description = trim($_POST['description']);
    $short_description = trim($_POST['short_description']);
    $category_id = (int) $_POST['category_id'];
    $scent_notes = trim($_POST['scent_notes']);
    $materials = trim($_POST['materials']);
    $burn_time = trim($_POST['burn_time']);
    $size = trim($_POST['size']);
    $featured = isset($_POST['featured']) ? 1 : 0;
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $newImage = upload_image('cover_image');
    $cover_image = $newImage ?: $candle['cover_image'];

    $up = db()->prepare('UPDATE candles SET title=:title,slug=:slug,description=:description,short_description=:short_description,category_id=:category_id,scent_notes=:scent_notes,materials=:materials,burn_time=:burn_time,size=:size,featured=:featured,is_active=:is_active,cover_image=:cover_image,updated_at=NOW() WHERE id=:id');
    $up->execute(compact('title', 'slug', 'description', 'short_description', 'category_id', 'scent_notes', 'materials', 'burn_time', 'size', 'featured', 'is_active', 'cover_image', 'id'));

    flash('success', 'Το κερί ενημερώθηκε.');
    redirect('/admin/candles_list.php');
}
?>
<h1>Επεξεργασία κεριού</h1>
<form method="post" enctype="multipart/form-data" class="admin-form">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <?php include __DIR__ . '/fields_candle.php'; ?>
    <button type="submit">Ενημέρωση</button>
</form>
<?php require_once __DIR__ . '/../includes/admin_footer.php';
