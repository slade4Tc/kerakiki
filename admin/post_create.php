<?php
require_once __DIR__ . '/../includes/admin_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        exit('CSRF');
    }

    $title = trim($_POST['title']);
    $baseSlug = slugify($_POST['slug'] ?: $title);
    $slug = generate_unique_slug('posts', $baseSlug);
    $excerpt = trim($_POST['excerpt']);
    $content = $_POST['content'] ?? '';
    $cover_image = upload_image('cover_image');
    $is_published = isset($_POST['is_published']) ? 1 : 0;
    $published_at = $is_published ? date('Y-m-d H:i:s') : null;

    db()->prepare('INSERT INTO posts (title,slug,excerpt,content,cover_image,is_published,published_at) VALUES (:title,:slug,:excerpt,:content,:cover_image,:is_published,:published_at)')->execute(compact('title', 'slug', 'excerpt', 'content', 'cover_image', 'is_published', 'published_at'));
    flash('success', 'Το post δημιουργήθηκε.');
    redirect('/admin/posts_list.php');
}
?>
<h1>Νέο post</h1>
<form method="post" enctype="multipart/form-data" class="admin-form">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <?php include __DIR__ . '/fields_post.php'; ?>
    <button type="submit">Αποθήκευση</button>
</form>
<?php require_once __DIR__ . '/../includes/admin_footer.php';
