<?php
/** @var string $title @var string $desc @var string $page */
$title ??= 'Kaderníctvo Košútka Martin';
$desc ??= 'Moderné kaderníctvo v Martine. Dámske, pánske aj detské strihy, farbenie, spoločenské účesy. Objednajte sa online.';
$page ??= '';
$extraCss ??= [];
$fullTitle = $page === 'home' ? $title : $title . ' | Kaderníctvo Košútka';
$noindex ??= false;
$ogImage = abs_url('assets/img/og.jpg');
$canon = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'kosutka.sk') . strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
$nav = ['home' => ['', 'Domov'], 'sluzby' => ['sluzby', 'Služby'], 'cennik' => ['cennik', 'Cenník'], 'galeria' => ['galeria', 'Galéria'], 'o-nas' => ['o-nas', 'O nás'], 'kontakt' => ['kontakt', 'Kontakt']];
?><!doctype html>
<html lang="sk">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($fullTitle) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta name="theme-color" content="#0b0b0b">
<link rel="icon" type="image/png" href="<?= asset('assets/img/favicon.png') ?>">
<?php if ($noindex): ?><meta name="robots" content="noindex, nofollow">
<?php else: ?><link rel="canonical" href="<?= e($canon) ?>">
<?php endif; ?>
<meta property="og:type" content="website">
<meta property="og:site_name" content="Kaderníctvo Košútka">
<meta property="og:title" content="<?= e($fullTitle) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($canon) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Kaderníctvo Košútka Martin – strih, ktorý sedí">
<meta property="og:locale" content="sk_SK">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($fullTitle) ?>">
<meta name="twitter:description" content="<?= e($desc) ?>">
<meta name="twitter:image" content="<?= e($ogImage) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/css/glightbox.min.css">
<?php foreach ($extraCss as $c): ?><link rel="stylesheet" href="<?= e($c) ?>">
<?php endforeach; ?>
<link rel="stylesheet" href="<?= asset('assets/css/main.css') ?>">
</head>
<body class="page-<?= e($page) ?>">
<a class="skip" href="#main">Preskočiť na obsah</a>

<header class="site-header" id="header">
  <div class="container header-in">
    <a class="brand" href="<?= url() ?>" aria-label="Kaderníctvo Košútka – domov">
      <img src="<?= asset('assets/img/logo.png') ?>" width="56" height="56" alt="" class="brand-logo">
      <span class="brand-text"><b>Kaderníctvo</b><i>Košútka</i></span>
    </a>
    <nav class="nav" id="nav" aria-label="Hlavná navigácia">
      <?php foreach ($nav as $k => [$href, $label]): ?>
        <a href="<?= url($href) ?>" class="<?= $page === $k ? 'is-active' : '' ?>"><?= e($label) ?></a>
      <?php endforeach; ?>
      <a href="<?= url('rezervacia') ?>" class="btn btn-primary nav-cta">Rezervovať termín</a>
    </nav>
    <button class="burger" id="burger" aria-label="Otvoriť menu" aria-expanded="false" aria-controls="mmenu"><span></span><span></span><span></span></button>
  </div>
</header>

<?php
  $mmHours = null;
  foreach (opening_hours() as $mh) if ((int)$mh['weekday'] === (int)date('N')) $mmHours = $mh;
?>
<!-- MOBILNÉ MENU (celoobrazovkový panel) -->
<div class="mmenu" id="mmenu" aria-hidden="true">
  <div class="mm-top">
    <a class="brand" href="<?= url() ?>" aria-label="Kaderníctvo Košútka – domov">
      <img src="<?= asset('assets/img/logo.png') ?>" width="46" height="46" alt="" class="brand-logo">
      <span class="brand-text"><b>Kaderníctvo</b><i>Košútka</i></span>
    </a>
    <button type="button" class="mm-close" id="mmClose" aria-label="Zavrieť menu"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M5 5l14 14M19 5L5 19"/></svg></button>
  </div>
  <nav class="mm-links" aria-label="Mobilná navigácia">
    <?php $n = 0; foreach ($nav as $k => [$href, $label]): $n++; ?>
      <a href="<?= url($href) ?>" class="<?= $page === $k ? 'is-active' : '' ?>" style="--i:<?= $n ?>"><span><?= sprintf('%02d', $n) ?></span><?= e($label) ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="mm-foot" style="--i:7">
    <a href="<?= url('rezervacia') ?>" class="btn btn-yellow btn-lg">Rezervovať termín</a>
    <div class="mm-info">
      <a href="<?= e(tel_href()) ?>"><small>Telefón</small><?= e(setting('phone')) ?></a>
      <a href="mailto:<?= e(setting('email')) ?>"><small>E-mail</small><?= e(setting('email')) ?></a>
      <div><small>Dnes</small><?= $mmHours && !$mmHours['closed'] ? e($mmHours['open'] . ' – ' . $mmHours['close']) : 'Zatvorené' ?></div>
      <div><small>Adresa</small><?= e(setting('address')) ?>, <?= e(setting('city')) ?></div>
    </div>
    <div class="mm-social">
      <?php if (setting('instagram')): ?><a href="<?= e(setting('instagram')) ?>" target="_blank" rel="noopener" aria-label="Instagram"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a><?php endif; ?>
      <?php if (setting('facebook')): ?><a href="<?= e(setting('facebook')) ?>" target="_blank" rel="noopener" aria-label="Facebook"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M14 8V6.5c0-.7.2-1 1.2-1H17V2h-2.7C11.4 2 10 3.6 10 6v2H8v3.5h2V22h4V11.5h2.7L17 8h-3z"/></svg></a><?php endif; ?>
    </div>
  </div>
</div>

<main id="main">
