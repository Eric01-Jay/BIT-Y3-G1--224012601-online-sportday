// Fetch wrapper: JSON in/out, CSRF header on every request, readable errors.
window.SSDS = window.SSDS || {};
// Sub-folder support: the server publishes the URL prefix in <meta name="base-url">.
window.SSDS.base = document.querySelector('meta[name="base-url"]')?.content || '';
window.SSDS.url = (path) => window.SSDS.base + path;
window.SSDS.csrf = () => document.querySelector('meta[name="csrf-token"]')?.content || '';
window.SSDS.api = async (path, options = {}) => {
  const res = await fetch(window.SSDS.url(path), {
    credentials: 'same-origin',
    ...options,
    headers: {
      Accept: 'application/json',
      'Content-Type': 'application/json',
      'X-CSRF-Token': window.SSDS.csrf(),
      ...(options.headers || {}),
    },
  });
  const payload = await res.json().catch(() => ({ ok: false, error: 'Invalid JSON from server' }));
  if (!res.ok || payload.ok === false) {
    const msg = payload.error || Object.values(payload.errors || {}).join(' ') || 'Request failed';
    throw new Error(msg);
  }
  return payload.data;
};
window.SSDS.escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g,
  (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
