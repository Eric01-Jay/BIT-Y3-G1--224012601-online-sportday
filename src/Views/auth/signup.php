<?php use App\Support\{Csrf, Flash, View}; ?>
<p class="eyebrow">Create account</p>
<h1>Sign up</h1>
<?php if (!empty($errors)): ?>
  <ul class="error-list"><?php foreach ($errors as $m): ?><li><?= View::e($m) ?></li><?php endforeach; ?></ul>
<?php endif; ?>
<form method="post" action="<?= \App\Support\Url::base() ?>/process-signup.php" data-validate novalidate class="form">
  <?= Csrf::field() ?>
  <label>Username
    <input name="username" required minlength="3" maxlength="50" pattern="[A-Za-z0-9_.\-]{3,50}" autocomplete="username"
           data-msg="3–50 letters, digits, dot, dash or underscore." value="<?= View::e(Flash::old('username')) ?>">
    <span class="field-error"></span>
  </label>
  <label>Email
    <input name="email" type="email" required maxlength="120" autocomplete="email" value="<?= View::e(Flash::old('email')) ?>">
    <span class="field-error"></span>
  </label>
  <label>I am a
    <?php $cur = Flash::old('role', 'student'); ?>
    <select name="role" required>
      <option value="student"   <?= $cur === 'student' ? 'selected' : '' ?>>Student (register for races)</option>
      <option value="organizer" <?= $cur === 'organizer' ? 'selected' : '' ?>>Organizer (manage schools &amp; events)</option>
    </select>
  </label>
  <label>Password
    <input name="password" type="password" required minlength="8" autocomplete="new-password"
           data-msg="At least 8 characters, with a letter and a digit.">
    <span class="field-error"></span>
  </label>
  <label>Confirm password
    <input name="password_confirm" type="password" required minlength="8" autocomplete="new-password" data-match="password">
    <span class="field-error"></span>
  </label>
  <div class="form-actions"><button class="button">Create account</button></div>
</form>
<p class="muted">Already registered? <a href="<?= \App\Support\Url::base() ?>/login.php">Log in</a>.</p>
