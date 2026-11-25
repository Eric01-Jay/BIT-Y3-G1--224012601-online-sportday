<?php use App\Support\{Auth, Csrf, View}; use App\Services\Validator; $canManage = Auth::hasRole('admin', 'organizer'); ?>
<p class="eyebrow">Entries</p>
<h1>Race registrations</h1>
<form method="get" class="toolbar" id="reg-filter">
  <input id="reg-search" type="search" name="q" placeholder="Search student, class, race…" value="<?= View::e($q) ?>" aria-label="Search registrations">
  <select id="reg-status" name="status" aria-label="Filter by status">
    <option value="">All statuses</option>
    <?php foreach (Validator::STATUSES as $s): ?><option <?= $status === $s ? 'selected' : '' ?>><?= View::e($s) ?></option><?php endforeach; ?>
  </select>
  <select id="reg-event" name="event_id" aria-label="Filter by event">
    <option value="0">All events</option>
    <?php foreach ($events as $ev): ?>
      <option value="<?= (int)$ev['event_id'] ?>" <?= $event_id === (int)$ev['event_id'] ? 'selected' : '' ?>><?= View::e($ev['title']) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="button">Filter</button>
  <a class="button" href="<?= \App\Support\Url::base() ?>/registration-form.php">+ Register</a>
</form>
<p class="count">Showing <strong id="reg-count"><?= count($registrations) ?></strong> registration(s)</p>
<p id="async-status" class="error-text" aria-live="polite"></p>
<div class="table-wrap">
<table>
  <thead><tr><th>Student</th><th>Class</th><th>Race</th><th>Event</th><th>Status</th><th></th></tr></thead>
  <tbody id="reg-body" data-can-manage="<?= $canManage ? '1' : '0' ?>">
  <?php foreach ($registrations as $r): ?>
    <tr data-id="<?= (int)$r['reg_id'] ?>">
      <td><?= View::e($r['student_name']) ?></td>
      <td><?= View::e($r['class_name']) ?></td>
      <td><?= View::e($r['race_category']) ?></td>
      <td><?= View::e($r['event_title']) ?><br><small class="muted"><?= View::e($r['event_date']) ?> · <?= View::e($r['school_name']) ?></small></td>
      <td><span class="badge s-<?= strtolower(View::e($r['status'])) ?>"><?= View::e($r['status']) ?></span></td>
      <td class="actions">
        <?php if ($canManage): ?>
          <a class="button-ghost" href="<?= \App\Support\Url::base() ?>/registration-form.php?id=<?= (int)$r['reg_id'] ?>">Edit</a>
          <form method="post" action="<?= \App\Support\Url::base() ?>/registration-delete.php" class="inline" data-confirm="Delete this registration?">
            <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$r['reg_id'] ?>">
            <button class="button-danger">Delete</button>
          </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$registrations): ?><tr><td colspan="6" class="muted">No registrations match.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<?php $scripts = ['registrations-live.js']; ?>
