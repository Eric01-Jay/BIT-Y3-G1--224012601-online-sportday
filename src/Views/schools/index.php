<?php use App\Support\{Auth, Csrf, View}; $canWrite = Auth::hasRole('admin', 'organizer'); ?>
<p class="eyebrow">Directory</p>
<h1>Schools</h1>
<form method="get" class="toolbar">
  <input type="search" name="q" placeholder="Search schools…" value="<?= View::e($q) ?>" aria-label="Search schools">
  <button class="button">Search</button>
  <?php if ($canWrite): ?><a class="button" href="<?= \App\Support\Url::base() ?>/school-form.php">+ New school</a><?php endif; ?>
</form>
<p class="count">Showing <strong><?= count($schools) ?></strong> school(s)</p>
<div class="table-wrap">
<table>
  <thead><tr><th>Name</th><th>Location</th><th>Contact</th><th>Events</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($schools as $s): ?>
    <tr>
      <td><a href="<?= \App\Support\Url::base() ?>/school-show.php?id=<?= (int)$s['school_id'] ?>"><?= View::e($s['name']) ?></a></td>
      <td><?= View::e($s['location']) ?></td>
      <td><?= View::e($s['contact_email']) ?></td>
      <td><?= (int)$s['event_count'] ?></td>
      <td class="actions">
        <?php if ($canWrite): ?>
          <a class="button-ghost" href="<?= \App\Support\Url::base() ?>/school-form.php?id=<?= (int)$s['school_id'] ?>">Edit</a>
          <form method="post" action="<?= \App\Support\Url::base() ?>/school-delete.php" class="inline" data-confirm="Delete this school?">
            <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$s['school_id'] ?>">
            <button class="button-danger">Delete</button>
          </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$schools): ?><tr><td colspan="5" class="muted">No schools found.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
