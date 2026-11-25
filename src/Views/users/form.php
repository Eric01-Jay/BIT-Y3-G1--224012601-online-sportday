<?php use App\Support\{Csrf, Flash, View}; use App\Services\Validator; $u = $user; ?>
<p class="eyebrow"><?= $u ? 'Edit' : 'Create' ?></p>
<h1><?= View::e($title) ?></h1>
<?php if (!empty($errors)): ?>
  <ul class="error-list"><?php foreach ($errors as $m): ?><li><?= View::e($m) ?></li><?php endforeach; ?></ul>
<?php endif; ?>
<form method="post" action="<?= \App\Support\Url::base() ?>/user-save.php" data-validate novalidate class="form">
  <?= Csrf::field() ?>
  <?php if ($u): ?><input type="hidden" name="id" value="<?= (int)$u['user_id'] ?>"><?php endif; ?>
  <label>Username
    <input name="username" required minlength="3" maxlength="50" pattern="[A-Za-z0-9_.\-]{3,50}" value="<?= View::e(Flash::old('username', $u['username'] ?? '')) ?>">
    <span class="field-error"></span>
  </label>
  <label>Email
    <input name="email" type="email" required maxlength="120" value="<?= View::e(Flash::old('email', $u['email'] ?? '')) ?>">
    <span class="field-error"></span>
  </label>
  <label>Role
    <?php $cur = Flash::old('role', $u['role'] ?? 'student'); ?>
    <select name="role">
      <?php foreach (Validator::ROLES as $r): ?><option <?= $cur === $r ? 'selected' : '' ?>><?= View::e($r) ?></option><?php endforeach; ?>
    </select>
  </label>
  <label>Password <?= $u ? '(leave blank to keep current)' : '' ?>
    <input name="password" type="password" <?= $u ? '' : 'required' ?> minlength="8" autocomplete="new-password"
           data-msg="At least 8 characters, with a letter and a digit.">
    <span class="field-error"></span>
  </label>
  <div class="form-actions"><a href="<?= \App\Support\Url::base() ?>/users.php" class="button-ghost">Cancel</a><button class="button">Save</button></div>
</form>
