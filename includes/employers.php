<?php if ($cfg['portal_url']): // Employers post their own openings on the careers portal ?>
<section class="pad ink post" id="post-a-job"><div class="wrap">
  <div><h2>Post your own job openings</h2>
    <p class="lead">Register your organisation on our careers portal, publish your openings and manage every applicant in one place.</p>
    <div class="actions"><a class="btn gold" href="<?= e($cfg['portal_url']) ?>/employers">Register your organisation</a><a class="link" href="<?= e($cfg['portal_url']) ?>/login">Already registered? Sign in</a></div>
    <div class="opening" aria-hidden="true"><small>Example opening</small><b>Accountant</b><p>Dar es Salaam, full-time</p>
      <ul><li>Received</li><li>Under review</li><li class="now">Shortlisted</li><li>Interview</li><li>Hired</li></ul></div></div>
  <ol class="steps"><?php foreach ([
    ['Register your organisation', 'Add your organisation and contact details. Our team checks each new employer.'],
    ['Post your openings', 'Describe the role, the requirements and the closing date. It goes live once our team approves it.'],
    ['Review your applicants', 'Read CVs and certificates online, all in one list for each opening.'],
    ['Choose who to hire', 'Shortlist candidates, invite them to interview and keep each application up to date.'],
  ] as [$step, $text]): ?><li><h3><?= $step ?></h3><p><?= $text ?></p></li><?php endforeach ?></ol>
</div></section>
<?php endif ?>
