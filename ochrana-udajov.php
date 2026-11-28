<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/sections.php';

$page = 'ochrana';
$title = 'Ochrana osobných údajov';
$desc = 'Informácie o spracúvaní osobných údajov pri online rezervácii a kontaktnom formulári.';
include __DIR__ . '/includes/header.php';
page_hero('Právne', 'Ochrana <mark>osobných údajov</mark>');
?>
<section class="section">
  <div class="container narrow prose">
    <p><em>Poznámka pre prevádzkovateľa: tento text je všeobecný základ. Pred spustením ho doplňte o obchodné meno, IČO a sídlo a nechajte skontrolovať.</em></p>
    <h2>Kto údaje spracúva</h2>
    <p>Prevádzkovateľom je <?= e(setting('salon_name')) ?>, <?= e(setting('address')) ?>, <?= e(setting('zip') . ' ' . setting('city')) ?>. Kontakt: <a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a>, <?= e(setting('phone')) ?>.</p>
    <h2>Aké údaje a prečo</h2>
    <p><strong>Online rezervácia:</strong> meno, telefón, e-mail, vybraná služba, termín a prípadná poznámka. Používame ich výhradne na vybavenie a potvrdenie rezervácie, zaslanie pripomienky a komunikáciu k termínu (právny základ: plnenie zmluvy / predzmluvné vzťahy).</p>
    <p><strong>Kontaktný formulár:</strong> meno, e-mail, telefón a text správy, len na odpoveď na vašu otázku (súhlas).</p>
    <h2>Ako dlho</h2>
    <p>Údaje o rezerváciách uchovávame najviac 12 mesiacov od termínu, správy z formulára do vybavenia požiadavky.</p>
    <h2>Komu ich poskytujeme</h2>
    <p>Údaje nepredávame ani neposkytujeme tretím stranám, okrem poskytovateľa hostingu a e-mailových služieb, ktorý ich spracúva v našom mene.</p>
    <h2>Vaše práva</h2>
    <p>Máte právo na prístup k údajom, ich opravu, vymazanie, obmedzenie spracúvania, prenosnosť a právo namietať. Žiadosť nám pošlite e-mailom. Máte tiež právo podať sťažnosť Úradu na ochranu osobných údajov SR.</p>
    <h2>Cookies a externé služby</h2>
    <p>Web používa len technicky nevyhnutné cookies (relácia rezervačného formulára). Na zobrazenie písma, mapy a niektorých prvkov sa načítavajú knižnice z externých serverov (Google Fonts, Google Maps, jsDelivr).</p>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
