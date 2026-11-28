<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/sections.php';

$page = 'sluzby';
$title = 'Služby – dámske, pánske a detské kaderníctvo v Martine';
$desc = 'Dámsky, pánsky a detský strih, farbenie, melír, balayage, spoločenské a svadobné účesy v Martine. Vyberte si službu a objednajte sa online.';
$pageJs = 'assets/js/services.js';
$groups = services_grouped();
$g = fn($f) => asset('assets/img/gallery/' . $f . '.jpg');
$sections = [
    'damske' => ['theme' => '',        'rev' => false, 'photos' => ['w3', 'w7'], 'lead' => 'Od praktického strihu až po spoločenský účes na výnimočnú udalosť.'],
    'panske' => ['theme' => 'is-dark', 'rev' => true,  'photos' => ['m5', 'm6'], 'lead' => 'Precízne strihy, fade a úprava brady. Čisto a moderne.'],
    'detske' => ['theme' => 'is-soft', 'rev' => false, 'photos' => ['m2', 'm1'], 'lead' => 'Trpezlivo, v pokoji a so zmyslom pre detail. Aby sa malí aj veľkí cítili dobre.'],
];
$total = 0; foreach ($groups as $l) $total += count($l);


include __DIR__ . '/includes/header.php';
page_hero('Služby', 'Čo pre vás <mark>urobíme</mark>', 'Pri každej službe vám poradíme s tvarom, farbou aj starostlivosťou doma.');
?>

<!-- FILTER -->
<div class="svc-filter" id="svcFilter">
  <div class="container svc-filter-in">
    <div class="chips" role="tablist" aria-label="Kategória">
      <button type="button" class="chip is-active" data-f="all">Všetko <i><?= $total ?></i></button>
      <?php foreach (CATEGORIES as $k => $label): if (empty($groups[$k])) continue; ?>
        <button type="button" class="chip" data-f="<?= $k ?>"><?= e($label) ?> <i><?= count($groups[$k]) ?></i></button>
      <?php endforeach; ?>
    </div>
    <label class="svc-search">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
      <input type="search" id="svcSearch" placeholder="Hľadať službu (napr. fade, farbenie)" autocomplete="off" aria-label="Hľadať službu">
    </label>
  </div>
</div>

<?php
$n = 0;
foreach ($sections as $k => $cfg): if (empty($groups[$k])) continue; $n++; ?>
<section class="svc-sec <?= $cfg['theme'] ?> <?= $cfg['rev'] ? 'is-rev' : '' ?>" id="<?= $k ?>" data-cat="<?= $k ?>">
  <div class="container svc-sec-grid">
    <div class="svc-photos" data-aos="fade-up" aria-hidden="true">
      <span class="num"><?= sprintf('%02d', $n) ?></span>
      <figure class="ph1"><img src="<?= $g($cfg['photos'][0]) ?>" alt="" loading="lazy" width="1000" height="1333"></figure>
      <figure class="ph2"><img src="<?= $g($cfg['photos'][1]) ?>" alt="" loading="lazy" width="1000" height="1333"></figure>
    </div>
    <div class="svc-body">
      <h2 data-aos="fade-up"><?= e(CATEGORIES[$k]) ?></h2>
      <p class="lead" data-aos="fade-up"><?= e($cfg['lead']) ?></p>
      <?php service_rows($groups[$k]); ?>
    </div>
  </div>
</section>
<?php endforeach; ?>

<div class="svc-empty" id="svcEmpty" hidden>
  <div class="container narrow center">
    <h2>Nič sme nenašli</h2>
    <p class="lead" style="margin-inline:auto">Skúste iné slovo alebo zrušte filter. Radi vám poradíme aj telefonicky.</p>
    <button type="button" class="btn" id="svcReset">Zrušiť filter</button>
  </div>
</div>
<?php cta_band(); include __DIR__ . '/includes/footer.php'; ?>
