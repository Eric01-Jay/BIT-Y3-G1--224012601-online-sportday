<?php use App\Support\{Auth, Csrf, View}; $canWrite = Auth::hasRole('admin', 'organizer'); ?>
<p class="eyebrow">Calendar</p>
<h1>Events</h1>
<form method="get" class="toolbar" id="event-filter">
  <input id="event-search" type="search" name="q" placeholder="Search events…" value="<?= View::e($q) ?>" aria-label="Search events">
  <select id="school-filter" name="school_id" aria-label="Filter by school">
    <option value="0">All schools</option>
    <?php foreach ($schools as $s): ?>
      <option value="<?= (int)$s['school_id'] ?>" <?= $school_id === (int)$s['school_id'] ? 'selected' : '' ?>><?= View::e($s['name']) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="button">Filter</button>
  <?php if ($canWrite): ?><a class="button" href="<?= \App\Support\Url::base() ?>/event-form.php">+ New event</a><?php endif; ?>
</form>
<p class="count">Showing <strong id="event-count"><?= count($events) ?></strong> event(s)</p>
<p id="async-status" class="error-text" aria-live="polite"></p>
<section id="event-grid" class="card-grid" data-can-write="<?= $canWrite ? '1' : '0' ?>">
  <?php foreach ($events as $ev): ?>
    <article class="card event-card">
      <span class="eyebrow"><?= View::e($ev['event_date']) ?></span>
      <h2><a href="<?= \App\Support\Url::base() ?>/event-show.php?id=<?= (int)$ev['event_id'] ?>"><?= View::e($ev['title']) ?></a></h2>
      <p class="meta"><strong>School:</strong> <?= View::e($ev['school_name']) ?><br>
        <strong>Venue:</strong> <?= View::e($ev['venue']) ?><br>
        <strong>Entries:</strong> <?= (int)$ev['reg_count'] ?></p>
      <div class="card-actions">
        <a class="button-ghost" href="<?= \App\Support\Url::base() ?>/registration-form.php?event_id=<?= (int)$ev['event_id'] ?>">Register</a>
        <?php if ($canWrite): ?>
          <a class="button-ghost" href="<?= \App\Support\Url::base() ?>/event-form.php?id=<?= (int)$ev['event_id'] ?>">Edit</a>
          <form method="post" action="<?= \App\Support\Url::base() ?>/event-delete.php" class="inline" data-confirm="Delete this event and all its registrations?">
            <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$ev['event_id'] ?>">
            <button class="button-danger">Delete</button>
          </form>
        <?php endif; ?>
      </div>
    </article>
  <?php endforeach; ?>
  <?php if (!$events): ?><p class="muted">No events match.</p><?php endif; ?>
</section>
<?php $scripts = ['events-live.js']; ?>
