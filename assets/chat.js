// Career assistant: a short guided conversation, then it compares the answers with the open jobs on the portal.
// Answers stay in this browser tab. Only the public list of openings is fetched; nothing the visitor types is sent.
// Other questions get a ready answer from includes/chat.php.
(() => {
  const chat = document.getElementById('chat'), box = document.getElementById('chat-box');
  const open = chat.querySelector('.chat-open'), log = chat.querySelector('.chat-log');
  const form = chat.querySelector('form'), input = form.querySelector('input');
  const bar = chat.querySelector('.chat-bar'), back = chat.querySelector('.chat-back');
  const cfg = JSON.parse(document.getElementById('chat-data').textContent);
  const norm = t => t.toLowerCase().replace(/[^\p{L}\p{N}]+/gu, ' ').trim();
  const clean = t => ' ' + norm(t) + ' ';

  /* Ready answers */
  const answers = [...chat.querySelectorAll('template[data-words]')].map(t => ({ t, words: t.dataset.words.split(',').map(w => clean(w)) }));
  const none = chat.querySelector('template[data-none]'), privacy = chat.querySelector('template[data-privacy]');
  // Whole words score by length; a word that only begins the same way (hire, hired) scores less
  const score = (words, q) => words.reduce((n, w) => {
    if (q.includes(w)) return n + w.length;
    return w.length > 5 && q.includes(w.trimEnd()) ? n + w.length - 2 : n;
  }, 0);
  const find = text => {
    const q = clean(text);
    let best = none, top = 0;
    answers.forEach(x => { const s = score(x.words, q); if (s > top) { top = s; best = x.t; } });
    return best;
  };

  /* Messages */
  const el = (tag, cls, ...kids) => { const d = document.createElement(tag); if (cls) d.className = cls; d.append(...kids); return d; };
  const links = (...pairs) => el('p', 'go', ...pairs.map(([href, text]) => { const l = el('a', '', text); l.href = href; return l; }));
  const add = node => { log.append(node); return node; };
  const copy = template => [...template.content.cloneNode(true).children];
  const say = (...parts) => add(el('div', 'msg', ...parts.map(p => typeof p === 'string' ? el('p', '', p) : p)));
  const clearChoices = () => log.querySelectorAll('.asks').forEach(x => x.remove());
  const mine = text => { clearChoices(); return add(el('div', 'msg mine', text)); };
  const choices = (list, pick) => add(el('p', 'asks', ...list.map(t => {
    const b = el('button', '', t);
    b.type = 'button';
    b.addEventListener('click', () => { const m = mine(t); pick(t); settle(m); });
    return b;
  })));
  const fine = matchMedia('(pointer:fine)').matches;
  // Keeps the visitor's last message and the reply to it in view
  const settle = m => {
    log.scrollTop = m.offsetTop - log.offsetTop - 12;
    if (!box.hidden) (fine ? input : log).focus({ preventScroll: true });
  };

  /* Job fields, named as in the portal: words that point to each one, then fields close to it */
  const fields = {
    'Accounting & Finance': ['account accounts accountant accounting finance financial audit auditor cashier bank banking banker teller tax credit loans treasury bookkeeper mhasibu uhasibu', ['Administration']],
    'Administration': ['admin administrator administration administrative office secretary receptionist reception clerk records karani ofisi', ['Human Resources', 'Customer Service']],
    'Customer Service': ['customer client service call centre center helpdesk care wateja', ['Sales', 'Administration', 'Hospitality']],
    'Engineering': ['engineer engineering technician mechanic mechanical electrical electrician civil construction builder welder plumber mining surveyor maintenance fundi mhandisi', ['Logistics & Transport']],
    'Health': ['health nurse nursing doctor clinical clinician medical medicine pharmacist pharmacy laboratory hospital midwife muuguzi daktari afya', ['NGO & Development']],
    'Hospitality': ['hotel hospitality chef cook kitchen waiter waitress housekeeping housekeeper tourism tour guide lodge restaurant barista mpishi hoteli utalii', ['Customer Service']],
    'Human Resources': ['hr human resources recruiter recruitment recruiting payroll talent training', ['Administration']],
    'IT & Software': ['it ict software developer programmer programming computer network systems web website data cyber technology telecom telecoms kompyuta', ['Engineering']],
    'Logistics & Transport': ['logistics transport driver driving warehouse store storekeeper supply procurement fleet delivery shipping clearing forwarding dereva usafirishaji ghala', ['Administration']],
    'Marketing & Communications': ['marketing communications communication brand branding digital social media content advertising public relations journalist graphic designer design masoko', ['Sales']],
    'NGO & Development': ['ngo development project programme program community humanitarian donor monitoring evaluation field', ['Health', 'Administration']],
    'Sales': ['sales salesperson selling seller retail merchandiser shop business muuzaji mauzo duka', ['Marketing & Communications', 'Customer Service']],
  };
  const industryField = {
    'Banking': 'Accounting & Finance', 'Construction': 'Engineering', 'Mining': 'Engineering', 'Oil and gas': 'Engineering', 'Manufacturing': 'Engineering',
    'Tourism and hospitality': 'Hospitality', 'Transport and logistics': 'Logistics & Transport', 'Telecoms and IT': 'IT & Software', 'Healthcare': 'Health', 'Retail': 'Sales',
  };
  // Words that say little about the kind of work
  const filler = new Set('an and the of in for at to as am my me is was be job jobs work working like want would looking any kind same senior junior head chief lead assistant manager officer executive coordinator specialist supervisor intern internship support staff staffs team trainee graduate degree diploma certificate bachelor master studying student university college kazi ya na wa'.split(' '));
  const tokens = t => norm(t).split(' ').filter(w => w.length > 1 && !filler.has(w));
  // "accountant" and "accounting" count as the same word
  const same = (x, y) => {
    if (x === y) return true;
    let n = 0;
    while (n < x.length && x[n] === y[n]) n++;
    return n >= 5 && n >= Math.max(x.length, y.length) - 4;
  };
  const guess = text => {
    const list = tokens(text);
    return Object.keys(fields).map(f => [f, list.filter(w => fields[f][0].split(' ').some(k => same(w, k))).length])
      .filter(x => x[1]).sort((x, y) => y[1] - x[1]).map(x => x[0]).slice(0, 2);
  };

  /* Open jobs on the portal */
  const load = async () => {
    if (!cfg.portal) return null;
    try {
      const r = await fetch(cfg.portal + '/api/openings', { credentials: 'omit', signal: AbortSignal.timeout(10000) });
      return r.ok ? await r.json() : null;
    } catch { return null; }
  };
  const towns = r => cfg.regions[r].split(',').filter(t => norm(t) !== 'zanzibar');
  const region = text => {
    const t = clean(text), all = Object.keys(cfg.regions);
    return all.find(r => t.includes(clean(r))) || all.find(r => towns(r).some(town => t.includes(clean(town))));
  };
  const placeFits = (job, where) => {
    const at = clean(job.location), r = region(where);
    if (where === ANYWHERE || !at.trim() || at === ' tanzania ' || / (remote|anywhere|nationwide) /.test(at)) return true;
    return at.includes(clean(where)) || (!!r && [r, ...towns(r)].some(p => at.includes(clean(p))));
  };
  // Turns the answers into job fields and words to look for
  const wanted = () => {
    const past = a.title || a.study || '';
    let text = a.want, list;
    if (a.want === SAME) {
      text = past;
      list = guess(past);
      if (!list.length && industryField[a.industry]) list = [industryField[a.industry]];
    } else if (cfg.fields.includes(a.want)) {
      list = [a.want];
      text = guess(past).includes(a.want) ? past : '';
    } else list = guess(a.want);
    return { list, words: tokens(text), near: list.flatMap(f => fields[f] ? fields[f][1] : []) };
  };
  // kind 2: the work, place and type all suit. kind 1: close. kind 0: not related
  const match = jobs => {
    const w = wanted();
    return jobs.map(job => {
      const title = tokens(job.title), about = tokens(job.about || '');
      const exact = w.words.some(x => title.some(y => same(x, y))), field = w.list.includes(job.category);
      const near = w.near.includes(job.category) || w.words.some(x => x.length > 4 && about.some(y => same(x, y)));
      const place = placeFits(job, a.where), type = a.type === ANY || a.type === job.type;
      const starter = a.years === 'None yet' && job.type === 'Internship', suits = exact || field;
      const why = [];
      if (!suits) why.push('Related work: ' + job.category);
      if (!place) why.push('In ' + job.location);
      if (!type) why.push(job.type);
      return {
        job, why, kind: !suits && !near ? 0 : suits && place && type ? 2 : 1,
        points: (exact ? 4 : 0) + (field ? 3 : 0) + (near ? 1 : 0) + (place ? 2 : 0) + (type ? 1 : 0) + (starter ? 1 : 0),
      };
    }).filter(r => r.kind).sort((x, y) => y.kind - x.kind || y.points - x.points);
  };
  const card = ({ job, why }) => {
    const d = job.deadline && new Date(job.deadline + 'T00:00:00');
    const c = el('div', 'job', el('b', '', job.title), el('p', '', [job.company, job.location, job.type].filter(Boolean).join(', ')));
    if (why.length) c.append(el('p', 'differs', why.join('. ')));
    if (d && !isNaN(d)) c.append(el('p', '', 'Apply by ' + d.toLocaleDateString('en-GB', { day: 'numeric', month: 'long' })));
    c.append(links([cfg.portal + '/jobs/' + Number(job.id), 'View and apply']));
    return c;
  };

  /* The conversation */
  const ANYWHERE = 'Anywhere in Tanzania', ANY = 'Any type', SAME = 'The same kind of work', FIRST = 'This will be my first job';
  const AGREE = 'I agree', HIRING = 'I am hiring', ASK = 'I have a question', BEGIN = 'Help me find a job';
  let a = {}, path = [], step = null;
  const short = (t, n = 60) => t.replace(/\s+/g, ' ').trim().slice(0, n);
  const pickFrom = (list, t) => list.find(o => norm(o) === norm(t)) || (norm(t).length > 2 && list.find(o => clean(o).includes(' ' + norm(t))));
  const question = () => { say('Of course. Type your question below.'); free(); };

  // Each step: the question, its buttons, and what a reply does. take returns false when the reply does not answer the question.
  const steps = {
    consent: {
      ask: () => say('I will ask a few questions about your work. Your answers stay in this browser tab and are not sent to us.', ...copy(privacy)),
      options: () => [AGREE, HIRING, ASK],
      take: t => {
        if (t === ASK) question();
        else if (t === HIRING) { reply('post a job'); reply('quote'); free(); }
        else if (/^(i )?(agree|accept|yes|ok|okay|sure|ndiyo|ndio|nakubali)\b/i.test(t)) { a.agreed = true; go('name'); }
        else if (/^(no|nope|hapana|i do not agree|i don.t agree)\b/i.test(t)) {
          say('That is fine. You can search the openings yourself, or ask me a question.', links([cfg.openings, 'See all openings']));
          free();
        } else return false;
        return true;
      },
    },
    name: {
      ask: () => say('Thank you. What is your name?'),
      again: 'Please type the name you would like me to use.',
      take: t => {
        const n = short(t.replace(/^\s*((hi|hello|habari)\b[\s,]*)?(my name is|i am|i.m|it is|it.s|naitwa|jina langu ni)\s+/i, ''), 40).replace(/[.!,]+$/, '');
        if (!/\p{L}/u.test(n)) return false;
        a.name = n[0].toUpperCase() + n.slice(1);
        go('now');
        return true;
      },
    },
    now: {
      ask: () => say(`Nice to meet you, ${a.name}. What are you doing at the moment?`),
      options: () => ['Working', 'Looking for work', 'Student or recent graduate'],
      take: t => {
        const q = norm(t);
        const now = /stud|graduat|school|college|universit|mwanafunzi/.test(q) ? 'study' : /look|unemploy|not (work|employ)|no (job|work)|searching|natafuta/.test(q) ? 'look' : /work|employ|business|nafanya/.test(q) ? 'work' : null;
        if (!now) return false;
        a = { agreed: true, name: a.name, now };
        go(now === 'study' ? 'study' : 'title');
        return true;
      },
    },
    study: { ask: () => say('What are you studying, or what did you study?'), take: t => { a.study = short(t); go('years'); return true; } },
    title: {
      ask: () => say(a.now === 'work' ? 'What is your job title?' : 'What was your most recent job title?'),
      options: () => a.now === 'look' ? [FIRST] : [],
      take: t => {
        delete a.title;
        if (t === FIRST) { a.years = 'None yet'; go('want'); } else { a.title = short(t); go('industry'); }
        return true;
      },
    },
    industry: {
      ask: () => say(a.now === 'work' ? 'Which industry do you work in?' : 'Which industry was that in?'),
      options: () => [...cfg.industries, 'Other'],
      take: t => {
        a.industry = pickFrom(cfg.industries, t) || cfg.industries.find(i => industryField[i] && guess(t)[0] === industryField[i]) || short(t);
        go('years');
        return true;
      },
    },
    years: {
      ask: () => say('How much work experience do you have?'),
      options: () => ['None yet', '1 to 2 years', '3 to 5 years', 'More than 5 years'],
      take: t => {
        const n = (t.match(/\d+/) || [])[0];
        const years = steps.years.options().find(o => o === t) || (/^(no|none|zero|hakuna|less)/i.test(t) || n === '0' ? 'None yet' : n ? (n > 5 ? 'More than 5 years' : n > 2 ? '3 to 5 years' : '1 to 2 years') : null);
        if (!years) return false;
        a.years = years;
        go('want');
        return true;
      },
    },
    want: {
      ask: () => say('What work would you like to do next? Choose a field or type a job title.'),
      options: () => [...(a.title ? [SAME] : []), ...cfg.fields.filter(f => f !== 'Other')],
      take: t => {
        a.want = cfg.fields.find(f => norm(f) === norm(t)) || (norm(t) === norm(SAME) && a.title ? SAME : short(t));
        go('where');
        return true;
      },
    },
    where: {
      ask: () => say('Where would you like to work? Choose a place or type your region.'),
      options: () => ['Dar es Salaam', 'Arusha', 'Dodoma', 'Mwanza', ANYWHERE],
      take: t => { a.where = /any ?where|any place|popote/i.test(t) ? ANYWHERE : region(t) || short(t, 40); go('type'); return true; },
    },
    type: {
      ask: () => say('What type of job suits you?'),
      options: () => [...cfg.types, ANY],
      take: t => {
        const type = /\bany\b|yoyote/i.test(t) ? ANY : pickFrom(cfg.types, t);
        if (!type) return false;
        a.type = type;
        go('done');
        return true;
      },
    },
    done: { ask: () => { results(); } },
  };
  const order = ['consent', 'name', 'now', 'title', 'industry', 'years', 'want', 'where', 'type', 'done'];

  const save = () => {
    try {
      if (a.agreed && step) sessionStorage.setItem('career', JSON.stringify({ a, path, step }));
      else sessionStorage.removeItem('career');
    } catch { /* storage is off */ }
  };
  const progress = () => {
    const pct = Math.round(order.indexOf(step === 'study' ? 'title' : step) / (order.length - 1) * 100);
    bar.hidden = !pct || pct < 0;
    bar.querySelector('progress').value = pct;
    bar.querySelector('span').textContent = pct + '%';
    back.hidden = step === 'name' || step === 'done';
  };
  const offer = () => { const o = steps[step].options?.(); if (o?.length) choices(o, take); };
  const show = () => { steps[step].ask(); offer(); };
  const go = next => { path.push(next); step = next; save(); progress(); show(); };
  const restart = () => { a = {}; path = []; go('consent'); };
  const reply = text => say(...copy(find(text)));
  // Outside the guided questions: ready answers only
  const free = () => { step = null; save(); bar.hidden = true; choices([BEGIN], restart); };

  const take = text => {
    if (!step) { if (norm(text) === norm(BEGIN)) restart(); else { reply(text); free(); } return; }
    if (step === 'done') { reply(text); after(); return; }
    const asking = /\?\s*$/.test(text);
    if (!asking && steps[step].take(text)) return;
    // A question, or a reply that does not fit: answer it if possible, then ask again
    if (step === 'consent') { reply(text); say(...copy(privacy)); offer(); }
    else if (asking) { reply(text); show(); }
    else { say(steps[step].again || 'Please choose one of the answers below.'); offer(); }
  };

  const after = () => choices(['Try a different job', 'Change the place', 'Start again', ASK], t => {
    if (t === ASK) return question();
    if (t === 'Start again') return restart();
    const to = t === 'Change the place' ? 'where' : 'want';
    path = path.slice(0, path.indexOf(to));
    go(to);
  });

  const advice = () => {
    const tips = [];
    if (a.years === 'None yet' && a.type !== 'Internship' && a.type !== ANY) tips.push('Look at internships too. They give you experience and a reference for your next job.');
    if (a.where !== ANYWHERE) tips.push('If you can move, look at other regions as well.');
    tips.push(a.years === 'None yet' || a.years === '1 to 2 years' ? 'Add your certificates, projects and voluntary work to your CV.' : 'Put your most recent work and results at the top of your CV.');
    return el('ul', '', ...tips.map(t => el('li', '', t)));
  };
  const results = async () => {
    const run = a, wait = say('Thank you. I am checking the openings on our careers portal.');
    const data = await load();
    if (run !== a || step !== 'done') return;
    clearChoices();
    const before = wait.previousElementSibling;
    wait.remove();
    const found = data ? match(data.jobs) : [], good = found.filter(r => r.kind === 2), near = found.filter(r => r.kind === 1);
    const join = [cfg.portal + '/register', 'Create an account'], all = [cfg.openings, 'See all openings'];
    if (!data) say('I could not reach the list of openings just now. You can look at it directly.', links(all));
    else if (good.length) {
      say(`Good news, ${a.name}. ${good.length === 1 ? 'One opening matches' : good.length + ' openings match'} what you are looking for.`, ...good.slice(0, 3).map(card));
      say('To apply, you need a free account with your CV in it.', links(join, all));
    } else {
      if (near.length) say(`I did not find an exact match today, ${a.name}, but ${near.length === 1 ? 'this opening is' : 'these openings are'} close.`, ...near.slice(0, 3).map(card));
      else say(`There is no opening for this kind of work on our portal today, ${a.name}.`);
      say('Create a free account, add your CV and turn on job alerts to hear about new openings in your field.', links(join, all));
      say('While you wait:', advice());
    }
    after();
    settle(before ? before.nextElementSibling : log.firstElementChild);
  };

  /* Opening, closing and typing */
  let started = false;
  const start = () => {
    started = true;
    let old = null;
    try { old = JSON.parse(sessionStorage.getItem('career')); } catch { /* storage is off */ }
    if (old?.a?.agreed && steps[old.step] && Array.isArray(old.path)) {
      ({ a, path, step } = old);
      say(`Welcome back${a.name ? ', ' + a.name : ''}. Let us continue.`);
      progress();
      show();
    } else {
      say('Hello! I am the Time ST Advisory career assistant. I can help you find your next job.');
      restart();
    }
  };
  const toggle = on => {
    box.hidden = !on;
    open.setAttribute('aria-expanded', on);
    open.setAttribute('aria-label', on ? 'Close career assistant' : 'Open career assistant');
    if (on && !started) start();
    if (on) (fine ? input : box).focus();
    else open.focus();
  };
  open.addEventListener('click', () => toggle(box.hidden));
  chat.querySelector('.chat-close').addEventListener('click', () => toggle(false));
  box.addEventListener('keydown', k => { if (k.key === 'Escape') { k.stopPropagation(); toggle(false); } });
  back.addEventListener('click', () => {
    clearChoices();
    path.pop();
    step = path[path.length - 1];
    save();
    progress();
    const last = log.lastElementChild;
    show();
    settle(last.nextElementSibling);
  });
  form.addEventListener('submit', s => {
    s.preventDefault();
    const text = input.value.trim();
    if (!text) return;
    input.value = '';
    const m = mine(text);
    take(text);
    settle(m);
  });
  chat.hidden = false;
})();
