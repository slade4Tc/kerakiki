<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

function attempt_login(string $username, string $password): bool
{
    $stmt = db()->prepare('SELECT * FROM users WHERE username = :username LIMIT 1');
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        return false;
    }

    $_SESSION['admin_user'] = [
        'id' => $user['id'],
        'username' => $user['username'],
    ];

    return true;
}

function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_user']);
}

function require_auth(): void
{
    if (!is_admin_logged_in()) {
        redirect('/admin/login.php');
    }
}

function logout_admin(): void
{
    unset($_SESSION['admin_user']);
    session_regenerate_id(true);
}
