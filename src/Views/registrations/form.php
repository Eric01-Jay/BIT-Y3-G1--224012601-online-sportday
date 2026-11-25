<?php use App\Support\{Auth, Csrf, Flash, View}; use App\Services\Validator; $r = $registration; $staff = Auth::hasRole('admin', 'organizer'); ?>
<p class="eyebrow"><?= $r ? 'Edit' : 'New entry' ?></p>
<h1><?= View::e($title) ?></h1>
<?php if (!empty($errors)): ?>
  <ul class="error-list"><?php foreach ($errors as $m): ?><li><?= View::e($m) ?></li><?php endforeach; ?></ul>
<?php endif; ?>
<?php if (!$events): ?><p class="error-box">There are no events yet to register for.</p><?php endif; ?>
<form method="post" action="<?= \App\Support\Url::base() ?>/registration-save.php" data-validate novalidate class="form">
  <?= Csrf::field() ?>
  <?php if ($r): ?><input type="hidden" name="id" value="<?= (int)$r['reg_id'] ?>"><?php endif; ?>
  <label>Event
    <?php $cur = (int)Flash::old('event_id', (string)($r['event_id'] ?? $preselect)); ?>
    <select name="event_id" required>
      <option value="">— choose —</option>
      <?php foreach ($events as $ev): ?>
        <option value="<?= (int)$ev['event_id'] ?>" <?= $cur === (int)$ev['event_id'] ? 'selected' : '' ?>>
          <?= View::e($ev['title']) ?> (<?= View::e($ev['event_date']) ?>)</option>
      <?php endforeach; ?>
    </select>
    <span class="field-error"></span>
  </label>
  <label>Student full name
    <input name="student_name" required minlength="3" maxlength="120" value="<?= View::e(Flash::old('student_name', $r['student_name'] ?? '')) ?>">
    <span class="field-error"></span>
  </label>
  <label>Class
    <input name="class_name" required maxlength="40" placeholder="e.g. S3A" value="<?= View::e(Flash::old('class_name', $r['class_name'] ?? '')) ?>">
    <span class="field-error"></span>
  </label>
  <label>Race category
    <?php $cur = Flash::old('race_category', $r['race_category'] ?? ''); ?>
    <select name="race_category" required>
      <option value="">— choose —</option>
      <?php foreach (Validator::RACES as $race): ?><option <?= $cur === $race ? 'selected' : '' ?>><?= View::e($race) ?></option><?php endforeach; ?>
    </select>
    <span class="field-error"></span>
  </label>
  <?php if ($staff): ?>
  <label>Status
    <?php $cur = Flash::old('status', $r['status'] ?? 'Pending'); ?>
    <select name="status">
      <?php foreach (Validator::STATUSES as $s): ?><option <?= $cur === $s ? 'selected' : '' ?>><?= View::e($s) ?></option><?php endforeach; ?>
    </select>
  </label>
  <?php else: ?><p class="muted">Your entry will be saved as <strong>Pending</strong> until an organiser confirms it.</p><?php endif; ?>
  <div class="form-actions"><a href="<?= \App\Support\Url::base() ?>/registrations.php" class="button-ghost">Cancel</a><button class="button">Save</button></div>
</form>
