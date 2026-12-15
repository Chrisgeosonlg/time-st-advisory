<?php // $skip leaves out the industry whose page is open ?>
<ul class="sectors"><?php foreach ($sectors as $s): if ($s[0] === ($skip ?? '')) continue; ?>
<li><a href="<?= $s[0] ?>.php"><?= sector_picture($s) ?><h3><?= $s[1] ?></h3><span class="more">Learn more</span></a></li><?php endforeach ?></ul>
