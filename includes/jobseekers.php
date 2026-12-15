<?php if ($cfg['portal_url']): // Job seekers keep their CV on the careers portal. Set $plain for a white background ?>
<section class="pad post flip<?= empty($plain) ? ' sand' : '' ?>" id="your-cv"><div class="wrap">
  <div><h2>Keep your CV ready for the next job</h2>
    <p class="lead">Create a free account on our careers portal, add your CV once and update it whenever something changes.</p>
    <div class="actions"><a class="btn" href="<?= e($cfg['portal_url']) ?>/register">Create your account</a><a class="link" href="<?= e($cfg['portal_url']) ?>/me/profile">Already registered? Update your CV</a></div>
    <div class="opening" aria-hidden="true"><small>One profile, three CV styles</small>
      <ul class="cvs"><?php foreach ([
        ['Modern', '<path class="d" d="M0 0h22v84H0z"/><circle class="g" cx="11" cy="13" r="6"/><path class="w" d="M5 27h12M5 33h12M5 39h8"/><path d="M29 12h24M29 22h24M29 28h20M29 40h24M29 46h24M29 52h16M29 64h24M29 70h18"/>'],
        ['Classic', '<path class="t" d="M18 11h24"/><path d="M22 18h16M7 28h46M7 38h46M7 44h46M7 50h34M7 62h46M7 68h40"/>'],
        ['Minimal', '<path class="t" d="M7 12h26"/><path class="y" d="M7 19h12"/><path d="M7 32h9M22 32h31M22 38h31M22 44h20M7 56h9M22 56h31M22 62h31M22 68h16"/>'],
      ] as [$style, $lines]): ?><li><svg viewBox="0 0 60 84"><?= $lines ?></svg><?= $style ?></li><?php endforeach ?></ul></div></div>
  <ol class="steps"><?php foreach ([
    ['Create your account', 'All you need is your name, an email address and a password.'],
    ['Add your CV and certificates', 'Upload them once and use them for every application.'],
    ['Keep your CV up to date', 'Edit your profile or replace your CV at any time, then download it in the style you like.'],
    ['Apply and follow your progress', 'Apply in a few clicks and see where each application stands.'],
  ] as [$step, $text]): ?><li><h3><?= $step ?></h3><p><?= $text ?></p></li><?php endforeach ?></ol>
</div></section>
<?php endif ?>
