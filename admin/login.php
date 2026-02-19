<?php
require_once __DIR__ . '/../includes/auth.php';

if (is_admin_logged_in()) {
    redirect('/admin/index.php');
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $error = 'Μη έγκυρο αίτημα.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        if (attempt_login($username, $password)) {
            redirect('/admin/index.php');
        }
        $error = 'Λάθος στοιχεία σύνδεσης.';
    }
}
?>
<!doctype html>
<html lang="el"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login | KerakiKi</title><link rel="stylesheet" href="/assets/css/admin.css"></head>
<body class="login-page"><form method="post" class="login-box"><h1>KerakiKi Admin</h1><?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Username<input name="username" required></label><label>Password<input type="password" name="password" required></label><button type="submit">Σύνδεση</button></form></body></html>
