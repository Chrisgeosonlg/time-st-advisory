// Suggests Tanzanian regions in the Location box. The box still accepts any text.
(() => {
  const input = document.getElementById('where'), list = document.getElementById('regions');
  const status = list.parentNode.querySelector('[role=status]'), all = [...list.children];
  let shown = [], at = -1;
  const set = (k, v) => input.setAttribute(k, v);
  set('role', 'combobox'); set('aria-autocomplete', 'list'); set('aria-controls', 'regions'); set('aria-expanded', 'false');

  const mark = i => {
    shown[at]?.setAttribute('aria-selected', 'false');
    at = i;
    const o = shown[at];
    if (!o) return input.removeAttribute('aria-activedescendant');
    o.setAttribute('aria-selected', 'true');
    set('aria-activedescendant', o.id);
    const top = o.offsetTop, end = top + o.offsetHeight;
    if (top < list.scrollTop) list.scrollTop = top;
    else if (end > list.scrollTop + list.clientHeight) list.scrollTop = end - list.clientHeight;
  };
  const close = () => { list.hidden = true; set('aria-expanded', 'false'); mark(-1); };
  // 0: name starts with the text, 1: a later word or a town starts with it, 2: no match
  const rank = (o, t) => {
    if (o.dataset.name.toLowerCase().startsWith(t)) return 0;
    return (' ' + o.textContent.replace(o.dataset.name, o.dataset.name + ' ').toLowerCase()).includes(' ' + t) ? 1 : 2;
  };
  const open = showAll => {
    const t = showAll ? '' : input.value.trim().toLowerCase();
    mark(-1);
    shown = all.filter(o => rank(o, t) < 2).sort((a, b) => rank(a, t) - rank(b, t) || all.indexOf(a) - all.indexOf(b));
    all.forEach(o => { o.hidden = !shown.includes(o); });
    list.append(...shown);
    list.hidden = !shown.length;
    list.scrollTop = 0;
    set('aria-expanded', String(!list.hidden));
    status.textContent = shown.length ? `${shown.length} ${shown.length === 1 ? 'region' : 'regions'} suggested` : 'No region suggested';
  };
  const choose = o => { input.value = o.dataset.name; close(); };
  const isRegion = () => all.some(o => o.dataset.name === input.value);

  input.addEventListener('input', () => open());
  input.addEventListener('click', () => { if (list.hidden) open(isRegion()); });
  input.addEventListener('blur', close);
  input.addEventListener('keydown', k => {
    if (k.key === 'ArrowDown' || k.key === 'ArrowUp') {
      k.preventDefault();
      if (list.hidden) open(isRegion());
      const n = shown.length;
      if (n) mark(k.key === 'ArrowDown' ? (at + 1) % n : (at < 1 ? n : at) - 1);
    } else if (k.key === 'Enter' && !list.hidden && at >= 0) { k.preventDefault(); choose(shown[at]); }
    else if (k.key === 'Escape' && !list.hidden) { k.preventDefault(); close(); }
  });
  list.addEventListener('mousedown', m => m.preventDefault()); // keep the cursor in the box
  list.addEventListener('click', m => { const o = m.target.closest('li'); if (o) choose(o); });
})();
