<?php
require __DIR__ . '/inc/bootstrap.php';
$town = value(practice('town'));
$title = 'About ' . practice('name') . ($town ? ", $town" : '');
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
      <img src="<?= e(practice('team_photo')) ?>" alt="<?= e(practice('team_photo_alt')) ?>" width="1100" height="688">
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
<?php if (shows(practice('payment'))): ?>
      <p><?= field(practice('payment')) ?></p>
<?php endif ?>
      <p>We’ll go over the cost of your treatment with you before we start. If you’re on a medical aid, call us before you come to be sure we accept it, and check what your plan covers.</p>
    </div>
  </div>
</div>
<?php require __DIR__ . '/inc/footer.php';
