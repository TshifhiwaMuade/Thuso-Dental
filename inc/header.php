<?php
/** Expects $title and $description. Takes an optional $base. */
$page = basename($_SERVER['SCRIPT_NAME'], '.php');
$nav = ['treatments' => 'Treatments', 'practice' => 'The practice'];
$site_url = value(practice('url'));
?>
<!DOCTYPE html>
<html lang="en-ZA">
<head>
<meta charset="UTF-8">
<?php if (isset($base)): ?>
<base href="<?= e($base) ?>">
<?php endif ?>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<?php if (practice('draft')): ?>
<meta name="robots" content="noindex">
<?php endif ?>
<?php if ($site_url): ?>
<link rel="canonical" href="<?= e(rtrim($site_url, '/') . ($page === 'index' ? '/' : "/$page.php")) ?>">
<?php endif ?>
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<?php if ($site_url): ?>
<meta property="og:image" content="<?= e(rtrim($site_url, '/') . '/' . practice('team_photos')['home']) ?>">
<?php endif ?>
<?php if ($page === 'index'): ?>
<script type="application/ld+json"><?= structured_data() ?></script>
<?php endif ?>
<meta name="theme-color" content="#ffffff">
<link rel="icon" href="assets/images/icon.png" type="image/png">
<link rel="preload" href="assets/fonts/anybody.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="assets/css/theme.css">
<link rel="stylesheet" href="assets/css/site.css">
</head>
<body class="page-<?= e($page) ?>">
<a class="skip" href="#main">Skip to content</a>
<?php if (practice('draft')): ?>
<p class="draft-note">Draft. Details with a <span class="tbc">dotted outline</span> still need the practice’s confirmation.</p>
<?php endif ?>
<header class="site-header">
  <a class="brand" href="index.php"><img src="assets/images/logo.png" alt="<?= e(practice('name')) ?>, home" width="357" height="85"></a>
  <nav aria-label="Main">
<?php foreach ($nav as $target => $label): ?>
    <a href="<?= $target ?>.php"<?= $page === $target ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
<?php endforeach ?>
    <a class="button" href="book.php"<?= $page === 'book' ? ' aria-current="page"' : '' ?>>Book</a>
  </nav>
</header>
<main id="main">
