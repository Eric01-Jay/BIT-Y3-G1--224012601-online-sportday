<?php use App\Support\{Csrf, Flash, View}; ?>
<p class="eyebrow">Welcome back</p>
<h1>Log in</h1>
<form method="post" action="<?= \App\Support\Url::base() ?>/process-login.php" data-validate novalidate class="form">
  <?= Csrf::field() ?>
  <label>Username or email
    <input name="login" required autocomplete="username" value="<?= View::e(Flash::old('login')) ?>">
    <span class="field-error"></span>
  </label>
  <label>Password
    <input name="password" type="password" required autocomplete="current-password">
    <span class="field-error"></span>
  </label>
  <div class="form-actions"><button class="button">Log in</button></div>
</form>
<p class="muted">No account? <a href="<?= \App\Support\Url::base() ?>/signup.php">Sign up</a>.</p>
