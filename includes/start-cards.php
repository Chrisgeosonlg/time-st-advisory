<?php if ($cfg['portal_url']): // The two ways into the careers portal, directly under the hero ?>
<section class="start" aria-label="Get started on our careers portal"><div class="wrap"><?php foreach ([
  ['Job seekers', 'Keep your CV ready for the next job', 'Add your CV once, update it at any time and apply in a few clicks.', 'register', 'Create your account', '#your-cv', 'btn',
    '<path d="M14 6h24l12 12v40H14z"/><path d="M38 6v12h12"/><circle class="g" cx="27" cy="27" r="5"/><path d="M22 42h20M22 49h14"/>'],
  ['Employers', 'Post your own job openings', 'Publish your openings and manage every applicant in one place.', 'employers', 'Register your organisation', '#post-a-job', 'btn gold',
    '<path d="M6 25h9L46 10v40L15 35H6z"/><path d="M18 36l4 18h8l-4-14"/><path class="g" d="M53 22c4 4 4 12 0 16"/>'],
] as [$who, $head, $text, $path, $label, $more, $class, $icon]): ?><div><svg class="icon" viewBox="0 0 64 64" aria-hidden="true"><?= $icon ?></svg>
  <div><p class="who-for"><?= $who ?></p><h2><?= $head ?></h2><p><?= $text ?></p><div class="actions"><a class="<?= $class ?>" href="<?= e($cfg['portal_url']) . '/' . $path ?>"><?= $label ?></a><a class="link" href="<?= $more ?>">See how it works</a></div></div></div><?php endforeach ?></div></section>
<?php endif ?>
