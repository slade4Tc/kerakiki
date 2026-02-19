<?php
require_once __DIR__ . '/../includes/admin_header.php';
$counts = [
    'candles' => db()->query('SELECT COUNT(*) FROM candles')->fetchColumn(),
    'categories' => db()->query('SELECT COUNT(*) FROM categories')->fetchColumn(),
    'posts' => db()->query('SELECT COUNT(*) FROM posts')->fetchColumn(),
    'messages' => db()->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn(),
];
?>
<h1>Dashboard</h1>
<div class="stats"><?php foreach ($counts as $label => $count): ?><div class="stat"><h3><?= e(ucfirst($label)) ?></h3><p><?= (int) $count ?></p></div><?php endforeach; ?></div>
<?php require_once __DIR__ . '/../includes/admin_footer.php';
