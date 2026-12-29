<?php
require __DIR__ . '/inc/bootstrap.php';
$town = value(practice('town'));
$title = practice('name') . ($town ? ", dentist in $town" : ', family dentist');
$description = practice('summary');
require __DIR__ . '/inc/header.php';
?>
<section class="hero">
  <div class="hero-text">
    <h1><span>Walk in for most things.</span> <span>Book the long ones.</span></h1>
    <p>Some treatments need a good stretch of time in the chair. Book those and we’ll keep the time for you, so everyone waits less.</p>
    <p class="actions"><a class="button" href="book.php">Book a visit</a> <a class="button quiet" href="#which">Do I need to book?</a></p>
  </div>
  <?= cloth('wide', 1440, 150, 66, 30) ?>
  <?= cloth('narrow', 480, 44, 52, 23) ?>
</section>

<section class="which wrap" id="which">
  <h2>Do I need to book?</h2>
  <div class="which-grid">
    <div class="walkin">
      <h3>No, come in</h3>
      <p>We see walk-in patients during opening hours.</p>
      <ul class="threads">
<?php foreach (treatments('walkin') as [$name]): ?>
        <li><?= e($name) ?></li>
<?php endforeach ?>
      </ul>
      <p><a href="treatments.php#walk-in">More about walk-in visits</a></p>
    </div>
    <div class="booked">
      <h3>Yes, book these five</h3>
      <p>Choose one to send a booking request.</p>
      <ul class="bands">
<?php foreach (treatments('booked') as $slug => $treatment): ?>
        <li><a class="band <?= e($treatment['cloth']) ?>" href="book.php?for=<?= e($slug) ?>"><strong><?= e($treatment['name']) ?></strong><span><?= e($treatment['line']) ?></span></a></li>
<?php endforeach ?>
      </ul>
      <p><a href="treatments.php">What happens at each one</a></p>
    </div>
  </div>
</section>

<section class="steps">
  <div class="wrap">
    <h2>How booking works</h2>
    <ol>
      <li><h3>You send a request</h3><p>Pick the treatment, a date and a time of day that suits you.</p></li>
      <li><h3>We contact you</h3><p><?= shows(practice('reply_time')) ? 'Within ' . field(practice('reply_time')) . ' we agree' : 'We agree' ?> on an exact time. Nothing is fixed until then.</p></li>
      <li><h3>The chair is yours</h3><p>That time is set aside for your treatment.</p></li>
    </ol>
  </div>
</section>

<section class="wrap people">
  <div class="people-intro">
    <h2>Thuso means help</h2>
    <p>That’s the job, whether you’ve come with a sore tooth or a plan for braces. We’ll tell you what we see and what your choices are.</p>
    <p class="tagline"><?= e(practice('tagline')) ?></p>
    <p><a href="practice.php">Meet the practice</a></p>
  </div>
  <?php $photo = 'home'; require __DIR__ . '/inc/team.php' ?>
</section>

<section class="visit">
  <div class="wrap visit-grid">
    <div>
      <h2>Come and see us</h2>
<?php if (shows(practice('address'))): ?>
      <p class="large"><?= field(practice('address')) ?></p>
<?php endif ?>
<?php if (shows(practice('phone'))): ?>
      <p class="large"><?= phone_link() ?></p>
<?php endif ?>
    </div>
    <?= hours_table() ?>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php';
