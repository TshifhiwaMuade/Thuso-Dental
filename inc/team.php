<ul class="team">
<?php foreach (practice('team') as $person): ?>
  <li>
    <img src="<?= e($person['photo']) ?>" alt="<?= e(value($person['name']) ?? '') ?>" width="384" height="480" loading="lazy">
    <div>
<?php if (shows($person['name'])): ?>
      <h3><?= field($person['name']) ?></h3>
<?php endif ?>
<?php foreach (['role' => 'role', 'bio' => '', 'qualifications' => 'muted'] as $key => $class): if (shows($person[$key])): ?>
      <p<?= $class ? " class=\"$class\"" : '' ?>><?= field($person[$key]) ?></p>
<?php endif; endforeach ?>
<?php if (shows($person['practice_number'])): ?>
      <p class="muted">Practice number <?= field($person['practice_number']) ?></p>
<?php endif ?>
    </div>
  </li>
<?php endforeach ?>
</ul>
