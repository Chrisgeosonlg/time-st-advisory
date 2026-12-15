// Time ST Advisory Careers: small progressive enhancements (the site works without JavaScript).
(function () {
  'use strict';

  // Mobile menu.
  const btn = document.querySelector('[data-menu]');
  const nav = document.getElementById('nav');
  if (btn && nav) {
    btn.addEventListener('click', () => {
      const open = nav.classList.toggle('open');
      btn.setAttribute('aria-expanded', String(open));
    });
  }

  // Buttons that need a second thought: <button data-confirm="Are you sure?">.
  document.addEventListener('submit', (e) => {
    const submitter = e.submitter;
    const msg = (submitter && submitter.dataset.confirm) || e.target.dataset.confirm;
    if (msg && !window.confirm(msg)) e.preventDefault();
  });

  // Filters that apply as soon as they change.
  document.querySelectorAll('[data-autosubmit]').forEach((form) => {
    form.addEventListener('change', (e) => {
      if (e.target.matches('select, input[type=checkbox]')) form.requestSubmit();
    });
  });

  // Status form: show the candidate-message box only when "email the candidate" is ticked.
  const notify = document.querySelector('[data-notify]');
  const messageBox = document.querySelector('[data-message-box]');
  if (notify && messageBox) {
    const sync = () => { messageBox.hidden = !notify.checked; };
    notify.addEventListener('change', sync);
    sync();
  }

  // Suggested wording for the candidate when the status changes.
  const statusSelect = document.querySelector('[data-status-select]');
  const message = document.querySelector('[data-message]');
  if (statusSelect && message) {
    let touched = false;
    message.addEventListener('input', () => { touched = true; });
    statusSelect.addEventListener('change', () => {
      const opt = statusSelect.selectedOptions[0];
      if (!touched || !message.value.trim()) { message.value = (opt && opt.dataset.template) || ''; touched = false; }
    });
  }

  // Show the chosen file's name next to the upload button.
  document.querySelectorAll('input[type=file][data-title-target]').forEach((input) => {
    input.addEventListener('change', () => {
      const target = document.getElementById(input.dataset.titleTarget);
      const f = input.files && input.files[0];
      if (target && f && !target.value) target.value = f.name.replace(/\.[^.]+$/, '').slice(0, 120);
    });
  });

  // Profile form: add / remove experience and education entries.
  document.addEventListener('click', (e) => {
    const add = e.target.closest('[data-add-entry]');
    if (add) {
      const kind = add.dataset.addEntry;
      const tpl = document.getElementById(`tpl-${kind}`);
      const box = document.querySelector(`[data-repeat="${kind}"]`);
      if (tpl && box) {
        box.appendChild(tpl.content.cloneNode(true));
        const first = box.lastElementChild && box.lastElementChild.querySelector('input');
        if (first) first.focus();
      }
      return;
    }
    const remove = e.target.closest('[data-remove-entry]');
    if (remove) {
      const entry = remove.closest('.entry');
      const box = entry && entry.parentElement;
      if (!entry || !box) return;
      // Keep one (empty) row so the section stays visible.
      if (box.children.length > 1) entry.remove();
      else entry.querySelectorAll('input, textarea').forEach((f) => { f.value = ''; });
    }
  });

  // Long-running forms (reading a CV): show progress and prevent double submits.
  document.querySelectorAll('form[data-busy]').forEach((form) => {
    form.addEventListener('submit', () => {
      const btn = form.querySelector('button[type=submit]');
      if (btn) { btn.disabled = true; btn.textContent = form.dataset.busy; }
    });
  });

  // CV template picker: highlight the chosen style.
  document.querySelectorAll('.tpl input[type=radio]').forEach((radio) => {
    radio.addEventListener('change', () => {
      document.querySelectorAll('.tpl').forEach((t) => t.classList.toggle('on', t.contains(radio) && radio.checked));
    });
  });

  // Sign signed-in users out after the idle limit, matching the server.
  const idle = Number(document.body.dataset.idleMs || 0);
  if (idle && document.body.dataset.signedIn === '1') {
    let timer;
    const reset = () => {
      clearTimeout(timer);
      timer = setTimeout(() => { window.location.href = '/login?expired=1'; }, idle + 5000);
    };
    ['click', 'keydown', 'scroll'].forEach((ev) => document.addEventListener(ev, reset, { passive: true }));
    reset();
  }
}());
