<?php
require_once __DIR__ . '/../includes/admin_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        exit('CSRF');
    }

    $name = trim($_POST['name']);
    $baseSlug = slugify($_POST['slug'] ?: $name);
    $slug = generate_unique_slug('categories', $baseSlug);
    $description = trim($_POST['description']);
    $sort_order = (int) ($_POST['sort_order'] ?? 0);
    $image = upload_image('image');

    db()->prepare('INSERT INTO categories (name,slug,description,image,sort_order) VALUES (:name,:slug,:description,:image,:sort_order)')->execute(compact('name', 'slug', 'description', 'image', 'sort_order'));
    flash('success', 'Η κατηγορία δημιουργήθηκε.');
    redirect('/admin/categories_list.php');
}
?>
<h1>Νέα κατηγορία</h1>
<form method="post" enctype="multipart/form-data" class="admin-form">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <?php include __DIR__ . '/fields_category.php'; ?>
    <button type="submit">Αποθήκευση</button>
</form>
<?php require_once __DIR__ . '/../includes/admin_footer.php';
