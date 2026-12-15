<?php // $skip leaves out the service whose page is open ?>
<ul class="services"><?php foreach ($services as $s): if ($s[0] === ($skip ?? '')) continue; ?>
<li><svg class="icon" viewBox="0 0 64 64" aria-hidden="true"><?= $s[4] ?></svg><h3><?= $s[1] ?></h3><p><?= $s[2] ?></p><a class="btn" href="<?= $s[0] ?>.php" aria-label="Learn more about <?= lcfirst($s[1]) ?>">Learn more</a></li><?php endforeach ?></ul>
