<?php
$cfg = require __DIR__ . '/config.php';
// config.local.php holds settings for one computer only and is never published
if (is_file(__DIR__ . '/config.local.php')) $cfg = array_merge($cfg, require __DIR__ . '/config.local.php');
require_once __DIR__ . '/data.php';
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
// The Keystone arch, inline so its stones can be styled and animated
function arch($class = '') {
  $svg = file_get_contents(__DIR__ . '/../assets/img/arch.svg');
  return str_replace('<svg ', '<svg class="arch ' . e($class) . '" aria-hidden="true" ', $svg);
}
$here = basename($_SERVER['SCRIPT_NAME']);
$nav = ['about.php' => 'About us', 'services.php' => 'Services', 'industries.php' => 'Industries', 'careers.php' => 'Careers', 'contact.php' => 'Contact'];
// Every "see the jobs" link: the portal's live list once portal_url is set
$openings = $cfg['portal_url'] ? "$cfg[portal_url]/jobs" : 'careers.php#vacancies';
$menus = [
  'services.php' => array_combine(array_map(fn($s) => "$s[0].php", $services), array_column($services, 1)),
  'careers.php' => $cfg['portal_url']
    ? [$openings => 'Open roles', "$cfg[portal_url]/employers" => 'Post a job', "$cfg[portal_url]/register" => 'Create an account', 'careers.php#prepare' => 'Prepare your application', $cfg['portal_url'] => 'Careers portal', "$cfg[portal_url]/login" => 'Sign in']
    : ['careers.php#vacancies' => 'Vacancies', 'careers.php#prepare' => 'Prepare your application', 'careers.php#portal' => 'Careers portal'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<?php if (!$cfg['live']): ?><meta name="robots" content="noindex"><?php endif ?>
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<meta name="theme-color" content="#4A2B20">
<link rel="icon" href="assets/img/app-icon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="assets/img/app-icon.png">
<link rel="stylesheet" href="assets/style.css?v=<?= filemtime(__DIR__ . '/../assets/style.css') ?>">
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<?php require __DIR__ . '/consent.php' ?>
<div class="util"><div class="wrap">
  <a href="careers.php">For job seekers</a><a href="services.php">For employers</a><span><?= e($cfg['office']) ?></span>
</div></div>
<header class="site"><div class="wrap">
  <a class="logo" href="./"><img src="assets/img/logo-no-tagline-on-dark.svg" alt="Time ST Advisory, home" width="230" height="27"></a>
  <button class="menu" aria-expanded="false" aria-controls="nav">Menu</button>
  <nav id="nav" aria-label="Main">
    <ul>
    <?php foreach ($nav as $file => $label): ?>
      <li><a href="<?= $file ?>"<?= $here === $file || ($file === 'services.php' && isset($slug)) || ($file === 'industries.php' && isset($industry)) ? ' aria-current="page"' : '' ?>><?= $label ?><?php if (isset($menus[$file])): ?><svg class="chev" viewBox="0 0 12 8" aria-hidden="true"><path d="M1 1.5l5 5 5-5" fill="none" stroke="currentColor" stroke-width="2"/></svg><?php endif ?></a>
      <?php if (isset($menus[$file])): ?><ul class="drop <?= $file === 'careers.php' ? 'keep' : '' ?>"><?php foreach ($menus[$file] as $link => $name): ?><li><a href="<?= e($link) ?>"><?= $name ?></a></li><?php endforeach ?></ul><?php endif ?></li>
    <?php endforeach ?>
    </ul>
    <a class="btn" href="contact.php">Request a quote</a>
  </nav>
</div></header>
<main id="main">
