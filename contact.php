<?php $title = 'Contact | Time ST Advisory'; $description = 'Request a quote or ask a question about HR support in Dar es Salaam.';
require 'includes/header.php';
$in = fn($k, $max) => is_string($_POST[$k] ?? null) ? mb_substr(trim($_POST[$k]), 0, $max) : '';
$v = ['name' => $in('name', 100), 'company' => $in('company', 120), 'email' => $in('email', 150), 'phone' => $in('phone', 40), 'service' => $in('service', 60), 'message' => $in('message', 4000)];
if (!$_POST && is_string($_GET['service'] ?? null)) $v['service'] = $_GET['service'];
$names = array_column($services, 1, 0);
$err = []; $status = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if ($v['name'] === '') $err['name'] = 'Enter your name.';
  if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $err['email'] = 'Enter an email address like name@company.com.';
  if ($v['message'] === '') $err['message'] = 'Tell us what you need help with.';
  if (!$err) {
    if ($in('website', 200) !== '') $status = 'sent'; // hidden field filled in: a bot, so drop it quietly
    elseif (!$cfg['email'] || !$cfg['mail_from']) $status = 'off';
    else {
      $line = fn($s) => str_replace(["\r", "\n"], ' ', $s);
      $body = "Name: {$line($v['name'])}\nCompany: {$line($v['company'])}\nEmail: {$v['email']}\nPhone: {$line($v['phone'])}\nService: " . ($names[$v['service']] ?? 'Not chosen') . "\n\n{$v['message']}\n";
      $ok = @mail($cfg['email'], 'Website enquiry', $body, ['From' => $cfg['mail_from'], 'Reply-To' => $v['email'], 'Content-Type' => 'text/plain; charset=UTF-8']);
      $status = $ok ? 'sent' : 'failed';
    }
  }
}
$field = function ($k, $label, $type = 'text', $auto = '', $req = false) use ($v, $err) { ?>
  <label><?= $label ?><?= $req ? '' : ' <small>(optional)</small>' ?><input type="<?= $type ?>" name="<?= $k ?>" value="<?= e($v[$k]) ?>" autocomplete="<?= $auto ?>"<?= $req ? ' required' : '' ?><?= isset($err[$k]) ? ' aria-invalid="true" aria-describedby="e-' . $k . '"' : '' ?>><?php if (isset($err[$k])): ?><span class="err" id="e-<?= $k ?>"><?= $err[$k] ?></span><?php endif ?></label>
<?php }; ?>
<section class="head"><div class="wrap"><h1>Let’s talk about your people</h1><p>Request a quote or ask us a question.</p></div></section>
<section class="pad"><div class="wrap contact">
<div>
<?php if ($status === 'sent'): ?><div class="note" role="status"><h2>Your message has been sent</h2><p>Thank you. We will reply using the details you gave us.</p></div>
<?php else: ?>
<?php if ($status === 'off'): ?><p class="note" role="alert">This form is not connected yet, so your message was not sent.</p><?php elseif ($status === 'failed'): ?><p class="note" role="alert">Your message could not be sent. Please try again in a few minutes.</p><?php endif ?>
<form class="enquiry" method="post" action="contact.php">
  <?php $field('name', 'Your name', 'text', 'name', true); $field('company', 'Organisation', 'text', 'organization'); $field('email', 'Email', 'email', 'email', true); $field('phone', 'Phone', 'tel', 'tel'); ?>
  <label class="wide">Service <small>(optional)</small><select name="service"><option value="">Not sure yet</option><?php foreach ($names as $k => $n): ?><option value="<?= $k ?>"<?= $v['service'] === $k ? ' selected' : '' ?>><?= $n ?></option><?php endforeach ?></select></label>
  <label class="wide">What do you need help with?<textarea name="message" rows="6" required<?= isset($err['message']) ? ' aria-invalid="true" aria-describedby="e-message"' : '' ?>><?= e($v['message']) ?></textarea><?php if (isset($err['message'])): ?><span class="err" id="e-message"><?= $err['message'] ?></span><?php endif ?></label>
  <label class="trap" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
  <button class="btn">Send request</button>
</form><?php endif ?></div>
<dl><?php foreach (['Phone' => $cfg['phone'], 'Email' => $cfg['email'], 'Office' => $cfg['office']] as $k => $val): ?><dt><?= $k ?></dt><dd><span<?= $val ? '' : ' class="todo"' ?>><?= e($val ?: 'To be added') ?></span></dd><?php endforeach ?></dl>
</div></section>
<?php require 'includes/footer.php';
