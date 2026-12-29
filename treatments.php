<?php
require __DIR__ . '/inc/bootstrap.php';
$title = 'Treatments at ' . practice('name');
$description = 'What happens at a scaling, whitening, denture, restoration or orthodontic visit, how to prepare, and which visits need no booking.';
require __DIR__ . '/inc/header.php';
?>
<div class="page-head">
  <h1>Treatments</h1>
  <p>What we do, what happens at each visit and how to prepare.</p>
  <nav class="jump" aria-label="On this page">
    <a href="#general">General dentistry</a>
<?php foreach (treatments('booked') as $slug => $treatment): ?>
    <a href="#<?= e($slug) ?>"><?= e($treatment['short']) ?></a>
<?php endforeach ?>
  </nav>
</div>

<section class="board general" id="general">
  <div class="panel white">
    <h2>General dentistry</h2>
    <p class="lead">No booking needed. Walk in during <a href="#visit">opening hours</a>.</p>
  </div>
  <dl class="panel sky">
<?php foreach (treatments('walkin') as $slug => [$name, $text]): ?>
    <div id="<?= e($slug) ?>"><dt><?= e($name) ?></dt><dd><?= e($text) ?></dd></div>
<?php endforeach ?>
  </dl>
  <p class="panel red urgent"><strong>Go to a hospital, not to us,</strong> if swelling makes it hard to breathe or swallow, or if bleeding won’t stop. Call 112 from a cellphone or 10177 for an ambulance.</p>
</section>

<?php foreach (treatments('booked') as $slug => $treatment): ?>
<section class="board treatment" id="<?= e($slug) ?>">
  <div class="panel <?= e($treatment['paint']) ?>">
    <h2><?= e($treatment['name']) ?></h2>
    <p><?= e($treatment['what']) ?></p>
    <p class="last"><a class="button" href="book.php?for=<?= e($slug) ?>">Book <?= e(mb_strtolower($treatment['short'])) ?></a></p>
  </div>
  <dl class="panel <?= $treatment['paint'] === 'white' ? 'sky' : 'white' ?>">
    <div><dt>At the visit</dt><dd><?= e($treatment['visit']) ?></dd></div>
    <div><dt>Before you come</dt><dd><?= e($treatment['prep']) ?></dd></div>
    <div><dt>Afterwards</dt><dd><?= e($treatment['after']) ?></dd></div>
  </dl>
<?php if (isset($treatment['photo'])): ?>
  <img src="<?= e($treatment['photo']['file']) ?>" alt="<?= e($treatment['photo']['alt']) ?>" width="400" height="267" loading="lazy">
<?php endif ?>
</section>
<?php endforeach ?>
<?php require __DIR__ . '/inc/footer.php';
