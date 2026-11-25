<?php use App\Support\{Auth, View}; ?>
<p class="eyebrow">Online School Sports Day System</p>
<h1>Run sports day, without the paperwork.</h1>
<p class="lede">Schools organise events, students register for races, and organisers confirm entries.</p>

<section class="card-grid" aria-label="Statistics">
  <article class="card"><span class="eyebrow">Schools</span><h2 data-stat="schools"><?= (int)$stats['schools'] ?></h2></article>
  <article class="card"><span class="eyebrow">Events</span><h2 data-stat="events"><?= (int)$stats['events'] ?></h2></article>
  <article class="card"><span class="eyebrow">Registrations</span><h2 data-stat="registrations"><?= (int)$stats['registrations'] ?></h2></article>
  <article class="card"><span class="eyebrow">Confirmed</span><h2 data-stat="confirmed"><?= (int)$stats['confirmed'] ?></h2></article>
  <article class="card"><span class="eyebrow">Pending</span><h2 data-stat="pending"><?= (int)$stats['pending'] ?></h2></article>
</section>

<h2>Upcoming events</h2>
<?php if (!$upcoming): ?>
  <p class="muted">No upcoming events yet.</p>
<?php else: ?>
<section class="card-grid">
  <?php foreach ($upcoming as $ev): ?>
    <article class="card">
      <span class="eyebrow"><?= View::e($ev['event_date']) ?></span>
      <h3><?= View::e($ev['title']) ?></h3>
      <p class="meta"><?= View::e($ev['school_name']) ?> · <?= View::e($ev['venue']) ?></p>
      <?php if (Auth::check()): ?>
        <a class="button-ghost" href="<?= \App\Support\Url::base() ?>/registration-form.php?event_id=<?= (int)$ev['event_id'] ?>">Register</a>
      <?php endif; ?>
    </article>
  <?php endforeach; ?>
</section>
<?php endif; ?>
<?php if (!Auth::check()): ?>
  <p><a class="button" href="<?= \App\Support\Url::base() ?>/signup.php">Create an account</a> <a class="button-ghost" href="<?= \App\Support\Url::base() ?>/login.php">Log in</a></p>
<?php endif; ?>
<?php $scripts = ['dashboard.js']; ?>
