<?php
require_once __DIR__ . '/auth.php';
require_auth();
?>
<!doctype html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | KerakiKi</title>
    <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body>
<div class="admin-layout">
    <aside>
        <h2>KerakiKi Admin</h2>
        <a href="/admin/index.php">Dashboard</a>
        <a href="/admin/candles_list.php">Κεριά</a>
        <a href="/admin/categories_list.php">Κατηγορίες</a>
        <a href="/admin/posts_list.php">Posts</a>
        <a href="/admin/settings.php">Ρυθμίσεις</a>
        <a href="/admin/logout.php">Αποσύνδεση</a>
    </aside>
    <section class="admin-content">
