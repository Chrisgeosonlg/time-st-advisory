<?php $title = 'Careers | Time ST Advisory'; $description = 'Search current vacancies from Time ST Advisory and prepare your application.';
require 'includes/header.php';
$text = fn($k) => is_string($_GET[$k] ?? null) ? mb_substr(trim($_GET[$k]), 0, 80) : '';
$q = $text('q'); $where = $text('where');
$all = array_filter(require 'includes/jobs.php', fn($j) => empty($j['closes']) || $j['closes'] >= date('Y-m-d'));
$jobs = array_filter($all, fn($j) => ($q === '' || mb_stripos($j['title'] . ' ' . ($j['summary'] ?? ''), $q) !== false) && ($where === '' || mb_stripos($j['location'], $where) !== false));
?>
<section class="head careers"><div class="wrap"><h1>Find your next role</h1><p>Search the vacancies we are recruiting for.</p><?php require 'includes/search.php' ?>
<?php if ($cfg['portal_url']): ?><a class="link" href="<?= e($cfg['portal_url']) ?>/login">Sign in to follow your applications</a><?php endif ?></div></section>
<section class="pad" id="vacancies"><div class="wrap split"><h2>Vacancies</h2><div>
<?php if ($cfg['portal_url']): ?><p class="lead">See every open role on our careers portal.</p><p>Create a free account, upload your CV and certificates once, then apply and follow each application.</p><div class="actions"><a class="btn" href="<?= e($cfg['portal_url']) ?>/jobs">See open roles</a><a class="link" href="<?= e($cfg['portal_url']) ?>/register">Create an account</a></div>
<?php elseif ($jobs): ?><ul class="jobs"><?php foreach ($jobs as $j): ?><li><h3><?= e($j['title']) ?></h3><p><?= e($j['location']) ?><?= empty($j['type']) ? '' : ', ' . e($j['type']) ?><?= empty($j['closes']) ? '' : '. Closes ' . e(date('j F Y', strtotime($j['closes']))) ?></p><?php if (!empty($j['summary'])): ?><p><?= e($j['summary']) ?></p><?php endif ?><?php if (!empty($j['url'])): ?><a class="link" href="<?= e($j['url']) ?>">View and apply</a><?php endif ?></li><?php endforeach ?></ul>
<?php elseif ($all): ?><p class="lead">No vacancies match your search.</p><p>Try a shorter keyword or clear the location.</p><a class="link" href="careers.php#vacancies">Show all vacancies</a>
<?php else: ?><p class="lead">There are no open vacancies right now.</p><p>New roles will be listed here. You can prepare your documents now, so you are ready to apply.</p><?php endif ?>
</div></div></section>
<section class="pad sand" id="prepare"><div class="wrap split"><h2>Get ready to apply</h2><ul class="ticks"><li><h3>Update your CV</h3><p>Put your most recent work first, with dates and your main responsibilities.</p></li><li><h3>Gather your certificates</h3><p>Keep clear copies of your academic and professional certificates together.</p></li><li><h3>Speak to your referees</h3><p>Ask their permission and check that their phone numbers and emails are current.</p></li></ul></div></section>
<?php $plain = true; require 'includes/jobseekers.php' ?>
<?php if (!$cfg['portal_url']): ?><section class="pad" id="portal"><div class="wrap split"><h2>Careers portal</h2><div><p class="lead">Opening soon.</p><p>You will be able to:</p><ul class="points"><li>Create a free account and build your profile</li><li>Keep your CV and certificates in one place</li><li>Apply online and follow each application</li></ul></div></div></section>
<?php endif ?>
<section class="cta"><div class="wrap"><h2>Hiring for your organisation?</h2><div class="actions"><?php if ($cfg['portal_url']): ?><a class="btn" href="<?= e($cfg['portal_url']) ?>/employers">Post a job</a><a class="link" href="contact.php?service=recruitment-support">Ask us to recruit for you</a><?php else: ?><a class="btn" href="contact.php?service=recruitment-support">Request a quote</a><?php endif ?></div></div></section>
<?php require 'includes/footer.php';
