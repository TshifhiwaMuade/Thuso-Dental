<ul class="team">
<?php foreach (practice('team') as $person): ?>
  <li>
    <img src="<?= e($person['photo']) ?>" alt="<?= e($person['name']) ?>" width="384" height="480" loading="lazy">
    <div>
      <h3><?= field($person['name']) ?></h3>
<?php foreach (['role', 'qualifications', 'hpcsa', 'bio'] as $detail): if (shows($person[$detail])): ?>
      <p class="<?= $detail ?>"><?= field($person[$detail]) ?></p>
<?php endif; endforeach ?>
    </div>
  </li>
<?php endforeach ?>
</ul>
