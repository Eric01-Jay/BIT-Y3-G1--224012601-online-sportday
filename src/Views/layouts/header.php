<?php
use App\Support\{Auth, Csrf, Flash, View};
$flashOk  = $success ?? Flash::get('success');
$flashErr = $error ?? Flash::get('error');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= View::e(Csrf::token()) ?>">
  <meta name="base-url" content="<?= View::e(\App\Support\Url::base()) ?>">
  <title><?= View::e($title ?? 'SSDS') ?> · School Sports Day</title>
  <link rel="stylesheet" href="<?= \App\Support\Url::base() ?>/assets/css/style.css">
</head>
<body>
  <header class="site-header">
    <a class="brand" href="<?= \App\Support\Url::base() ?>/">&#127941; SportsDay</a>
    <nav aria-label="Primary">
      <a href="<?= \App\Support\Url::base() ?>/">Home</a>
      <?php if (Auth::check()): ?>
        <a href="<?= \App\Support\Url::base() ?>/schools.php">Schools</a>
        <a href="<?= \App\Support\Url::base() ?>/events.php">Events</a>
        <a href="<?= \App\Support\Url::base() ?>/registrations.php">Registrations</a>
        <?php if (Auth::hasRole('admin')): ?><a href="<?= \App\Support\Url::base() ?>/users.php">Users</a><?php endif; ?>
        <span class="who"><?= View::e(Auth::user()['username']) ?> <small>(<?= View::e(Auth::role()) ?>)</small></span>
        <form method="post" action="<?= \App\Support\Url::base() ?>/logout.php" class="inline">
          <?= Csrf::field() ?>
          <button class="link-btn">Log out</button>
        </form>
      <?php else: ?>
        <a href="<?= \App\Support\Url::base() ?>/login.php">Log in</a>
        <a href="<?= \App\Support\Url::base() ?>/signup.php">Sign up</a>
      <?php endif; ?>
    </nav>
  </header>
  <main class="container">
    <?php if ($flashOk): ?><p class="success" role="status"><?= View::e($flashOk) ?></p><?php endif; ?>
    <?php if ($flashErr): ?><p class="error-box" role="alert"><?= View::e($flashErr) ?></p><?php endif; ?>
