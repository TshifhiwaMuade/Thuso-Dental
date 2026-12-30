<?php
require __DIR__ . '/inc/bootstrap.php';
$town = value(practice('town'));
$title = practice('name') . ($town ? ", dentist in $town" : ', family dentist');
$description = practice('summary');
require __DIR__ . '/inc/header.php';

$founded = e((string) practice('founded'));
$team = practice('team');
?>
<div class="hero tint">
  <div class="wrap">
    <div class="hero-text">
      <h1><?= e(practice('slogan')) ?> since <?= $founded ?></h1>
      <p><?= e(practice('name')) ?> is a family dental practice<?= shows(practice('town')) ? ' in ' . field(practice('town')) : '' ?>. We look after children, adults and grandparents, from check-ups and toothache to dentures and braces.</p>
      <p class="actions">
<?php if ($phone = value(practice('phone'))): ?>
        <a class="button" href="tel:+<?= e(international($phone)) ?>">Call <?= field(practice('phone')) ?></a>
<?php endif ?>
        <a class="button outline" href="treatments.php">See our treatments</a>
      </p>
    </div>
    <div class="portraits">
<?php foreach ($team as $person): ?>
      <figure>
        <img src="<?= e($person['photo']) ?>" alt="<?= e(value($person['name']) ?? '') ?>" width="384" height="480">
        <figcaption>
<?php if (shows($person['name'])): ?>
          <strong><?= field($person['name']) ?></strong>
<?php endif ?>
<?php if (shows($person['role'])): ?>
          <span><?= field($person['role']) ?></span>
<?php endif ?>
<?php if (shows($person['practice_number'])): ?>
          <span>Practice number <?= field($person['practice_number']) ?></span>
<?php endif ?>
        </figcaption>
      </figure>
<?php endforeach ?>
    </div>
  </div>
</div>

<div class="wrap">
  <div class="facts">
<?php if (shows(practice('hours'))): ?>
    <div>
      <h2>Opening hours</h2>
      <?= hours_table() ?>

    </div>
<?php endif ?>
<?php if (shows(practice('address'))): ?>
    <div>
      <h2>Where to find us</h2>
      <p><?= field(practice('address')) ?></p>
<?php if (shows(practice('access'))): ?>
      <p><?= field(practice('access')) ?></p>
<?php endif ?>
      <p><?= map_link() ?></p>
    </div>
<?php endif ?>
    <div>
      <h2>In pain?</h2>
      <p>Come in during opening hours. You don’t need a booking.</p>
    </div>
  </div>
</div>

<section class="section tint">
  <div class="wrap">
    <h2>Our treatments</h2>
    <p>Choose a treatment to see what happens at the visit and how to prepare.</p>
    <div class="columns three">
<?php foreach (treatments('groups') as $group => $links): ?>
      <div>
        <h3><?= e($group) ?></h3>
        <ul class="link-rows">
<?php foreach ($links as $anchor => $label): ?>
          <li><a href="treatments.php#<?= e($anchor) ?>"><?= e($label) ?></a></li>
<?php endforeach ?>
        </ul>
      </div>
<?php endforeach ?>
    </div>
    <p><a class="button outline" href="treatments.php">All treatments</a></p>
  </div>
</section>

<section class="section">
  <div class="wrap columns">
    <div>
      <h2>A <?= shows(practice('town')) ? field(practice('town')) . ' ' : '' ?>practice since <?= $founded ?></h2>
      <p><?= field($team[0]['name']) ?> started the practice in <?= $founded ?>. <?= field($team[1]['name']) ?> joined in 2023, the second generation of the family to look after patients here.</p>
      <p><a class="button outline" href="about.php">About us</a></p>
    </div>
    <dl class="rows stacked">
<?php foreach ($team as $person): if (shows($person['qualifications'])): ?>
      <div><dt><?= field($person['name']) ?></dt><dd><?= field($person['qualifications']) ?></dd></div>
<?php endif; endforeach ?>
    </dl>
  </div>
</section>

<section class="section tint">
  <div class="wrap">
    <h2>Do I need an appointment?</h2>
    <div class="columns">
      <div>
        <h3>No, you can walk in</h3>
        <p>Come in during opening hours for anything, from toothache to a scaling or a first visit about braces. If we’re busy, you may have to wait.</p>
      </div>
      <div>
        <h3>Book to save waiting</h3>
        <p>Scaling, whitening, dentures, restorations and orthodontics take longer. If you book, we set the time aside for you.</p>
        <ol>
          <li>Send a request with a day that suits you.</li>
          <li>We contact you to agree on a time.</li>
          <li>Come in at that time. We’ll be ready for you.</li>
        </ol>
        <p><a class="button book" href="book.php">Book an appointment</a></p>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap with-heading">
    <h2>Common questions</h2>
    <div class="questions">
      <details>
        <summary>What should I bring?</summary>
        <p>Your ID (or your child’s birth certificate), your medical aid card if you have one, a list of any medicines you take, and recent dental X-rays if you have them.</p>
      </details>
      <details>
        <summary>Can I bring my child?</summary>
        <p>Yes. We see children of all ages. Anyone under 18 needs a parent or guardian with them.</p>
      </details>
      <details>
        <summary>How much will it cost?</summary>
        <p>It depends on the treatment. Ask us for the cost before we start, and we’ll explain what it covers.</p>
      </details>
<?php if (shows(practice('medical_aids'))): ?>
      <details>
        <summary>Do you take medical aid?</summary>
        <p><?= field(practice('medical_aids')) ?></p>
        <p>Check your dental benefits before you come, because plans differ in what they cover.</p>
      </details>
<?php endif ?>
<?php if (!practice('open_on_public_holidays')): ?>
      <details>
        <summary>Are you open on public holidays?</summary>
        <p>No. We’re closed on Sundays and public holidays.</p>
      </details>
<?php endif ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/inc/footer.php';
