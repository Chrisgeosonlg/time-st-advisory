// Preview copy only: forms need the real portal, and job searches filter the sample jobs in the page
(() => {
  const ROOT = '/time-st-advisory/portal/';
  const note = (text) => { let n = document.querySelector('.pv-note'); if (!n) { n = document.createElement('div'); n.className = 'pv-note'; n.setAttribute('role', 'status'); document.body.append(n); } n.textContent = text; clearTimeout(note.t); note.t = setTimeout(() => n.remove(), 6000); };
  document.addEventListener('submit', (s) => {
    const a = s.target.getAttribute('action') || '';
    if (s.target.method === 'get' && /\/jobs\/$/.test(a)) return;
    s.preventDefault(); s.stopImmediatePropagation();
    if (a.endsWith('/logout/')) { location.href = ROOT; return; }
    note(/\/(login|register|employers)\/$/.test(a) ? 'This is a preview, so nothing was sent. Use “View as” at the top to see each account.' : 'This is a preview, so nothing was sent or changed.');
  }, true);
  document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('form.filters');
    if (!form || !/\/jobs\/$/.test(location.pathname)) return;
    const q = new URLSearchParams(location.search); let n = 0, any = false;
    for (const k of ['q', 'category', 'type', 'location']) { if (q.get(k)) { any = true; if (form.elements[k]) form.elements[k].value = q.get(k); } }
    const cards = [...document.querySelectorAll('.job-card')];
    cards.forEach((c) => { const t = c.textContent.toLowerCase(), ok = ['q', 'category', 'type', 'location'].every((k) => t.includes((q.get(k) || '').trim().toLowerCase())); c.hidden = !ok; n += ok; });
    const sub = document.querySelector('.page-head .sub'); if (any && sub) sub.textContent = n + ' open position' + (n === 1 ? '' : 's') + ' matching your search';
  });
})();
