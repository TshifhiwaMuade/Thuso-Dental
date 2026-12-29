<?php
require __DIR__ . '/inc/bootstrap.php';
$title = 'About ' . practice('name');
$description = 'The team, opening hours, address, payment and what to bring to ' . practice('name') . '.';
require __DIR__ . '/inc/header.php';
?>
<div class="board intro">
  <div class="page-head">
    <h1>The practice</h1>
    <p><?= shows(practice('town')) ? 'A family dental practice in ' . field(practice('town')) . '.' : 'A family dental practice.' ?> We’ve treated children, adults and grandparents since <?= e((string) practice('founded')) ?>.</p>
  </div>
  <img src="<?= e(practice('team_photo')) ?>" alt="Dr Rotshidzwa Muade and Dr Ndivhoniswani Elphus Muade in the surgery" width="1600" height="1000">
</div>

<section class="people" aria-label="The doctors">
  <?php require __DIR__ . '/inc/team.php' ?>
</section>

<section class="board facts" aria-label="Before you visit">
  <div class="panel sky">
    <h2>What to bring</h2>
    <ul>
      <li>Your ID, or your child’s birth certificate</li>
      <li>Your medical aid card, if you have one</li>
      <li>A list of any medicines you take</li>
      <li>Recent dental X-rays, if you have them</li>
      <li>A parent or guardian, for anyone under 18</li>
    </ul>
  </div>
  <div class="panel red">
    <h2>Paying</h2>
    <p>Ask us what a treatment will cost before it starts. If you’re on a medical aid, check your dental benefits first, because plans differ in what they cover.</p>
<?php foreach (['medical_aids', 'payment'] as $detail): if (shows(practice($detail))): ?>
    <p><?= field(practice($detail)) ?></p>
<?php endif; endforeach ?>
<?php if (shows(practice('access'))): ?>
    <h3>Getting in</h3>
    <p><?= field(practice('access')) ?></p>
<?php endif ?>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php';
