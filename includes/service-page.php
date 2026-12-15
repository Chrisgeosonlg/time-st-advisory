<?php // Shared layout for the six service pages. Each page sets $slug.
require_once __DIR__ . '/data.php';
$svc = array_values(array_filter($services, fn($s) => $s[0] === $slug))[0];
$title = $svc[1] . ' | Time ST Advisory'; $description = $svc[2];
require __DIR__ . '/header.php'; ?>
<section class="head"><div class="wrap service-head"><div><p class="back"><a href="services.php">All services</a></p><h1><?= $svc[1] ?></h1><p><?= $svc[2] ?></p><a class="btn" href="contact.php?service=<?= $slug ?>">Request a quote</a></div>
<svg class="icon" viewBox="0 0 64 64" aria-hidden="true"><?= $svc[4] ?></svg></div></section>
<section class="pad"><div class="wrap split"><h2>How we help</h2><div><p class="lead"><?= $svc[3] ?></p>
<h3 class="can">This can include</h3><ul class="points"><?php foreach ($svc[5] as $p): ?><li><?= $p ?></li><?php endforeach ?></ul></div></div></section>
<?php if ($slug === 'recruitment-support') require __DIR__ . '/employers.php' ?>
<section class="pad sand"><div class="wrap"><h2 class="mid">Our other services</h2><?php $skip = $slug; require __DIR__ . '/service-cards.php' ?></div></section>
<?php require __DIR__ . '/cta.php'; require __DIR__ . '/footer.php';
