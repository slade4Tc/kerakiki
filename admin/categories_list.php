<?php
require_once __DIR__ . '/../includes/admin_header.php';
if (isset($_GET['delete'])) {
    db()->prepare('DELETE FROM categories WHERE id=:id')->execute(['id'=>(int)$_GET['delete']]);
    flash('success', 'Η κατηγορία διαγράφηκε.');
    redirect('/admin/categories_list.php');
}
$categories = db()->query('SELECT * FROM categories ORDER BY sort_order ASC')->fetchAll();
?>
<h1>Κατηγορίες</h1><a class="admin-btn" href="/admin/category_create.php">+ Νέα κατηγορία</a>
<?php if ($msg = flash('success')): ?><p class="success"><?= e($msg) ?></p><?php endif; ?>
<table><tr><th>ID</th><th>Όνομα</th><th>Slug</th><th>Ενέργειες</th></tr><?php foreach($categories as $c): ?><tr><td><?= (int)$c['id'] ?></td><td><?= e($c['name']) ?></td><td><?= e($c['slug']) ?></td><td><a href="/admin/category_edit.php?id=<?= (int)$c['id'] ?>">Edit</a> | <a href="/admin/categories_list.php?delete=<?= (int)$c['id'] ?>" onclick="return confirm('Delete?')">Delete</a></td></tr><?php endforeach; ?></table>
<?php require_once __DIR__ . '/../includes/admin_footer.php';
