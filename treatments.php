<?php
require __DIR__ . '/inc/bootstrap.php';
$town = value(practice('town'));
$title = 'Dental treatments' . ($town ? " in $town" : '') . ' | ' . practice('name');
$description = 'What happens at a scaling, whitening, denture, filling, crown, bridge or braces visit and how to prepare.';
require __DIR__ . '/inc/header.php';
?>
<div class="page-head">
  <div class="wrap">
    <h1>Treatments</h1>
    <p>What we do, what happens at each visit and how to prepare.</p>
    <nav class="jump" aria-label="On this page">
      <ul>
        <li><a href="#toothache">Toothache</a></li>
        <li><a href="#general">General dentistry</a></li>
<?php foreach (treatments('booked') as $slug => $treatment): ?>
        <li><a href="#<?= e($slug) ?>"><?= e($treatment['name']) ?></a></li>
<?php endforeach ?>
      </ul>
    </nav>
  </div>
</div>

<section class="section" id="general">
  <div class="wrap">
    <h2>General dentistry</h2>
    <p>Come in during opening hours. You don’t need a booking.</p>
    <dl class="walkin">
<?php foreach (treatments('walkin') as $slug => [$name, $text]): ?>
      <div id="<?= e($slug) ?>"><dt><?= e($name) ?></dt><dd><?= e($text) ?></dd></div>
<?php endforeach ?>
    </dl>
    <?= emergency_notice() ?>

  </div>
</section>

<section class="section tint">
  <div class="wrap">
    <h2>Treatments that take longer</h2>
    <p>Walk in for any of these during opening hours, or book a time so you don’t have to wait. We’ll go over the cost with you before we start.</p>
    <div class="treatments">
<?php foreach (treatments('booked') as $slug => $treatment): ?>
      <article class="treatment" id="<?= e($slug) ?>">
        <div class="treatment-art">
          <img src="assets/images/treatments/<?= e($slug) ?>.svg" alt="" width="480" height="360" loading="lazy">
        </div>
        <div class="treatment-text">
          <h3><?= e($treatment['name']) ?></h3>
          <p><?= e($treatment['what']) ?></p>
          <dl>
            <div><dt>At the visit</dt><dd><?= e($treatment['visit']) ?></dd></div>
            <div><dt>Before you come</dt><dd><?= e($treatment['prep']) ?></dd></div>
            <div><dt>Afterwards</dt><dd><?= e($treatment['after']) ?></dd></div>
          </dl>
          <a class="button outline" href="book.php?for=<?= e($slug) ?>">Book <?= e(mb_strtolower($treatment['short'])) ?></a>
        </div>
      </article>
<?php endforeach ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php';
