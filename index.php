<?php $title = 'Time ST Advisory | HR support in Dar es Salaam'; $description = 'Recruitment support, payroll administration, onboarding, leave, performance management and monthly HR reports for organisations in Dar es Salaam, Tanzania.';
require 'includes/header.php'; ?>
<?php $photo = 'assets/img/hero.jpg'; // Add a photo with this name and it replaces the arch ?>
<section class="hero<?= is_file($photo) ? ' has-photo' : '' ?>">
  <?php if (is_file($photo)): ?><img class="photo" src="<?= $photo ?>" alt=""><?php else: echo arch('build'); endif ?>
  <div class="wrap"><div class="card">
    <h1>Looking for a job?</h1><p>Search the roles we are recruiting for and find your match.</p>
    <?php require 'includes/search.php' ?>
    <h2>Looking to hire?</h2><p>We help you hire, pay, support and manage your people well.</p>
    <a class="btn" href="contact.php">Request a quote</a>
    <div class="popular"><span>Popular links</span><ul><li><a href="services.php">HR services</a></li><li><a href="industries.php">Industries</a></li><li><a href="careers.php#vacancies">All vacancies</a></li><li><a href="about.php">About us</a></li></ul></div>
  </div></div>
</section>
<?php $photo = 'assets/img/intro.jpg'; // Add a photo with this name and it replaces the arch ?>
<section class="pad"><div class="wrap">
  <div class="intro"><div><h2>People hold your organisation together.</h2><p>We bridge the gap between business goals and the people who deliver them. Our support is practical, confidential and shaped around how your business works.</p><a class="link" href="about.php">More about us</a></div>
  <div class="frame"><?php if (is_file($photo)): ?><img src="<?= $photo ?>" alt="" loading="lazy"><?php else: echo arch(); endif ?></div></div>
  <h2 class="mid">What you can expect from us</h2>
  <ul class="facts"><?php foreach ([
    ['About 8 years', 'Professional HR experience'],
    ['3 industries', 'Oil and gas, construction and banking'],
    ['6 services', 'From recruitment to reporting'],
    ['Every month', 'An HR report for your management'],
    ['Confidential', 'Employee and company matters handled with discretion'],
    ['Dar es Salaam', 'Where we are based'],
  ] as [$big, $small]): ?><li><strong><?= $big ?></strong><?= $small ?></li><?php endforeach ?></ul>
</div></section>
<section class="pad sand"><div class="wrap"><h2>HR support from hiring to reporting</h2>
<ul class="services"><?php foreach ($services as $s): ?><li><a href="services.php#<?= $s[0] ?>"><h3><?= $s[1] ?></h3><p><?= $s[2] ?></p></a></li><?php endforeach ?></ul></div></section>
<?php require 'includes/principles.php' ?>
<section class="pad"><div class="wrap"><h2>Industries we know</h2><div class="sectors"><?php foreach ($sectors as $s): ?><a href="industries.php#<?= $s[0] ?>"><svg viewBox="0 0 280 288" aria-hidden="true"><?= $s[3] ?></svg><h3><?= $s[1] ?></h3></a><?php endforeach ?></div></div></section>
<?php require 'includes/cta.php'; require 'includes/footer.php';
