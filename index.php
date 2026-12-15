<?php $title = 'Time ST Advisory | HR support in Dar es Salaam'; $description = 'Recruitment support, payroll administration, onboarding, leave, performance management and monthly HR reports for organisations in Dar es Salaam, Tanzania.';
require 'includes/header.php'; ?>
<section class="hero">
  <div class="wrap top"><div><h1>People hold your organisation together.</h1><p>We help you hire, pay, support and manage them well.</p></div><?= arch('build') ?></div>
  <div class="doors"><div class="wrap">
    <div class="hire"><h2>Looking for HR support?</h2><p>Tell us about your team and the help you need.</p><a class="btn" href="contact.php">Request a quote</a></div>
    <div class="seek"><h2>Looking for work?</h2><?php require 'includes/search.php' ?></div>
  </div></div>
</section>
<section class="pad"><div class="wrap split"><h2>We bridge the gap between business goals and the people who deliver them.</h2>
<div><p class="lead">Time ST Advisory is built on about eight years of professional HR experience, gained in oil and gas, construction and banking.</p><p>Managing people well takes more than policies and procedures. It takes sound judgement, confidentiality and a practical understanding of your business.</p><p><a class="link" href="about.php">More about us</a></p></div></div></section>
<section class="pad sand"><div class="wrap"><h2>HR support from hiring to reporting</h2>
<ul class="services"><?php foreach ($services as $s): ?><li><a href="services.php#<?= $s[0] ?>"><h3><?= $s[1] ?></h3><p><?= $s[2] ?></p></a></li><?php endforeach ?></ul></div></section>
<?php require 'includes/principles.php' ?>
<section class="pad"><div class="wrap"><h2>Industries we know</h2><div class="sectors"><?php foreach ($sectors as $s): ?><a href="industries.php#<?= $s[0] ?>"><svg viewBox="0 0 280 288" aria-hidden="true"><?= $s[3] ?></svg><h3><?= $s[1] ?></h3></a><?php endforeach ?></div></div></section>
<?php require 'includes/cta.php'; require 'includes/footer.php';
