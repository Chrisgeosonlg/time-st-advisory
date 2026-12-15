// Cookie consent. Nothing optional loads before the visitor accepts, and the choice can be changed from the footer.
(() => {
  const box = document.getElementById('consent'), title = document.getElementById('consent-title');
  const id = box.dataset.stats;
  const secure = location.protocol === 'https:' ? '; Secure' : '';
  const read = () => (document.cookie.match(/(?:^|; )cookie_choice=(yes|no)/) || [])[1];

  const loadStats = () => {
    if (!id || window.gtag) return;
    window.dataLayer = [];
    window.gtag = function () { dataLayer.push(arguments); };
    gtag('js', new Date());
    gtag('config', id);
    const s = document.createElement('script');
    s.async = true;
    s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(id);
    document.head.append(s);
  };
  const clearStats = () => {
    const host = location.hostname.split('.');
    document.cookie.split('; ').map(c => c.split('=')[0]).filter(n => n.startsWith('_ga')).forEach(n => {
      document.cookie = `${n}=; Max-Age=0; Path=/`;
      host.forEach((_, i) => { document.cookie = `${n}=; Max-Age=0; Path=/; Domain=${host.slice(i).join('.')}`; });
    });
  };

  box.addEventListener('click', m => {
    const choice = m.target.dataset.choice;
    if (!choice) return;
    const before = read();
    document.cookie = `cookie_choice=${choice}; Max-Age=${180 * 86400}; SameSite=Lax${secure}`;
    const inside = box.contains(document.activeElement);
    box.hidden = true;
    if (opener) { if (inside) opener.focus(); opener = null; }
    if (choice === 'yes') loadStats();
    else if (before === 'yes') { clearStats(); if (window.gtag) location.reload(); }
  });

  let opener = null;
  document.querySelectorAll('.cookie-settings').forEach(b => {
    b.hidden = false;
    b.addEventListener('click', () => { opener = b; box.hidden = false; title.focus(); });
  });

  const choice = read();
  if (choice === 'yes') loadStats();
  else if (!choice) box.hidden = false;
})();
