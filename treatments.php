<?php
require __DIR__ . '/inc/bootstrap.php';
$title = 'Treatments at ' . practice('name');
$description = 'What happens at a scaling, whitening, denture, restoration or orthodontic visit and how to prepare.';
require __DIR__ . '/inc/header.php';
?>
<div class="page-head">
  <div class="wrap">
    <h1>Treatments</h1>
    <p>What we do, what happens at each visit and how to prepare.</p>
  </div>
</div>

<div class="section">
  <div class="wrap with-side">
    <nav class="side" aria-label="On this page">
      <ul>
        <li><a href="#general">General dentistry</a></li>
<?php foreach (treatments('booked') as $slug => $treatment): ?>
        <li><a href="#<?= e($slug) ?>"><?= e($treatment['name']) ?></a></li>
<?php endforeach ?>
      </ul>
    </nav>
    <div>
      <section class="treatment" id="general">
        <h2>General dentistry</h2>
        <p>Come in during opening hours. You don’t need a booking.</p>
        <dl class="walkin">
<?php foreach (treatments('walkin') as $slug => [$name, $text]): ?>
          <div id="<?= e($slug) ?>"><dt><?= e($name) ?></dt><dd><?= e($text) ?></dd></div>
<?php endforeach ?>
        </dl>
        <?= emergency_notice() ?>

      </section>
<?php foreach (treatments('booked') as $slug => $treatment): ?>
      <section class="treatment" id="<?= e($slug) ?>">
        <h2><?= e($treatment['name']) ?></h2>
        <p><?= e($treatment['what']) ?></p>
<?php if (isset($treatment['photo'])): ?>
        <img src="<?= e($treatment['photo']['file']) ?>" alt="<?= e($treatment['photo']['alt']) ?>" width="400" height="267" loading="lazy">
<?php endif ?>
        <div class="stages">
          <div><h3>At the visit</h3><p><?= e($treatment['visit']) ?></p></div>
          <div><h3>Before you come</h3><p><?= e($treatment['prep']) ?></p></div>
          <div><h3>Afterwards</h3><p><?= e($treatment['after']) ?></p></div>
        </div>
        <p><a class="button book" href="book.php?for=<?= e($slug) ?>">Book <?= e(mb_strtolower($treatment['short'])) ?></a></p>
        <p class="help">Or walk in during opening hours. You may have to wait.</p>
      </section>
<?php endforeach ?>
    </div>
  </div>
</div>
<?php require __DIR__ . '/inc/footer.php';
