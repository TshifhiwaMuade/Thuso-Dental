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
      <p class="hero-note">In pain? Walk in during opening hours. You don’t need a booking.</p>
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
<?php if (shows(address())): ?>
    <div>
      <h2>Where to find us</h2>
      <p><?= field(address()) ?></p>
<?php if (shows(practice('access'))): ?>
      <p><?= field(practice('access')) ?></p>
<?php endif ?>
      <p><?= map_link() ?></p>
    </div>
<?php endif ?>
    <div>
      <h2>Paying</h2>
<?php if (shows(practice('payment'))): ?>
      <p><?= field(practice('payment')) ?></p>
<?php endif ?>
      <p>We’ll go over the cost with you before we start.</p>
    </div>
  </div>
</div>

<?php if (practice('medical_aids')): ?>
<section class="section medical-aids">
  <div class="wrap">
    <h2>Some of the medical aids we accept</h2>
    <ul class="logos">
<?php foreach (practice('medical_aids') as $aid): ?>
<?php if ($aid['logo']): ?>
      <li><img src="<?= e($aid['logo']) ?>" alt="<?= e($aid['name']) ?>" loading="lazy"></li>
<?php else: ?>
      <li><?= e($aid['name']) ?></li>
<?php endif ?>
<?php endforeach ?>
    </ul>
<?php if (shows(practice('phone'))): ?>
    <p>Before you come, call us on <?= phone_link() ?> to be sure we accept yours.</p>
<?php endif ?>
  </div>
</section>
<?php endif ?>

<section class="section tint">
  <div class="wrap">
    <h2>Our treatments</h2>
    <p>Choose a treatment to read more about it.</p>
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
      <p><?= e(practice('team_intro')) ?></p>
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
        <p>Come in during opening hours for anything, from toothache to scaling. For a first visit about braces, call first to check that the dentist who does them is in. If we’re busy, you may have to wait.</p>
      </div>
      <div>
        <h3>Book to save waiting</h3>
        <p>Scaling, whitening, dentures, fillings, crowns, bridges and braces take longer. If you book, we set the time aside for you.</p>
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
        <p>It depends on the treatment. We’ll go over the cost with you before we start.</p>
      </details>
      <details>
        <summary>How can I pay?</summary>
        <p><?= shows(practice('payment')) ? field(practice('payment')) . ' ' : '' ?>If you’re using a medical aid, call us first to be sure we accept it.</p>
      </details>
      <details>
        <summary>What if I need help when you’re closed?</summary>
        <p>If pain, swelling, a fever or a knocked-out tooth can’t wait until we open, go to a hospital.</p>
        <?= emergency_notice() ?>

      </details>
<?php if (!practice('open_on_public_holidays')): ?>
      <details>
        <summary>Are you open on public holidays?</summary>
        <p>No. We’re closed on public holidays.</p>
      </details>
<?php endif ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/inc/footer.php';
