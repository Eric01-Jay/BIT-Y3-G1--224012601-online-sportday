<?php use App\Support\View; ?>
<p class="eyebrow">School</p>
<h1><?= View::e($school['name']) ?></h1>
<p class="lede"><?= View::e($school['location']) ?> · <?= View::e($school['contact_email']) ?></p>
<h2>Events</h2>
<?php if (!$events): ?><p class="muted">This school has no events yet.</p><?php endif; ?>
<ul class="plain">
<?php foreach ($events as $e): ?>
  <li><a href="<?= \App\Support\Url::base() ?>/event-show.php?id=<?= (int)$e['event_id'] ?>"><?= View::e($e['title']) ?></a> — <?= View::e($e['event_date']) ?> · <?= View::e($e['venue']) ?></li>
<?php endforeach; ?>
</ul>
<p><a class="button-ghost" href="<?= \App\Support\Url::base() ?>/schools.php">Back</a></p>
