<?php use App\Support\{Csrf, Flash, View}; $s = $school; ?>
<p class="eyebrow"><?= $s ? 'Edit' : 'Create' ?></p>
<h1><?= View::e($title) ?></h1>
<?php if (!empty($errors)): ?>
  <ul class="error-list"><?php foreach ($errors as $m): ?><li><?= View::e($m) ?></li><?php endforeach; ?></ul>
<?php endif; ?>
<form method="post" action="<?= \App\Support\Url::base() ?>/school-save.php" data-validate novalidate class="form">
  <?= Csrf::field() ?>
  <?php if ($s): ?><input type="hidden" name="id" value="<?= (int)$s['school_id'] ?>"><?php endif; ?>
  <label>School name
    <input name="name" required minlength="3" maxlength="120" value="<?= View::e(Flash::old('name', $s['name'] ?? '')) ?>">
    <span class="field-error"></span>
  </label>
  <label>Location
    <input name="location" required minlength="2" maxlength="120" value="<?= View::e(Flash::old('location', $s['location'] ?? '')) ?>">
    <span class="field-error"></span>
  </label>
  <label>Contact email
    <input name="contact_email" type="email" required maxlength="120" value="<?= View::e(Flash::old('contact_email', $s['contact_email'] ?? '')) ?>">
    <span class="field-error"></span>
  </label>
  <div class="form-actions"><a href="<?= \App\Support\Url::base() ?>/schools.php" class="button-ghost">Cancel</a><button class="button">Save</button></div>
</form>
