<?php $title = 'Privacy | Time ST Advisory'; $description = 'How the Time ST Advisory website handles your personal details.';
require 'includes/header.php'; ?>
<section class="head"><div class="wrap"><h1>Your privacy</h1><p>What this website does with the details you give us.</p></div></section>
<section class="pad"><div class="wrap split"><h2>When you contact us</h2><div><ul class="points">
<li>The contact form asks for your name, email address and message. Your organisation, phone number and chosen service are optional.</li>
<li>Your message is sent to us by email. The website itself does not keep a copy.</li>
<li>We use your details to answer your request.</li>
<li>The career assistant works inside your browser. It reads the list of open jobs from our careers portal and compares it with your answers there. Your answers are not sent to us, and your browser forgets them when you close the tab.</li></ul></div></div></section>
<?php if ($cfg['portal_url']): ?><section class="pad"><div class="wrap split"><h2>When you apply for a job</h2><div><p class="lead">Applications go through our careers portal, which keeps your profile, CV and certificates.</p><a class="link" href="<?= e($cfg['portal_url']) ?>/privacy">How the portal uses your details</a></div></div></section>
<?php endif ?>
<section class="pad sand"><div class="wrap split"><h2>When you browse</h2><div><ul class="points">
<li>The company that hosts the website may keep basic technical records, such as IP addresses, to run it safely.</li>
<li>Links to other websites, such as research sources, follow those websites’ own privacy rules.</li></ul></div></div></section>
<section class="pad" id="cookies"><div class="wrap split"><h2>Cookies</h2><div><ul class="points">
<li>When you accept or decline, we save one cookie called cookie_choice. It remembers your answer for 180 days.</li>
<li><?= $cfg['analytics_id'] ? 'If you accept, Google Analytics sets cookies that help us count visits and see which pages are useful.' : 'Optional cookies would help us count visits. We do not use any at the moment.' ?></li>
<li>If you decline, the website works in the same way.</li>
<li>You can change your answer at any time with “Cookie settings” at the bottom of every page.</li></ul></div></div></section>
<section class="pad sand"><div class="wrap split"><h2>Your details, your choice</h2><div><p class="lead">You can ask us what details we hold about you, or ask us to correct or delete them.</p><a class="link" href="contact.php">Contact us</a></div></div></section>
<?php require 'includes/footer.php';
