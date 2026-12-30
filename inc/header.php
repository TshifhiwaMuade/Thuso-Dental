<?php
/** Expects $title and $description. Takes an optional $base. */
$page = basename($_SERVER['SCRIPT_NAME'], '.php');
$nav = ['index' => 'Home', 'about' => 'About us', 'treatments' => 'Treatments', 'contact' => 'Contact'];
$site_url = value(practice('url'));
// With a base address set, a bare #main would leave the current page.
$skip = (isset($base) ? '/' . ltrim($_SERVER['REQUEST_URI'] ?? '', '/\\') : '') . '#main';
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
<?php if ($site_url && $page !== '404'): ?>
<link rel="canonical" href="<?= e(rtrim($site_url, '/') . ($page === 'index' ? '/' : "/$page.php")) ?>">
<?php endif ?>
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<?php if ($site_url): ?>
<meta property="og:image" content="<?= e(rtrim($site_url, '/') . '/' . practice('team_photo')) ?>">
<?php endif ?>
<?php if ($page === 'index'): ?>
<script type="application/ld+json"><?= structured_data() ?></script>
<?php endif ?>
<meta name="theme-color" content="#ffffff">
<link rel="icon" href="assets/images/icon.png" type="image/png">
<link rel="preload" href="assets/fonts/red-hat-display.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="assets/fonts/red-hat-text.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="assets/css/theme.css">
<link rel="stylesheet" href="assets/css/site.css">
<script src="assets/js/menu.js"></script>
</head>
<body>
<a class="skip" href="<?= e($skip) ?>">Skip to content</a>
<?php if (practice('draft')): ?>
<p class="draft-note">Draft. Details with a <span class="tbc">dotted outline</span> still need the practice’s confirmation.</p>
<?php endif ?>
<div class="utility">
  <div class="wrap">
<?php if (shows(address())): ?>
    <p class="utility-address"><?= field(address()) ?></p>
<?php endif ?>
    <div class="utility-contact">
<?php if (shows(practice('hours'))): ?>
      <p class="utility-hours<?= practice('hours') instanceof Unconfirmed ? ' tbc-block' : '' ?>">
<?php
$open = [];
foreach (hours_by_range() as $days => $times) {
    if ($times !== 'Closed') {
        $open[] = e(preg_replace('/\b(\w{3})\w*day\b/', '$1', $days) . " $times");
    }
}
?>
        <?= $open ? '<span>' . implode('</span> <span>', $open) . '</span>' : '' ?>

      </p>
<?php endif ?>
<?php if (shows(practice('phone'))): ?>
      <p><?= phone_link() ?></p>
<?php endif ?>
    </div>
  </div>
</div>
<header class="site-header">
  <div class="wrap">
    <a class="brand" href="index.php"><img src="assets/images/logo.png" alt="<?= e(practice('name')) ?>, home" width="357" height="85"></a>
<?php if ($phone = value(practice('phone'))): ?>
    <a class="call-button<?= practice('phone') instanceof Unconfirmed ? ' tbc-block' : '' ?>" href="tel:+<?= e(international($phone)) ?>" aria-label="Call <?= e($phone) ?>">Call</a>
<?php endif ?>
    <button class="menu-button" type="button" aria-expanded="false" aria-controls="site-nav"><span class="menu-icon" aria-hidden="true"></span>Menu</button>
    <nav id="site-nav" aria-label="Main">
<?php foreach ($nav as $target => $label): ?>
      <a href="<?= $target ?>.php"<?= $page === $target ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
<?php endforeach ?>
      <a class="button book" href="book.php"<?= $page === 'book' ? ' aria-current="page"' : '' ?>>Book an appointment</a>
    </nav>
  </div>
</header>
<main id="main">
