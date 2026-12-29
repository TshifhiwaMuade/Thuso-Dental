</main>
<footer class="site-footer" id="visit">
<?php if (shows(practice('address'))): [$number, $street] = sign_address(); ?>
  <h2 class="address"><?php if ($number !== ''): ?><span class="number"><?= e($number) ?></span> <?php endif ?><span><?= $street ?></span></h2>
<?php endif ?>
  <div class="footer-grid">
    <?= hours_table() ?>
    <div>
<?php if (shows(practice('phone'))): ?>
      <p><span>Call</span> <?= phone_link() ?></p>
<?php endif ?>
<?php if (shows(practice('whatsapp'))): ?>
      <p><span>WhatsApp</span> <?= whatsapp_link() ?></p>
<?php endif ?>
<?php if (shows(practice('email'))): $email = value(practice('email')); ?>
      <p><?= $email ? '<a href="mailto:' . e($email) . '">' . field(practice('email')) . '</a>' : field(practice('email')) ?></p>
<?php endif ?>
      <?= map_link() ?>

<?php if ($facebook = value(practice('facebook'))): ?>
      <p><a href="<?= e($facebook) ?>">Facebook</a></p>
<?php endif ?>
    </div>
    <p class="tagline"><?= e(practice('tagline')) ?></p>
  </div>
  <div class="small-print">
    <p>© <?= date('Y') ?> <?= e(practice('name')) ?></p>
    <nav aria-label="Footer">
      <a href="treatments.php">Treatments</a>
      <a href="practice.php">The practice</a>
      <a href="book.php">Book a visit</a>
      <a href="privacy.php">Privacy</a>
    </nav>
  </div>
</footer>
</body>
</html>
