<?php
require_once __DIR__ . '/../includes/admin_header.php';
if (isset($_GET['delete'])) {
    $stmt = db()->prepare('DELETE FROM candles WHERE id = :id');
    $stmt->execute(['id' => (int) $_GET['delete']]);
    flash('success', 'Το κερί διαγράφηκε.');
    redirect('/admin/candles_list.php');
}
$candles = db()->query('SELECT c.*, cat.name as category_name FROM candles c LEFT JOIN categories cat ON cat.id=c.category_id ORDER BY c.created_at DESC')->fetchAll();
?>
<h1>Κεριά</h1><a class="admin-btn" href="/admin/candle_create.php">+ Νέο κερί</a>
<?php if ($msg = flash('success')): ?><p class="success"><?= e($msg) ?></p><?php endif; ?>
<table><tr><th>ID</th><th>Τίτλος</th><th>Κατηγορία</th><th>Featured</th><th>Ενέργειες</th></tr>
<?php foreach ($candles as $c): ?><tr><td><?= (int)$c['id'] ?></td><td><?= e($c['title']) ?></td><td><?= e($c['category_name']) ?></td><td><?= (int)$c['featured'] ?></td><td><a href="/admin/candle_edit.php?id=<?= (int)$c['id'] ?>">Edit</a> | <a href="/admin/candles_list.php?delete=<?= (int)$c['id'] ?>" onclick="return confirm('Delete?')">Delete</a></td></tr><?php endforeach; ?></table>
<?php require_once __DIR__ . '/../includes/admin_footer.php';
