<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/sections.php';

$page = 'cennik';
$title = 'Cenník kaderníckych služieb';
$desc = 'Prehľadný cenník Kaderníctva Košútka v Martine: dámsky, pánsky a detský strih, farbenie, účesy.';
$pageJs = 'assets/js/services.js';
$groups = services_grouped();
$total = 0; foreach ($groups as $l) $total += count($l);
$about = [
    'damske' => 'Strihy, farbenie, účesy a ošetrenie.',
    'panske' => 'Strihy, fade a úprava brady.',
    'detske' => 'Strih pre deti do 12 rokov.',
];
include __DIR__ . '/includes/header.php';
page_hero('Cenník', 'Jasné ceny, <mark>žiadne prekvapenia</mark>', 'Pri službách označených „od“ závisí konečná cena od dĺžky, hustoty a stavu vlasov. Presnú cenu poviem pri konzultácii.', 'dark');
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
      <input type="search" id="svcSearch" placeholder="Hľadať v cenníku (napr. fade, farbenie)" autocomplete="off" aria-label="Hľadať v cenníku">
    </label>
  </div>
</div>

<section class="section pb-sec">
  <div class="container">
    <?php foreach (CATEGORIES as $k => $label): if (empty($groups[$k])) continue; ?>
      <div class="pb-block" id="<?= $k ?>" data-cat="<?= $k ?>">
        <div class="pb-title" data-aos="fade-up"><h2><?= e($label) ?></h2><p><?= e($about[$k]) ?></p></div>
        <div class="pb-list" data-aos="fade-up" data-aos-delay="80">
          <?php foreach ($groups[$k] as $s):
              $tag = $s['bookable'] ? 'a' : 'div';
              $href = $s['bookable'] ? ' href="' . e(url('rezervacia?sluzba=' . $s['id'])) . '"' : ''; ?>
            <<?= $tag ?> class="pb-row"<?= $href ?> data-name="<?= e(mb_strtolower($s['name'] . ' ' . $s['description'])) ?>">
              <span class="pb-name"><?= e($s['name']) ?><small><?= e(duration_label((int)$s['duration'])) ?><?= $s['price_note'] ? ' · ' . e($s['price_note']) : '' ?></small></span>
              <i class="pb-dots" aria-hidden="true"></i>
              <b class="pb-price<?= (float)$s['price'] <= 0 ? ' is-text' : '' ?>"><?= e(price_label($s)) ?></b>
            </<?= $tag ?>>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
    <p class="pb-note">Ceny sú uvedené v eurách. Kliknutím na službu sa rovno objednáte. Zmena cien vyhradená.</p>
  </div>
</section>
<div class="svc-empty" id="svcEmpty" hidden>
  <div class="container narrow center">
    <h2>Nič sme nenašli</h2>
    <p class="lead" style="margin-inline:auto">Skúste iné slovo alebo zrušte filter. Radi vám poradíme aj telefonicky.</p>
    <button type="button" class="btn" id="svcReset">Zrušiť filter</button>
  </div>
</div>
<?php cta_band(); include __DIR__ . '/includes/footer.php'; ?>
