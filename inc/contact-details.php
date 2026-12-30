<?php
/** Address, contact details and opening hours. */
?>
<div class="contact-details">
  <div>
    <dl class="rows">
<?php if (shows(address())): ?>
      <div><dt>Address</dt><dd><?= field(address()) ?></dd></div>
<?php endif ?>
<?php if (shows(practice('phone'))): ?>
      <div><dt>Phone</dt><dd><?= phone_link() ?></dd></div>
<?php endif ?>
<?php if (shows(practice('whatsapp'))): ?>
      <div><dt>WhatsApp</dt><dd><?= whatsapp_link() ?></dd></div>
<?php endif ?>
<?php if (shows(practice('email'))): ?>
      <div><dt>Email</dt><dd><?= email_link() ?></dd></div>
<?php endif ?>
<?php if (shows(practice('access'))): ?>
      <div><dt>Access</dt><dd><?= field(practice('access')) ?></dd></div>
<?php endif ?>
    </dl>
    <?= map_link('button') ?>

  </div>
<?php if (shows(practice('hours'))): ?>
  <div class="box">
    <h2>Opening hours</h2>
    <?= hours_table() ?>

  </div>
<?php endif ?>
</div>
