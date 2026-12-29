<?php /** Expects $photo, a key of 'team_photos'. */ ?>
<div class="team">
  <img src="<?= e(practice('team_photos')[$photo]) ?>" alt="<?= e(implode(' and ', array_map(fn (array $person): string => (string) value($person['name']), practice('team')))) ?> in the surgery" width="1600" height="1000">
  <ul>
<?php foreach (practice('team') as $person): ?>
    <li>
      <h3><?= field($person['name']) ?></h3>
<?php foreach (['role', 'qualifications', 'hpcsa', 'bio'] as $detail): if (shows($person[$detail])): ?>
      <p class="<?= $detail ?>"><?= field($person[$detail]) ?></p>
<?php endif; endforeach ?>
    </li>
<?php endforeach ?>
  </ul>
</div>
