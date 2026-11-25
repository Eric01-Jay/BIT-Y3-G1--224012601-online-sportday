<?php use App\Support\{Auth, Csrf, View}; ?>
<p class="eyebrow">Administration</p>
<h1>Users</h1>
<form method="get" class="toolbar">
  <input type="search" name="q" placeholder="Search users…" value="<?= View::e($q) ?>" aria-label="Search users">
  <button class="button">Search</button>
  <a class="button" href="<?= \App\Support\Url::base() ?>/user-form.php">+ New user</a>
</form>
<div class="table-wrap">
<table>
  <thead><tr><th>Username</th><th>Email</th><th>Role</th><th>Joined</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($users as $u): ?>
    <tr>
      <td><?= View::e($u['username']) ?></td><td><?= View::e($u['email']) ?></td>
      <td><span class="badge r-<?= View::e($u['role']) ?>"><?= View::e($u['role']) ?></span></td>
      <td><?= View::e(substr((string)$u['created_at'], 0, 10)) ?></td>
      <td class="actions">
        <a class="button-ghost" href="<?= \App\Support\Url::base() ?>/user-form.php?id=<?= (int)$u['user_id'] ?>">Edit</a>
        <?php if ((int)$u['user_id'] !== Auth::id()): ?>
        <form method="post" action="<?= \App\Support\Url::base() ?>/user-delete.php" class="inline" data-confirm="Delete this user?">
          <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$u['user_id'] ?>">
          <button class="button-danger">Delete</button>
        </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
