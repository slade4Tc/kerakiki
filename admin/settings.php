<?php
require_once __DIR__ . '/../includes/admin_header.php';
$stmt = db()->query('SELECT * FROM settings WHERE id=1 LIMIT 1');
$settings = $stmt->fetch() ?: ['id'=>1,'site_title'=>'KerakiKi','site_tagline'=>'','contact_email'=>'','instagram_url'=>'','whatsapp_url'=>'','facebook_url'=>''];
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!verify_csrf_token($_POST['csrf_token']??null)) exit('CSRF');
    $site_title=trim($_POST['site_title']);$site_tagline=trim($_POST['site_tagline']);$contact_email=trim($_POST['contact_email']);$instagram_url=trim($_POST['instagram_url']);$whatsapp_url=trim($_POST['whatsapp_url']);$facebook_url=trim($_POST['facebook_url']);
    db()->prepare('REPLACE INTO settings (id,site_title,site_tagline,contact_email,instagram_url,whatsapp_url,facebook_url) VALUES (1,:site_title,:site_tagline,:contact_email,:instagram_url,:whatsapp_url,:facebook_url)')->execute(compact('site_title','site_tagline','contact_email','instagram_url','whatsapp_url','facebook_url'));
    flash('success','Οι ρυθμίσεις αποθηκεύτηκαν.');redirect('/admin/settings.php');
}
?>
<h1>Ρυθμίσεις</h1><?php if($msg=flash('success')): ?><p class="success"><?= e($msg) ?></p><?php endif; ?>
<form method="post" class="admin-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Site title<input name="site_title" value="<?= e($settings['site_title']) ?>"></label>
<label>Tagline<input name="site_tagline" value="<?= e($settings['site_tagline']) ?>"></label>
<label>Contact email<input name="contact_email" value="<?= e($settings['contact_email']) ?>"></label>
<label>Instagram URL<input name="instagram_url" value="<?= e($settings['instagram_url']) ?>"></label>
<label>WhatsApp URL<input name="whatsapp_url" value="<?= e($settings['whatsapp_url']) ?>"></label>
<label>Facebook URL<input name="facebook_url" value="<?= e($settings['facebook_url']) ?>"></label>
<button type="submit">Αποθήκευση</button></form>
<?php require_once __DIR__ . '/../includes/admin_footer.php';
