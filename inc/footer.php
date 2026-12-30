</main>
<footer class="site-footer">
  <div class="wrap">
    <div>
      <p class="footer-name"><?= e(practice('name')) ?></p>
      <p><?= e(practice('tagline')) ?></p>
    </div>
<?php if (shows(address()) || shows(practice('phone')) || shows(practice('email')) || value(practice('facebook'))): ?>
    <div>
      <h2>Contact</h2>
<?php if (shows(address())): ?>
      <p><?= field(address()) ?></p>
<?php endif ?>
<?php if (shows(practice('phone'))): ?>
      <p><?= phone_link() ?></p>
<?php endif ?>
<?php if (shows(practice('email'))): ?>
      <p><?= email_link() ?></p>
<?php endif ?>
<?php if ($facebook = value(practice('facebook'))): ?>
      <p><a href="<?= e($facebook) ?>">Facebook</a></p>
<?php endif ?>
    </div>
<?php endif ?>
<?php if (shows(practice('hours'))): ?>
    <div>
      <h2>Opening hours</h2>
      <?= hours_table() ?>

    </div>
<?php endif ?>
    <nav aria-label="Footer">
      <h2>Pages</h2>
      <a href="index.php">Home</a>
      <a href="about.php">About us</a>
      <a href="treatments.php">Treatments</a>
      <a href="contact.php">Contact</a>
      <a href="book.php">Book an appointment</a>
      <a href="privacy.php">Privacy</a>
    </nav>
  </div>
  <p class="wrap copyright">© <?= date('Y') ?> <?= e(practice('name')) ?></p>
</footer>
</body>
</html>
