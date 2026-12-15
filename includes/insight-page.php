<?php // Shared layout for the research summaries. Each page sets $insight.
require_once __DIR__ . '/data.php';
$in = array_values(array_filter(require __DIR__ . '/insights.php', fn($n) => $n[0] === $insight))[0];
$title = $in[1] . ' | Time ST Advisory'; $description = $in[2];
require __DIR__ . '/header.php'; ?>
<section class="head"><div class="wrap sector-head"><div><p class="back"><a href="insights.php">All insights</a></p><h1><?= $in[1] ?></h1><p><?= $in[2] ?></p></div><div><?= sector_picture($in) ?></div></div></section>
<section class="pad"><div class="wrap split"><h2>What the research found</h2><div><ul class="points"><?php foreach ($in[8] as $p): ?><li><?= $p ?></li><?php endforeach ?></ul>
<p class="source">Source: <?= $in[4] ?>, <cite><?= $in[5] ?></cite>, <?= $in[6] ?>. This is our own short summary.</p><a class="link" href="<?= $in[7] ?>">Read the original</a></div></div></section>
<section class="pad sand"><div class="wrap split"><h2>What employers can do</h2><ul class="points"><?php foreach ($in[9] as $p): ?><li><?= $p ?></li><?php endforeach ?></ul></div></section>
<section class="pad"><div class="wrap"><h2 class="mid">Services that can help</h2><?php $all = $services; $services = array_filter($all, fn($s) => in_array($s[0], $in[10], true)); require __DIR__ . '/service-cards.php'; $services = $all ?></div></section>
<section class="pad sand"><div class="wrap"><h2 class="mid">More insights</h2><?php $skip = $insight; require __DIR__ . '/insight-cards.php' ?></div></section>
<?php require __DIR__ . '/cta.php'; require __DIR__ . '/footer.php';
