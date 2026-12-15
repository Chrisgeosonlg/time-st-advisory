<?php // $skip leaves out the insight whose page is open ?>
<ul class="sectors insights"><?php foreach (require __DIR__ . '/insights.php' as $n): if ($n[0] === ($skip ?? '')) continue; ?>
<li><a href="<?= $n[0] ?>.php"><?= sector_picture($n) ?><h3><?= $n[1] ?></h3><p><?= $n[2] ?></p><span class="more">Learn more</span></a></li><?php endforeach ?></ul>
