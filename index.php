<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/sections.php';

$page = 'home';
$title = 'Kaderníctvo Košútka Martin – strihy, farbenie, účesy';
$groups = services_grouped();
$g = fn($f) => asset('assets/img/gallery/' . $f . '.jpg');
$gs = fn($f) => asset('assets/img/gallery/' . $f . '-s.jpg');
$heroW = 'w6'; // pevná fotka v hero (dámske)
$heroM = 'm4'; // pevná fotka v hero (pánske)
$todayH = null;
foreach (opening_hours() as $h) if ((int)$h['weekday'] === (int)date('N')) $todayH = $h;
include __DIR__ . '/includes/header.php';
?>

<!-- HERO: fotka rozstrihnutá na dve strany -->
<section class="hero">
  <div class="container hero-top">
    <h1 data-aos="fade-up">Strih, ktorý<br><mark>sedí</mark>.</h1>
    <div class="hero-side" data-aos="fade-up" data-aos-delay="150">
      <p class="lead">Dámske, pánske aj detské strihy, farbenie a spoločenské účesy v Martine na Košútoch. Termín si rezervujete online za minútu.</p>
      <div class="hero-actions">
        <a href="<?= url('rezervacia') ?>" class="btn btn-lg">Rezervovať termín</a>
        <a href="<?= url('cennik') ?>" class="btn btn-ghost-dark btn-lg">Cenník</a>
      </div>
    </div>
  </div>

  <div class="container hero-stage"><div class="split-hero">
    <a class="half half-w" href="<?= url('sluzby#damske') ?>" aria-label="Dámske služby">
      <img src="<?= $g($heroW) ?>" alt="Dámske účesy" width="1000" height="1333" fetchpriority="high">
      <span class="half-label"><small>Pre ňu</small><h2>Dámske</h2><span class="half-btn">Zobraziť služby <b>→</b></span></span>
    </a>
    <a class="half half-m" href="<?= url('sluzby#panske') ?>" aria-label="Pánske služby">
      <img src="<?= $g($heroM) ?>" alt="Pánske strihy" width="1000" height="1333" fetchpriority="high">
      <span class="half-label"><small>Pre neho</small><h2>Pánske</h2><span class="half-btn">Zobraziť služby <b>→</b></span></span>
    </a>
    <div class="cut-line" aria-hidden="true"></div>
    <div class="cut-sc" aria-hidden="true"><?= scissors_svg(30) ?></div>
  </div>
  </div>

  <div class="hero-bar">
    <div class="container hero-bar-grid">
      <div class="item"><small>Adresa</small><b><?= e(setting('address')) ?>, <?= e(setting('city')) ?></b></div>
      <div class="item"><small>Telefón</small><b><a href="<?= e(tel_href()) ?>"><?= e(setting('phone')) ?></a></b></div>
      <div class="item"><small>Dnes</small><b><?= $todayH && !$todayH['closed'] ? e($todayH['open'] . ' – ' . $todayH['close']) : 'Zatvorené' ?></b></div>
    </div>
  </div>
</section>

<!-- VETA -->
<section class="statement-sec">
  <div class="container">
    <p class="statement" data-aos="fade-up">Strihame dámy, pánov a deti. Každého tak, aby sa v tom cítil <em>sám sebou</em>.</p>
    <div class="statement-meta" data-aos="fade-up">
      <p>V útulnom salóne na Košútoch si najprv povieme, čo si predstavujete, a spolu nájdeme riešenie, ktoré vám sedí a dá sa pohodlne udržiavať.</p>
      <a href="<?= url('o-nas') ?>" class="link-arrow">Viac o nás <span aria-hidden="true">→</span></a>
    </div>
  </div>
</section>

