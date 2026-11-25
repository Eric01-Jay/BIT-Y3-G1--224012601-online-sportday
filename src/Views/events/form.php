<?php use App\Support\{Csrf, Flash, View}; $ev = $event; ?>
<p class="eyebrow"><?= $ev ? 'Edit' : 'Create' ?></p>
<h1><?= View::e($title) ?></h1>
<?php if (!empty($errors)): ?>
  <ul class="error-list"><?php foreach ($errors as $m): ?><li><?= View::e($m) ?></li><?php endforeach; ?></ul>
<?php endif; ?>
<?php if (!$schools): ?><p class="error-box">Create a school first — an event must belong to a school.</p><?php endif; ?>
<form method="post" action="<?= \App\Support\Url::base() ?>/event-save.php" data-validate novalidate class="form">
  <?= Csrf::field() ?>
  <?php if ($ev): ?><input type="hidden" name="id" value="<?= (int)$ev['event_id'] ?>"><?php endif; ?>
  <label>School
    <?php $cur = (int)Flash::old('school_id', (string)($ev['school_id'] ?? 0)); ?>
    <select name="school_id" required>
      <option value="">— choose —</option>
      <?php foreach ($schools as $s): ?>
        <option value="<?= (int)$s['school_id'] ?>" <?= $cur === (int)$s['school_id'] ? 'selected' : '' ?>><?= View::e($s['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <span class="field-error"></span>
  </label>
  <label>Title
    <input name="title" required minlength="3" maxlength="150" value="<?= View::e(Flash::old('title', $ev['title'] ?? '')) ?>">
    <span class="field-error"></span>
  </label>
  <label>Date
    <input name="event_date" type="date" required value="<?= View::e(Flash::old('event_date', $ev['event_date'] ?? '')) ?>">
    <span class="field-error"></span>
  </label>
  <label>Venue
    <input name="venue" required minlength="3" maxlength="150" value="<?= View::e(Flash::old('venue', $ev['venue'] ?? '')) ?>">
    <span class="field-error"></span>
  </label>
  <div class="form-actions"><a href="<?= \App\Support\Url::base() ?>/events.php" class="button-ghost">Cancel</a><button class="button">Save</button></div>
</form>
