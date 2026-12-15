</main>
<?php
$columns = [
  'Services' => ['services.php' => 'All services'] + array_combine(array_map(fn($s) => "$s[0].php", $services), array_column($services, 1)),
  'For employers' => ($cfg['portal_url'] ? ["$cfg[portal_url]/employers" => 'Post a job'] : []) + ['contact.php' => 'Request a quote', 'industries.php' => 'Industries', 'insights.php' => 'Research and insights'],
  'For job seekers' => [$openings => 'Find a job'] + ($cfg['portal_url'] ? ["$cfg[portal_url]/register" => 'Create an account'] : []) + [ 'careers.php#prepare' => 'Prepare your application', $cfg['portal_url'] ?: 'careers.php#portal' => 'Careers portal'],
  'Time ST Advisory' => ['about.php' => 'About us', 'contact.php' => 'Contact us'],
];
// Social icons appear once their address is added in config.php
$social = [
  'linkedin' => ['LinkedIn', '<path d="M5 9h3v10H5zM6.5 4.8a1.7 1.7 0 1 1 0 3.4 1.7 1.7 0 0 1 0-3.4zM10 9h2.9v1.4c.5-.9 1.6-1.7 3.1-1.7 3 0 3.5 1.9 3.5 4.5V19h-3v-5.2c0-1.3 0-2.6-1.6-2.6S13 12.5 13 13.8V19h-3z"/>'],
  'instagram' => ['Instagram', '<path fill-rule="evenodd" d="M8 4h8a4 4 0 0 1 4 4v8a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4V8a4 4 0 0 1 4-4zm0 1.7A2.3 2.3 0 0 0 5.7 8v8A2.3 2.3 0 0 0 8 18.3h8a2.3 2.3 0 0 0 2.3-2.3V8A2.3 2.3 0 0 0 16 5.7zM12 8a4 4 0 1 1 0 8 4 4 0 0 1 0-8zm0 1.7a2.3 2.3 0 1 0 0 4.6 2.3 2.3 0 0 0 0-4.6zM16.3 6.7a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>'],
  'facebook' => ['Facebook', '<path d="M13.5 20v-7h2.4l.4-2.8h-2.8V8.5c0-.8.2-1.4 1.4-1.4h1.5V4.6c-.3 0-1.2-.1-2.2-.1-2.2 0-3.6 1.3-3.6 3.7v2H8.2V13h2.4v7z"/>'],
];
?>
<footer class="site-foot"><div class="wrap">
  <div class="foot-top"><?php foreach ([
    ['Our services', 'See how we can help you hire, pay and support your people.', 'services.php', 'Our HR services'],
    ['For employers', 'Tell us what you need and we will reply with a quote.', 'contact.php', 'Request a quote'],
    ['Our industries', 'HR support shaped around how your industry works.', 'industries.php', 'Our industries'],
    ['Job seekers', 'Search our vacancies and get ready to apply.', $openings, 'Find a job'],
  ] as [$head, $text, $link, $label]): ?><div><h2><?= $head ?></h2><p><?= $text ?></p><a class="pill" href="<?= e($link) ?>"><?= $label ?></a><?php if ($link === 'contact.php' && $cfg['email']): ?><a class="pill" href="mailto:<?= e($cfg['email']) ?>"><?= e($cfg['email']) ?></a><?php endif ?></div><?php endforeach ?></div>
  <div class="foot-links"><img src="assets/img/logo-on-dark.svg" alt="Time ST Advisory. People. Performance. Progress" width="300" height="41" loading="lazy">
    <?php foreach ($columns as $head => $links): ?><div><h3><?= $head ?></h3><ul><?php foreach ($links as $link => $label): ?><li><a href="<?= e($link) ?>"><?= $label ?></a></li><?php endforeach ?></ul><?php if ($head === 'Time ST Advisory'): ?><address><?= e($cfg['office']) ?><?php if ($cfg['phone']): ?><br><a href="tel:<?= e(preg_replace('/[^+\d]/', '', $cfg['phone'])) ?>"><?= e($cfg['phone']) ?></a><?php endif ?></address><?php endif ?></div><?php endforeach ?></div>
  <div class="foot-end"><p>© <?= date('Y') ?> Time ST Advisory</p><a href="privacy.php">Privacy</a><button class="cookie-settings" type="button" hidden>Cookie settings</button>
    <?php if (array_filter(array_intersect_key($cfg, $social))): ?><ul class="social"><?php foreach ($social as $k => [$name, $icon]): if ($cfg[$k]): ?><li><a href="<?= e($cfg[$k]) ?>" aria-label="Time ST Advisory on <?= $name ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $icon ?></svg></a></li><?php endif; endforeach ?></ul><?php endif ?></div>
</div></footer>
<?php require __DIR__ . '/chat.php' ?>
<script>
const b=document.querySelector('.menu'),n=document.getElementById('nav');
b.addEventListener('click',()=>{const o=n.classList.toggle('open');b.setAttribute('aria-expanded',o);b.textContent=o?'Close':'Menu'});
n.addEventListener('click',k=>{if(k.target.closest('a')&&n.classList.contains('open'))b.click()});
document.addEventListener('keydown',k=>{if(k.key==='Escape'&&n.classList.contains('open')){b.click();b.focus()}});
</script>
<script src="assets/consent.js"></script>
</body>
</html>
