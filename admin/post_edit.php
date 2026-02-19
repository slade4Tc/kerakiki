<?php
require_once __DIR__ . '/../includes/admin_header.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM posts WHERE id=:id');
$stmt->execute(['id' => $id]);
$post = $stmt->fetch();

if (!$post) {
    exit('Not found');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        exit('CSRF');
    }

    $title = trim($_POST['title']);
    $baseSlug = slugify($_POST['slug'] ?: $title);
    $slug = generate_unique_slug('posts', $baseSlug, $id);
    $excerpt = trim($_POST['excerpt']);
    $content = $_POST['content'] ?? '';
    $newImage = upload_image('cover_image');
    $cover_image = $newImage ?: $post['cover_image'];
    $is_published = isset($_POST['is_published']) ? 1 : 0;
    $published_at = $is_published ? ($post['published_at'] ?: date('Y-m-d H:i:s')) : null;

    db()->prepare('UPDATE posts SET title=:title,slug=:slug,excerpt=:excerpt,content=:content,cover_image=:cover_image,is_published=:is_published,published_at=:published_at,updated_at=NOW() WHERE id=:id')->execute(compact('title', 'slug', 'excerpt', 'content', 'cover_image', 'is_published', 'published_at', 'id'));
    flash('success', 'Το post ενημερώθηκε.');
    redirect('/admin/posts_list.php');
}
?>
<h1>Επεξεργασία post</h1>
<form method="post" enctype="multipart/form-data" class="admin-form">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <?php include __DIR__ . '/fields_post.php'; ?>
    <button type="submit">Ενημέρωση</button>
</form>
<?php require_once __DIR__ . '/../includes/admin_footer.php';
