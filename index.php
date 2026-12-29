<?php
require __DIR__ . '/inc/bootstrap.php';
$town = value(practice('town'));
$title = practice('name') . ($town ? ", dentist in $town" : ', family dentist');
$description = practice('summary');
require __DIR__ . '/inc/header.php';
?>
<section class="hero">
  <div class="hero-text">
    <h1>Dental care for the whole family<?= $town ? ' in ' . field(practice('town')) : '' ?></h1>
    <p><?= e(practice('name')) ?> has looked after patients since <?= e((string) practice('founded')) ?>, from a child’s first check-up to a full set of dentures.</p>
    <p class="actions">
<?php if (value(practice('phone'))): ?>
      <a class="button" href="tel:+<?= e(international(value(practice('phone')))) ?>">Call <?= e(value(practice('phone'))) ?></a>
<?php endif ?>
      <a class="button quiet" href="treatments.php">See our treatments</a>
    </p>
  </div>
  <img src="<?= e(practice('team_photos')['home']) ?>" alt="Dr Rotshidzwa Muade and Dr Ndivhoniswani Elphus Muade smiling beside the dental chair" width="1600" height="1000">
  <?= cloth('wide', 1440, 84, .62) ?>
  <?= cloth('narrow', 480, 34, .46) ?>
</section>

<section class="wrap people">
  <div class="people-intro">
    <h2>Thuso means help</h2>
    <p>That’s been the job since <?= e((string) practice('founded')) ?>, whether you’ve come with a sore tooth or a plan for braces. We’ll tell you what we see and what your choices are.</p>
    <p class="tagline"><?= e(practice('tagline')) ?></p>
    <p><a href="practice.php">More about the practice</a></p>
  </div>
  <?php require __DIR__ . '/inc/team.php' ?>
</section>

<section class="care">
  <div class="wrap">
    <h2>What we can help you with</h2>
    <div class="care-grid">
<?php foreach (treatments('groups') as $group => $links): ?>
      <div>
        <h3><?= e($group) ?></h3>
        <ul>
<?php foreach ($links as $anchor => $label): ?>
          <li><a href="treatments.php#<?= e($anchor) ?>"><?= e($label) ?></a></li>
<?php endforeach ?>
        </ul>
      </div>
<?php endforeach ?>
    </div>
  </div>
</section>

<section class="wrap coming">
  <h2>Coming to see us</h2>
  <div>
    <h3>Most visits need no booking</h3>
    <p>For toothache, check-ups, extractions and children’s visits, come in during opening hours.</p>
    <p><a href="treatments.php#general">Walk-in visits</a></p>
  </div>
  <div>
    <h3>Longer treatments are booked</h3>
    <p>Scaling, whitening, dentures, restorations and orthodontics take more time, so we set it aside for you.</p>
    <p><a class="button" href="book.php">Book a visit</a></p>
  </div>
</section>

<section class="visit">
  <div class="wrap visit-grid">
    <div>
      <h2>Find us</h2>
<?php if (shows(practice('address'))): ?>
      <p class="large"><?= field(practice('address')) ?></p>
<?php endif ?>
<?php if (shows(practice('phone'))): ?>
      <p class="large"><?= phone_link() ?></p>
<?php endif ?>
      <?= map_link() ?>
    </div>
    <?= hours_table() ?>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php';
