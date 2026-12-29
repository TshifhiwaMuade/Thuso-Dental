<ul class="team">
<?php foreach (practice('team') as $person): ?>
  <li>
    <img src="<?= e($person['photo']) ?>" alt="<?= e($person['name']) ?>" width="384" height="480" loading="lazy">
    <div>
      <h2><?= field($person['name']) ?></h2>
      <div>
        <p class="role"><?= field($person['role']) ?></p>
        <p><?= field($person['bio']) ?></p>
        <p><?= field($person['qualifications']) ?></p>
        <p>Practice number <?= field($person['practice_number']) ?></p>
      </div>
    </div>
  </li>
<?php endforeach ?>
</ul>
