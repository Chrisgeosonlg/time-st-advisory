<?php $title = 'Time ST Advisory | HR support in Dar es Salaam'; $description = 'Recruitment support, payroll administration, onboarding, leave, performance management and monthly HR reports for organisations in Dar es Salaam, Tanzania.';
require 'includes/header.php'; ?>
<?php $photo = 'assets/img/hero.jpg'; // Add a photo with this name and it replaces the arch ?>
<section class="hero<?= is_file($photo) ? ' has-photo' : '' ?>">
  <?php if (is_file($photo)): ?><img class="photo" src="<?= $photo ?>" alt=""><?php else: echo arch('build'); endif ?>
  <div class="wrap"><div class="card">
    <h1>Looking for a job?</h1><p>Search the roles we are recruiting for and find your match.</p>
    <?php require 'includes/search.php' ?>
    <?php if ($cfg['portal_url']): ?><a class="link join" href="<?= e($cfg['portal_url']) ?>/register">Create an account and add your CV</a><?php endif ?>
    <h2>Looking to hire?</h2><p><?= $cfg['portal_url'] ? 'Post your own openings, or let us help you hire, pay and manage your people.' : 'We help you hire, pay, support and manage your people well.' ?></p>
    <div class="actions"><?php if ($cfg['portal_url']): ?><a class="btn" href="<?= e($cfg['portal_url']) ?>/employers">Post a job</a><a class="btn line" href="contact.php">Request a quote</a><?php else: ?><a class="btn" href="contact.php">Request a quote</a><?php endif ?></div>
    <div class="popular"><span>Popular links</span><ul><li><a href="services.php">HR services</a></li><li><a href="industries.php">Industries</a></li><li><a href="<?= e($openings) ?>">All vacancies</a></li><li><a href="about.php">About us</a></li></ul></div>
  </div></div>
</section>
<?php $photo = 'assets/img/intro.jpg'; // Add a photo with this name and it replaces the arch ?>
<section class="pad"><div class="wrap">
  <div class="intro"><div><h2>People hold your organisation together.</h2><p>We bridge the gap between business goals and the people who deliver them. Our support is practical, confidential and shaped around how your business works.</p><a class="link" href="about.php">More about us</a></div>
  <div class="frame"><?php if (is_file($photo)): ?><img src="<?= $photo ?>" alt="" loading="lazy"><?php else: echo arch(); endif ?></div></div>
  <h2 class="mid">What you can expect from us</h2>
  <ul class="facts"><?php foreach ([
    ['About 8 years', 'Professional HR experience'],
    ['3 industries', 'Our experience: oil and gas, construction and banking'],
    ['6 services', 'From recruitment to reporting'],
    ['Every month', 'An HR report for your management'],
    ['Confidential', 'Employee and company matters handled with discretion'],
    ['Dar es Salaam', 'Where we are based'],
  ] as [$big, $small]): ?><li><strong><?= $big ?></strong><?= $small ?></li><?php endforeach ?></ul>
</div></section>
<?php require 'includes/jobseekers.php'; require 'includes/employers.php' ?>
<section class="pad sand"><div class="wrap"><h2 class="mid">HR support from hiring to reporting</h2><?php require 'includes/service-cards.php' ?></div></section>
<?php require 'includes/principles.php' ?>
<section class="pad"><div class="wrap"><h2 class="mid">Industries we support</h2><p class="lead mid">From mining and agriculture to tourism and banking, every industry manages people differently. We shape our HR support around how yours works.</p><?php require 'includes/sector-cards.php' ?></div></section>
<?php require 'includes/feedback.php' ?>
<section class="pad"><div class="wrap"><h2 class="mid">HR research and insights</h2><p class="lead mid">Trusted workplace research, summarised for employers in Tanzania.</p><?php require 'includes/insight-cards.php' ?></div></section>
<?php require 'includes/ready.php'; require 'includes/footer.php';
