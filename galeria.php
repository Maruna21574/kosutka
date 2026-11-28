<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/sections.php';

$page = 'galeria';
$title = 'Galéria – naša práca';
$desc = 'Ukážky našej práce: dámske spoločenské účesy, kučery, pánske strihy, fade a detské strihy z Kaderníctva Košútka v Martine.';
$items = gallery_items();
$nW = count(array_filter($items, fn($i) => $i['cat'] === 'damske'));
$nM = count($items) - $nW;
include __DIR__ . '/includes/header.php';
page_hero('Galéria', 'Naša práca <mark>v obrazoch</mark>', 'Skutočné strihy a účesy z nášho salónu bez filtrov.');
?>
<section class="section">
  <div class="container">
    <div class="gal-bar" data-aos="fade-up">
      <div class="chips" role="tablist" aria-label="Kategória">
        <button type="button" class="chip is-active" data-gf="all">Všetko <i><?= count($items) ?></i></button>
        <button type="button" class="chip" data-gf="damske">Dámske <i><?= $nW ?></i></button>
        <button type="button" class="chip" data-gf="panske">Pánske <i><?= $nM ?></i></button>
      </div>
      <a href="<?= url('rezervacia') ?>" class="link-arrow">Chcem takýto účes <span aria-hidden="true">→</span></a>
    </div>
    <div class="lookbook gallery-look" id="galleryGrid">
      <?php foreach ($items as $i => $it):
          $cap = trim(str_replace(' – Kaderníctvo Košútka', '', $it['alt'])); ?>
        <a class="look glightbox" href="<?= asset('assets/img/gallery/' . $it['file'] . '.jpg') ?>" data-gallery="all" data-cat="<?= $it['cat'] ?>" data-aos="fade-up" data-aos-delay="<?= ($i % 4) * 60 ?>">
          <img src="<?= asset('assets/img/gallery/' . $it['file'] . '-s.jpg') ?>" alt="<?= e($it['alt']) ?>" loading="lazy" width="520" height="693">
          <span class="look-cap"><small><?= $it['cat'] === 'damske' ? 'Dámske' : 'Pánske' ?></small><?= e($cap) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php cta_band('Páči sa vám <mark>čo vidíte</mark>?'); include __DIR__ . '/includes/footer.php'; ?>
