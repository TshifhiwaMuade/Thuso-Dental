<?php
require __DIR__ . '/inc/bootstrap.php';
$town = value(practice('town'));
$title = practice('name') . ($town ? ", dentist in $town" : ', family dentist');
$description = practice('summary');
require __DIR__ . '/inc/header.php';
?>
<section class="fascia">
  <p class="sign" aria-hidden="true"><?= e(practice('sign')) ?></p>
  <h1>Dental care for the whole family<?= $town ? ' in ' . field(practice('town')) : '' ?></h1>
</section>

<section class="board welcome" aria-label="Welcome">
  <p class="panel red slogan"><span><?= e(practice('slogan')) ?></span> <strong>since <?= e((string) practice('founded')) ?></strong></p>
<?php if (shows(practice('hours'))): ?>
  <dl class="panel sky door-hours">
<?php foreach (hours_by_range() as $days => $times): if ($times === 'Closed') continue; ?>
    <div><dt><?= e($days) ?></dt><dd><?= e($times) ?></dd></div>
<?php endforeach ?>
  </dl>
<?php endif ?>
  <div class="panel white">
    <p class="lead">Most visits need no booking. Come in during opening hours.</p>
    <p class="actions">
<?php if (value(practice('phone'))): ?>
      <a class="button" href="tel:+<?= e(international(value(practice('phone')))) ?>">Call <?= e(value(practice('phone'))) ?></a>
<?php endif ?>
      <a class="button quiet" href="treatments.php">See our treatments</a>
    </p>
  </div>
</section>

<section class="people" aria-label="The doctors">
  <?php require __DIR__ . '/inc/team.php' ?>
</section>

<section class="board care" aria-label="Treatments">
<?php foreach (treatments('groups') as $group => $details): ?>
  <div class="panel <?= e($details['paint']) ?>">
    <h2><?= e($group) ?></h2>
    <ul>
<?php foreach ($details['links'] as $anchor => $label): ?>
      <li><a href="treatments.php#<?= e($anchor) ?>"><?= e($label) ?></a></li>
<?php endforeach ?>
    </ul>
  </div>
<?php endforeach ?>
  <img src="assets/images/photos/braces-model.jpg" alt="A model of teeth with metal braces, on the counter at the practice" width="400" height="267" loading="lazy">
</section>

<section class="board coming" aria-label="Walk in or book">
  <div class="panel white">
    <h2>Walk in</h2>
    <p class="lead">For toothache, check-ups, extractions and children’s visits, come in during opening hours.</p>
  </div>
  <div class="panel sky">
    <h3>Book the longer ones</h3>
    <p>Scaling, whitening, dentures, restorations and orthodontics take more time, so we set it aside for you.</p>
    <p class="last"><a class="button red" href="book.php">Book a visit</a></p>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php';
