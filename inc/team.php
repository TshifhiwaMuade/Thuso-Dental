<ul class="team">
<?php foreach (practice('team') as $person): $photo = value($person['photo']); ?>
  <li>
    <?php if ($photo): ?><img src="<?= e($photo) ?>" alt="<?= e((string) value($person['name'])) ?>" loading="lazy"><?php elseif (practice('draft')): ?><div class="photo-space"><span class="tbc">portrait photo to come</span></div><?php endif ?>

    <h3><?= field($person['name']) ?></h3>
    <p class="role"><?= field($person['role']) ?></p>
<?php foreach (['bio', 'reg'] as $detail): if (shows($person[$detail])): ?>
    <p><?= field($person[$detail]) ?></p>
<?php endif; endforeach ?>
  </li>
<?php endforeach ?>
</ul>
