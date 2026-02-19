<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? setting('site_title', 'KerakiKi');
$siteTagline = setting('site_tagline', 'Χειροποίητα κεριά σόγιας με boutique αισθητική');
?>
<!doctype html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | KerakiKi</title>
    <meta name="description" content="<?= e($siteTagline) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?> | KerakiKi">
    <meta property="og:description" content="<?= e($siteTagline) ?>">
    <meta property="og:type" content="website">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="/index.php">KerakiKi</a>
        <nav>
            <a href="/candles.php">Κεριά</a>
            <a href="/collections.php">Συλλογές</a>
            <a href="/blog.php">Blog</a>
            <a href="/about.php">Σχετικά</a>
            <a href="/contact.php">Επικοινωνία</a>
        </nav>
    </div>
</header>
<main>
