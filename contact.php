<?php
require __DIR__ . '/inc/bootstrap.php';
$title = 'Contact ' . practice('name');
$description = 'The address, phone number and opening hours of ' . practice('name') . '.';
require __DIR__ . '/inc/header.php';
?>
<div class="page-head">
  <div class="wrap">
    <h1>Contact us</h1>
    <p>Call, email or come in during opening hours.</p>
  </div>
</div>

<div class="section">
  <div class="wrap">
<?php
$phone = value(practice('phone'));
$whatsapp = value(practice('whatsapp'));
$directions = map_link('button outline');
?>
<?php if ($phone || $whatsapp || $directions): ?>
    <p class="actions contact-actions">
<?php if ($phone): ?>
      <a class="button" href="tel:+<?= e(international($phone)) ?>">Call <?= field(practice('phone')) ?></a>
<?php endif ?>
<?php if ($whatsapp): ?>
      <a class="button outline" href="https://wa.me/<?= e(international($whatsapp)) ?>">WhatsApp us</a>
<?php endif ?>
      <?= $directions ?>

    </p>
<?php endif ?>
    <?php require __DIR__ . '/inc/contact-details.php' ?>
    <p class="after-details">You don’t need a booking to see us. If you’re coming for scaling, whitening, dentures, fillings, crowns, bridges or braces, you can <a href="book.php">book a time online</a> to avoid a wait.</p>
    <?= emergency_notice() ?>

  </div>
</div>
<?php require __DIR__ . '/inc/footer.php';
