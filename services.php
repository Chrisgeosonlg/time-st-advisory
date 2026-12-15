<?php $title = 'HR services | Time ST Advisory'; $description = 'Recruitment support, payroll administration, employee onboarding, leave management, performance management and monthly HR reports.';
require 'includes/header.php'; ?>
<section class="head"><div class="wrap"><h1>HR services for your whole team</h1><p>Choose one service or combine several. We shape the support around your objectives.</p></div></section>
<section class="pad"><div class="wrap details"><?php foreach ($services as $s): ?><article id="<?= $s[0] ?>"><h2><?= $s[1] ?></h2><div><p class="lead"><?= $s[2] ?></p><p><?= $s[3] ?></p><a class="link" href="contact.php?service=<?= $s[0] ?>">Ask about this service</a></div></article><?php endforeach ?></div></section>
<?php require 'includes/cta.php'; require 'includes/footer.php';
