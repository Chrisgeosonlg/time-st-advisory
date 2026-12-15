<section class="pad ink" id="values"><div class="wrap"><h2><?= $principles_title ?? 'What supports our work' ?></h2>
<div class="principles"><?= arch() ?>
<?php foreach ([['p1','Sound judgement','We weigh each situation carefully before we advise.'],['p2','Confidentiality','Employee and company matters are handled with discretion.'],['p3','Professionalism','We hold our work to a high and consistent standard.'],['p4','Business understanding','Our solutions are aligned with each client’s objectives.']] as $p): ?>
<div class="<?= $p[0] ?>"><h3><?= $p[1] ?></h3><p><?= $p[2] ?></p></div><?php endforeach ?></div></div></section>
