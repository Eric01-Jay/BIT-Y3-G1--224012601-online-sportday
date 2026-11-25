// Live search + async status change + async delete for registrations (JSON API).
(() => {
  const body = document.querySelector('#reg-body');
  const search = document.querySelector('#reg-search');
  const status = document.querySelector('#reg-status');
  const event = document.querySelector('#reg-event');
  const note = document.querySelector('#async-status');
  const count = document.querySelector('#reg-count');
  const esc = window.SSDS.escapeHtml;
  const STATUSES = ['Pending', 'Confirmed', 'Cancelled'];

  const row = (r, canManage) => `
    <tr data-id="${Number(r.reg_id)}">
      <td>${esc(r.student_name)}</td>
      <td>${esc(r.class_name)}</td>
      <td>${esc(r.race_category)}</td>
      <td>${esc(r.event_title)}<br><small class="muted">${esc(r.event_date)} · ${esc(r.school_name)}</small></td>
      <td>${canManage
        ? `<select class="status-select js-status" data-id="${Number(r.reg_id)}" aria-label="Change status">
             ${STATUSES.map((s) => `<option${s === r.status ? ' selected' : ''}>${s}</option>`).join('')}</select>`
        : `<span class="badge s-${esc(String(r.status).toLowerCase())}">${esc(r.status)}</span>`}</td>
      <td class="actions">${canManage
        ? `<a class="button-ghost" href="${esc(window.SSDS.base)}/registration-form.php?id=${Number(r.reg_id)}">Edit</a>
           <button class="button-danger js-delete" data-id="${Number(r.reg_id)}">Delete</button>` : ''}</td>
    </tr>`;

  let timer;
  async function load() {
    const params = new URLSearchParams({ q: search.value, status: status.value, event_id: event.value });
    try {
      const { registrations, can_manage } = await window.SSDS.api(`/api/registrations?${params}`);
      body.innerHTML = registrations.map((r) => row(r, can_manage)).join('')
        || '<tr><td colspan="6" class="muted">No registrations match.</td></tr>';
      count.textContent = registrations.length;
      note.textContent = '';
    } catch (e) { note.textContent = e.message; }
  }

  search.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(load, 220); });
  status.addEventListener('change', load);
  event.addEventListener('change', load);

  body.addEventListener('change', async (ev) => {
    const sel = ev.target.closest('.js-status');
    if (!sel) return;
    try {
      await window.SSDS.api('/api/registrations/status', { method: 'POST', body: JSON.stringify({ id: Number(sel.dataset.id), status: sel.value }) });
      note.textContent = '';
    } catch (e) { note.textContent = e.message; load(); }
  });

  body.addEventListener('click', async (ev) => {
    const btn = ev.target.closest('.js-delete');
    if (!btn || !window.confirm('Delete this registration?')) return;
    btn.disabled = true;
    try {
      await window.SSDS.api('/api/registrations/delete', { method: 'POST', body: JSON.stringify({ id: Number(btn.dataset.id) }) });
      btn.closest('tr').remove();
      count.textContent = body.querySelectorAll('tr[data-id]').length;
    } catch (e) { btn.disabled = false; note.textContent = e.message; }
  });

  load(); // upgrade the server-rendered table (adds inline status control for staff)
})();
