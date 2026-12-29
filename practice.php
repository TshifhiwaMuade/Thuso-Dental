<?php
require __DIR__ . '/inc/bootstrap.php';
$title = 'About ' . practice('name');
$description = 'The team, opening hours, address, payment and what to bring to ' . practice('name') . '.';
require __DIR__ . '/inc/header.php';
?>
<div class="page-head">
  <div class="wrap">
    <h1>The practice</h1>
    <p><?= shows(practice('town')) ? 'A family dental practice in ' . field(practice('town')) . '.' : 'A family dental practice.' ?> We treat children, adults and grandparents.</p>
  </div>
</div>

<section class="wrap people">
  <div class="people-intro"><h2>Who you’ll see</h2></div>
  <?php $photo = 'practice'; require __DIR__ . '/inc/team.php' ?>
</section>

<section class="visit" id="hours">
  <div class="wrap visit-grid">
    <div>
      <h2>Hours and address</h2>
<?php if (shows(practice('address'))): $address = value(practice('address')); ?>
      <p class="large"><?= field(practice('address')) ?></p>
<?php if ($address): ?>
      <p><a href="https://www.google.com/maps/search/?api=1&amp;query=<?= rawurlencode(practice('name') . ', ' . $address) ?>">Open in Google Maps</a></p>
<?php endif; endif ?>
<?php if (shows(practice('access'))): ?>
      <p><?= field(practice('access')) ?></p>
<?php endif ?>
    </div>
    <?= hours_table() ?>
  </div>
</section>

<section class="wrap facts">
  <div>
    <h2>Paying</h2>
    <p>Ask us what a treatment will cost before it starts. If you’re on a medical aid, check your dental benefits first, because plans differ in what they cover.</p>
<?php foreach (['medical_aids', 'payment'] as $detail): if (shows(practice($detail))): ?>
    <p><?= field(practice($detail)) ?></p>
<?php endif; endforeach ?>
  </div>
  <div>
    <h2>What to bring</h2>
    <ul>
      <li>Your ID, or your child’s birth certificate</li>
      <li>Your medical aid card, if you have one</li>
      <li>A list of any medicines you take</li>
      <li>Recent dental X-rays, if you have them</li>
      <li>A parent or guardian, for anyone under 18</li>
    </ul>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php';