<!-- VÝBER SLUŽIEB -->
<?php $pickImg = ['damske' => 'w8', 'panske' => 'm5', 'detske' => 'm2']; ?>
<section class="section section-dark svc-pick">
  <div class="container">
    <?php section_head('Služby a ceny', 'Čo chcete <mark>vyskúšať</mark>?', 'Vyberte si kategóriu a kliknite na službu, rovno si rezervujete termín.'); ?>

    <div class="pick-tabs" role="tablist" data-aos="fade-up">
      <?php $first = true; foreach (CATEGORIES as $k => $label): if (empty($groups[$k])) continue; ?>
        <button type="button" class="pick-tab <?= $first ? 'is-active' : '' ?>" role="tab" data-pick="<?= $k ?>" aria-selected="<?= $first ? 'true' : 'false' ?>"><?= e($label) ?><sup><?= count($groups[$k]) ?></sup></button>
      <?php $first = false; endforeach; ?>
    </div>

    <div class="pick-grid">
      <div class="pick-photo" data-aos="fade-right" aria-hidden="true">
        <?php $first = true; foreach (CATEGORIES as $k => $label): if (empty($groups[$k])) continue; ?>
          <img class="<?= $first ? 'is-active' : '' ?>" data-photo="<?= $k ?>" src="<?= $g($pickImg[$k]) ?>" alt="" loading="lazy" width="1000" height="1333">
        <?php $first = false; endforeach; ?>
      </div>

      <div class="pick-lists" data-aos="fade-left">
        <?php $first = true; foreach (CATEGORIES as $k => $label): if (empty($groups[$k])) continue; ?>
          <div class="pick-list <?= $first ? 'is-active' : '' ?>" data-list="<?= $k ?>">
            <?php foreach ($groups[$k] as $s):
                $tag = $s['bookable'] ? 'a' : 'div';
                $href = $s['bookable'] ? ' href="' . e(url('rezervacia?sluzba=' . $s['id'])) . '"' : ''; ?>
              <<?= $tag ?> class="p-row"<?= $href ?>>
                <span class="p-name"><?= e($s['name']) ?><small><?= e(duration_label((int)$s['duration'])) ?></small></span>
                <b class="p-price"><?= e(price_label($s)) ?></b>
                <span class="p-go" aria-hidden="true">→</span>
              </<?= $tag ?>>
            <?php endforeach; ?>
          </div>
        <?php $first = false; endforeach; ?>
        <div class="pick-foot"><a href="<?= url('cennik') ?>" class="link-arrow">Celý cenník <span aria-hidden="true">→</span></a></div>
      </div>
    </div>
  </div>
</section>

<!-- LOOKBOOK (galéria) -->
<?php
$byFile = [];
foreach (gallery_items() as $it) $byFile[$it['file']] = $it;
?>
<section class="section look-sec">
  <div class="container">
    <div class="look-head" data-aos="fade-up">
      <div><span class="kicker">Naša práca</span><h2>Výsledky, nie <mark>sľuby</mark>.</h2></div>
      <a href="<?= url('galeria') ?>" class="link-arrow">Celá galéria <span aria-hidden="true">→</span></a>
    </div>
    <div class="lookbook">
      <?php foreach (['w1','m1','w3','m5','w7','m3','w6','m6'] as $i => $f): $it = $byFile[$f];
          $cap = trim(str_replace(' – Kaderníctvo Košútka', '', $it['alt'])); ?>
        <a class="look glightbox" href="<?= $g($f) ?>" data-gallery="home" data-aos="fade-up" data-aos-delay="<?= ($i % 4) * 80 ?>">
          <img src="<?= $gs($f) ?>" alt="<?= e($it['alt']) ?>" loading="lazy" width="520" height="693">
          <span class="look-cap"><small><?= $it['cat'] === 'damske' ? 'Dámske' : 'Pánske' ?></small><?= e($cap) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php reviews_slider(); ?>

<?php cta_band(); ?>

<!-- KONTAKT -->
<section class="section contact-teaser">
  <div class="container contact-grid">
    <div data-aos="fade-right">
      <span class="kicker">Nájdete nás</span>
      <h2>Príďte <mark>k nám</mark>.</h2>
      <address><b><?= e(setting('address')) ?></b><br><?= e(setting('zip') . ' ' . setting('city')) ?>, Slovensko</address>
      <p class="contact-lines">
        <a href="<?= e(tel_href()) ?>"><?= e(setting('phone')) ?></a><br>
        <a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a>
      </p>
      <?php hours_card(); ?>
    </div>
    <div data-aos="fade-left"><?php map_embed(); ?></div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
