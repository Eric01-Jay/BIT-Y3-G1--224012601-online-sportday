// Refresh the dashboard counters from the JSON API (server-rendered values stay if the call fails).
(async () => {
  try {
    const stats = await window.SSDS.api('/api/dashboard');
    document.querySelectorAll('[data-stat]').forEach((el) => { el.textContent = stats[el.dataset.stat] ?? el.textContent; });
  } catch { /* keep server-rendered numbers */ }
})();
