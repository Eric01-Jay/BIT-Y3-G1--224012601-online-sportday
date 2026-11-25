<?php use App\Support\View; ?>
<p class="eyebrow"><?= View::e($event['event_date']) ?></p>
<h1><?= View::e($event['title']) ?></h1>
<p class="lede"><?= View::e($event['school_name']) ?> · <?= View::e($event['venue']) ?></p>
<p><a class="button" href="<?= \App\Support\Url::base() ?>/registration-form.php?event_id=<?= (int)$event['event_id'] ?>">Register for a race</a>
   <a class="button-ghost" href="<?= \App\Support\Url::base() ?>/events.php">Back</a></p>
<h2>Entries (<?= count($registrations) ?>)</h2>
<div class="table-wrap">
<table>
  <thead><tr><th>Student</th><th>Class</th><th>Race</th><th>Status</th></tr></thead>
  <tbody>
  <?php foreach ($registrations as $r): ?>
    <tr><td><?= View::e($r['student_name']) ?></td><td><?= View::e($r['class_name']) ?></td>
        <td><?= View::e($r['race_category']) ?></td>
        <td><span class="badge s-<?= strtolower(View::e($r['status'])) ?>"><?= View::e($r['status']) ?></span></td></tr>
  <?php endforeach; ?>
  <?php if (!$registrations): ?><tr><td colspan="4" class="muted">No entries yet.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
