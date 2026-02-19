<?php
require_once __DIR__ . '/../includes/admin_header.php';
if(isset($_GET['delete'])){db()->prepare('DELETE FROM posts WHERE id=:id')->execute(['id'=>(int)$_GET['delete']]);flash('success','Το post διαγράφηκε.');redirect('/admin/posts_list.php');}
$posts=db()->query('SELECT * FROM posts ORDER BY created_at DESC')->fetchAll();
?>
<h1>Posts</h1><a class="admin-btn" href="/admin/post_create.php">+ Νέο post</a>
<?php if($msg=flash('success')): ?><p class="success"><?= e($msg) ?></p><?php endif; ?>
<table><tr><th>ID</th><th>Τίτλος</th><th>Published</th><th>Ενέργειες</th></tr><?php foreach($posts as $p): ?><tr><td><?= (int)$p['id'] ?></td><td><?= e($p['title']) ?></td><td><?= (int)$p['is_published'] ?></td><td><a href="/admin/post_edit.php?id=<?= (int)$p['id'] ?>">Edit</a> | <a href="/admin/posts_list.php?delete=<?= (int)$p['id'] ?>" onclick="return confirm('Delete?')">Delete</a></td></tr><?php endforeach; ?></table>
<?php require_once __DIR__ . '/../includes/admin_footer.php';
