<?php
require __DIR__ . '/inc/bootstrap.php';
$title = 'About ' . practice('name');
$description = 'The story of ' . practice('name') . ', the doctors, what to bring to your visit and how paying works.';
require __DIR__ . '/inc/header.php';
?>
<div class="page-head">
  <div class="wrap">
    <h1>About us</h1>
    <p>A family dental practice<?= shows(practice('town')) ? ' in ' . field(practice('town')) : '' ?>, open since <?= e((string) practice('founded')) ?>.</p>
  </div>
</div>

<div class="section">
  <div class="wrap">
    <div class="story">
      <div>
        <h2>Our practice</h2>
<?php foreach (practice('story') as $paragraph): ?>
        <p><?= e($paragraph) ?></p>
<?php endforeach ?>
      </div>
      <img src="<?= e(practice('team_photo')) ?>" alt="Dr Rotshidzwa Muade and Dr Ndivhoniswani Elphus Muade in the surgery" width="1600" height="1000">
    </div>
    <h2>The doctors</h2>
    <?php require __DIR__ . '/inc/team.php' ?>
  </div>
</div>

<div class="section tint">
  <div class="wrap columns">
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
    <div>
      <h2>Paying</h2>
      <p>We’ll go over the cost of your treatment with you before we start. If you’re on a medical aid, check your dental benefits first, because plans differ in what they cover.</p>
<?php foreach (['medical_aids', 'payment'] as $detail): if (shows(practice($detail))): ?>
      <p><?= field(practice($detail)) ?></p>
<?php endif; endforeach ?>
    </div>
  </div>
</div>
<?php require __DIR__ . '/inc/footer.php';
