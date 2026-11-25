// Live search for events via GET /api/events (the plain GET form still works without JS).
(() => {
  const grid = document.querySelector('#event-grid');
  const search = document.querySelector('#event-search');
  const school = document.querySelector('#school-filter');
  const status = document.querySelector('#async-status');
  const count = document.querySelector('#event-count');
  const canWrite = grid.dataset.canWrite === '1';
  const esc = window.SSDS.escapeHtml;

  const card = (e) => `
    <article class="card event-card">
      <span class="eyebrow">${esc(e.event_date)}</span>
      <h2><a href="${esc(window.SSDS.base)}/event-show.php?id=${Number(e.event_id)}">${esc(e.title)}</a></h2>
      <p class="meta"><strong>School:</strong> ${esc(e.school_name)}<br>
        <strong>Venue:</strong> ${esc(e.venue)}<br><strong>Entries:</strong> ${Number(e.reg_count)}</p>
      <div class="card-actions">
        <a class="button-ghost" href="${esc(window.SSDS.base)}/registration-form.php?event_id=${Number(e.event_id)}">Register</a>
        ${canWrite ? `
        <a class="button-ghost" href="${esc(window.SSDS.base)}/event-form.php?id=${Number(e.event_id)}">Edit</a>
        <form method="post" action="${esc(window.SSDS.base)}/event-delete.php" class="inline" data-confirm="Delete this event and all its registrations?">
          <input type="hidden" name="_csrf" value="${esc(window.SSDS.csrf())}">
          <input type="hidden" name="id" value="${Number(e.event_id)}">
          <button class="button-danger">Delete</button>
        </form>` : ''}
      </div>
    </article>`;

  let timer;
  async function load() {
    const params = new URLSearchParams({ q: search.value, school_id: school.value });
    try {
      const { events } = await window.SSDS.api(`/api/events?${params}`);
      grid.innerHTML = events.map(card).join('') || '<p class="muted">No events match.</p>';
      count.textContent = events.length;
      status.textContent = '';
    } catch (e) { status.textContent = e.message; }
  }
  search.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(load, 220); });
  school.addEventListener('change', load);
})();
