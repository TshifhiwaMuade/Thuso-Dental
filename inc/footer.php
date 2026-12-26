</main>
<footer class="site-footer">
  <div class="footer-grid">
    <div>
      <p class="footer-name"><?= e(practice('name')) ?></p>
<?php if (shows(practice('address'))): ?>
      <p><?= field(practice('address')) ?></p>
<?php endif ?>
    </div>
    <div>
<?php if (shows(practice('phone'))): ?>
      <p><span>Call</span> <?= phone_link() ?></p>
<?php endif ?>
<?php if (shows(practice('whatsapp'))): ?>
      <p><span>WhatsApp</span> <?= whatsapp_link() ?></p>
<?php endif ?>
<?php if (shows(practice('email'))): $email = value(practice('email')); ?>
      <p><span>Email</span> <?= $email ? '<a href="mailto:' . e($email) . '">' . field(practice('email')) . '</a>' : field(practice('email')) ?></p>
<?php endif ?>
<?php if ($facebook = value(practice('facebook'))): ?>
      <p><a href="<?= e($facebook) ?>">Facebook</a></p>
<?php endif ?>
    </div>
    <nav aria-label="Footer">
      <a href="treatments.php">Treatments</a>
      <a href="practice.php">The practice</a>
      <a href="book.php">Book a visit</a>
      <a href="privacy.php">Privacy</a>
    </nav>
  </div>
  <p class="copyright">© <?= date('Y') ?> <?= e(practice('name')) ?></p>
</footer>
</body>
</html>
