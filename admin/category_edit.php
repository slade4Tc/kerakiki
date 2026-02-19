<?php
require_once __DIR__ . '/../includes/admin_header.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM categories WHERE id=:id');
$stmt->execute(['id' => $id]);
$category = $stmt->fetch();

if (!$category) {
    exit('Not found');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        exit('CSRF');
    }

    $name = trim($_POST['name']);
    $baseSlug = slugify($_POST['slug'] ?: $name);
    $slug = generate_unique_slug('categories', $baseSlug, $id);
    $description = trim($_POST['description']);
    $sort_order = (int) ($_POST['sort_order'] ?? 0);
    $newImage = upload_image('image');
    $image = $newImage ?: $category['image'];

    db()->prepare('UPDATE categories SET name=:name,slug=:slug,description=:description,image=:image,sort_order=:sort_order WHERE id=:id')->execute(compact('name', 'slug', 'description', 'image', 'sort_order', 'id'));
    flash('success', 'Η κατηγορία ενημερώθηκε.');
    redirect('/admin/categories_list.php');
}
?>
<h1>Επεξεργασία κατηγορίας</h1>
<form method="post" enctype="multipart/form-data" class="admin-form">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <?php include __DIR__ . '/fields_category.php'; ?>
    <button type="submit">Ενημέρωση</button>
</form>
<?php require_once __DIR__ . '/../includes/admin_footer.php';
