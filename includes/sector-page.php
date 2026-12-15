<?php // Shared layout for the industry pages. Each page sets $industry.
require_once __DIR__ . '/data.php';
$sec = array_values(array_filter($sectors, fn($s) => $s[0] === $industry))[0];
$title = $sec[1] . ' | Time ST Advisory'; $description = 'HR support for ' . ($sec[1] === 'Telecoms and IT' ? 'telecoms and IT' : lcfirst($sec[1])) . ' employers in Tanzania.';
require __DIR__ . '/header.php'; ?>
<section class="head"><div class="wrap sector-head"><div><p class="back"><a href="industries.php">All industries</a></p><h1><?= $sec[1] ?></h1><p><?= $sec[2] ?></p><a class="btn" href="contact.php">Request a quote</a></div><div><?= sector_picture($sec) ?></div></div></section>
<section class="pad"><div class="wrap split"><h2>What employers often need to manage</h2><div><ul class="points"><?php foreach ($sec[5] as $p): ?><li><?= $p ?></li><?php endforeach ?></ul>
<?php if ($sec[4]): ?><p class="lead known">Our professional HR experience includes this industry.</p><?php endif ?></div></div></section>
<section class="pad sand"><div class="wrap"><h2 class="mid">Services that can help</h2><?php $all = $services; $services = array_filter($all, fn($s) => in_array($s[0], $sec[6], true)); require __DIR__ . '/service-cards.php'; $services = $all ?></div></section>
<section class="pad"><div class="wrap"><h2 class="mid">Other industries</h2><?php $skip = $industry; require __DIR__ . '/sector-cards.php' ?></div></section>
<?php require __DIR__ . '/cta.php'; require __DIR__ . '/footer.php';
