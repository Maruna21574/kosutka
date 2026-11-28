<?php
function admin_head(string $title, string $active): void {
    $f = flash();
    $pending = reservations_pending_count();
    $items = [
        'dashboard' => ['dashboard.php', 'Prehľad', 'M3 12l9-9 9 9M5 10v10h14V10'],
        'kalendar' => ['kalendar.php', 'Kalendár', 'M3 4h18v18H3zM16 2v4M8 2v4M3 10h18M8 14h2M12 14h2M16 14h2M8 18h2M12 18h2'],
        'rezervacie' => ['rezervacie.php', 'Rezervácie', 'M3 4h18v18H3zM16 2v4M8 2v4M3 10h18'],
        'sluzby' => ['sluzby.php', 'Služby a ceny', 'M6 3a3 3 0 1 0 0 6 3 3 0 0 0 0-6zM6 15a3 3 0 1 0 0 6 3 3 0 0 0 0-6zM20 4 8.1 15.9M14.5 14.5 20 20'],
        'recenzie' => ['recenzie.php', 'Recenzie', 'M12 2.4l2.9 6.2 6.8.8-5 4.7 1.3 6.7L12 17.4 6 20.8l1.3-6.7-5-4.7 6.8-.8z'],
        'hodiny' => ['hodiny.php', 'Hodiny a voľno', 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM12 7v5l3 2'],
        'nastavenia' => ['nastavenia.php', 'Nastavenia', 'M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8zM19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z'],
    ]; ?>
<!doctype html>
<html lang="sk"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title><?= e($title) ?> | Administrácia Košútka</title>
<link rel="icon" type="image/png" href="<?= asset('assets/img/favicon.png') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('assets/css/admin.css') ?>">
</head><body>
<div class="shell">
  <aside class="side" id="side">
    <a class="side-brand" href="dashboard.php"><img src="<?= asset('assets/img/logo.png') ?>" width="44" height="44" alt=""><span>Košútka<small>administrácia</small></span></a>
    <nav>
      <?php foreach ($items as $k => [$href, $label, $path]): ?>
        <a href="<?= $href ?>" class="<?= $active === $k ? 'is-active' : '' ?>">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="<?= $path ?>"/></svg>
          <?= e($label) ?>
          <?php if ($k === 'rezervacie' && $pending): ?><em class="pill"><?= $pending ?></em><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </nav>
    <div class="side-foot">
      <a href="<?= url() ?>" target="_blank">↗ Zobraziť web</a>
      <a href="logout.php">Odhlásiť sa</a>
    </div>
  </aside>
  <div class="main">
    <header class="topbar">
      <button class="menu-btn" onclick="document.getElementById('side').classList.toggle('open')" aria-label="Menu">☰</button>
      <h1><?= e($title) ?></h1>
    </header>
    <div class="content">
      <?php if ($f): ?><div class="flash <?= e($f['t']) ?>"><?= e($f['m']) ?></div><?php endif; ?>
<?php }

function admin_foot(): void { ?>
    </div>
  </div>
</div>
</body></html>
<?php }

function status_badge(string $s): string {
    return '<span class="status status-' . e($s) . '">' . e(STATUSES[$s] ?? $s) . '</span>';
}
