<?php $title = 'Industries | Time ST Advisory'; $description = 'HR experience gained in oil and gas, construction and banking.';
require 'includes/header.php'; ?>
<section class="head"><div class="wrap"><h1>Experience from demanding workplaces</h1><p>Our professional experience comes from three sectors where managing a workforce is complex.</p></div></section>
<section class="pad"><div class="wrap industries"><?php foreach ($sectors as $s): ?><article id="<?= $s[0] ?>"><div><svg viewBox="0 0 280 288" aria-hidden="true"><?= $s[3] ?></svg></div><div><h2><?= $s[1] ?></h2><p class="lead"><?= $s[2] ?></p></div></article><?php endforeach ?></div></section>
<section class="pad sand"><div class="wrap split"><h2>In another industry?</h2><div><p class="lead">Tell us how your organisation works and we will discuss what would help.</p><a class="link" href="contact.php">Talk to us</a></div></div></section>
<?php require 'includes/cta.php'; require 'includes/footer.php';
