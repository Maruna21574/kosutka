<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/sections.php';

$page = 'o-nas';
$title = 'O nás';
$desc = 'Kaderníctvo Košútka v Martine: útulný salón, individuálny prístup a precízna práca. Spoznajte nás a naše priestory.';
include __DIR__ . '/includes/header.php';
page_hero('O nás', 'Salón, v ktorom sa <mark>cítite dobre</mark>', 'Kaderníctvo Košútka nájdete v Martine na Košútoch. Moderné, čisté a príjemné prostredie.');
?>
<section class="section">
  <div class="container about-split">
    <div class="cut-photo" data-aos="fade-right">
      <img src="<?= asset('assets/img/priestory.jpg') ?>" alt="Priestory Kaderníctva Košútka" width="1600" height="900">
      <span class="tag">Martin · Košúty</span>
    </div>
    <div data-aos="fade-left">
      <span class="kicker">Náš prístup</span>
      <h2>Najprv <mark>počúvame</mark>, potom striháme.</h2>
      <p>Každý z nás má iné vlasy, iný štýl a iný denný režim. Preto začíname rozhovorom, čo chcete dosiahnuť, ako sa o vlasy staráte a koľko času im chcete denne venovať.</p>
      <p>Výsledkom nie je strih „z katalógu“, ale účes, ktorý vám sedí a v ktorom sa cítite sami sebou. Pracujeme pre dámy, pánov aj deti, od bežného strihu po spoločenské a svadobné účesy.</p>
      <a href="<?= url('rezervacia') ?>" class="btn">Rezervovať termín</a>
    </div>
  </div>
</section>

<section class="section section-dark">
  <div class="container">
    <?php section_head('Na čom si zakladáme', 'Štyri <mark>pravidlá</mark>'); ?>
    <div class="principles">
      <div class="principle" data-aos="fade-up"><h3>Precíznosť</h3><p>Čisté línie, presné kontúry a detaily, ktoré vidno.</p></div>
      <div class="principle" data-aos="fade-up" data-aos-delay="80"><h3>Na mieru</h3><p>Strih podľa tvaru tváre, typu vlasov aj vášho štýlu.</p></div>
      <div class="principle" data-aos="fade-up" data-aos-delay="160"><h3>Váš čas</h3><p>Objednávame na konkrétny čas, bez zbytočného čakania.</p></div>
      <div class="principle" data-aos="fade-up" data-aos-delay="240"><h3>Pohoda</h3><p>Čisto, útulne a s časom na pokojný rozhovor.</p></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php section_head('Pozrite si', 'Ukážky <mark>práce</mark>'); ?>
    <div class="mini-gallery">
      <?php foreach (['w2','m2','w5','m4'] as $i => $f): ?>
        <a href="<?= url('galeria') ?>" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>"><img src="<?= asset('assets/img/gallery/' . $f . '-s.jpg') ?>" alt="Ukážka práce" loading="lazy" width="520" height="693"></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php cta_band(); include __DIR__ . '/includes/footer.php'; ?>
