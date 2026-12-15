// Chat assistant: matches the question to a ready answer from includes/chat.php. Nothing is sent or saved.
(() => {
  const chat = document.getElementById('chat'), box = document.getElementById('chat-box');
  const open = chat.querySelector('.chat-open'), log = chat.querySelector('.chat-log');
  const form = chat.querySelector('form'), input = form.querySelector('input');
  const clean = t => ' ' + t.toLowerCase().replace(/[^\p{L}\p{N}]+/gu, ' ').trim() + ' ';
  const answers = [...chat.querySelectorAll('template[data-words]')].map(t => ({ t, words: t.dataset.words.split(',').map(w => clean(w)) }));
  const none = chat.querySelector('template[data-none]');

  // Whole words score by length; a word that only begins the same way (hire, hired) scores less
  const score = (words, q) => words.reduce((n, w) => {
    if (q.includes(w)) return n + w.length;
    return w.length > 5 && q.includes(w.trimEnd()) ? n + w.length - 2 : n;
  }, 0);
  const find = text => {
    const q = clean(text);
    let best = none, top = 0;
    answers.forEach(a => { const s = score(a.words, q); if (s > top) { top = s; best = a.t; } });
    return best;
  };
  const add = (cls, content) => {
    const d = document.createElement('div');
    d.className = cls;
    d.append(content);
    log.append(d);
    return d;
  };
  const ask = text => {
    add('msg mine', text);
    const reply = add('msg', find(text).content.cloneNode(true));
    log.scrollTop = reply.offsetTop - log.offsetTop - 70;
  };
  const toggle = show => {
    box.hidden = !show;
    open.setAttribute('aria-expanded', show);
    open.setAttribute('aria-label', show ? 'Close chat' : 'Open chat');
    if (show) (matchMedia('(pointer:fine)').matches ? input : box).focus();
    else open.focus();
  };

  open.addEventListener('click', () => toggle(box.hidden));
  chat.querySelector('.chat-close').addEventListener('click', () => toggle(false));
  box.addEventListener('keydown', k => { if (k.key === 'Escape') { k.stopPropagation(); toggle(false); } });
  chat.querySelector('.asks').addEventListener('click', m => { if (m.target.matches('button')) ask(m.target.textContent); });
  form.addEventListener('submit', s => {
    s.preventDefault();
    const text = input.value.trim();
    if (text) ask(text);
    input.value = '';
  });
  chat.hidden = false;
})();
