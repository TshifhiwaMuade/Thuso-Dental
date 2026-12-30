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
    <?php require __DIR__ . '/inc/contact-details.php' ?>
    <p class="after-details">You don’t need a booking to see us. If you’re coming for scaling, whitening, dentures, restorations or orthodontics, you can <a href="book.php">book a time online</a> to avoid a wait.</p>
    <?= emergency_notice() ?>

  </div>
</div>
<?php require __DIR__ . '/inc/footer.php';
