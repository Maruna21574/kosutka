<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/sections.php';

$page = 'kontakt';
$title = 'Kontakt';
$desc = 'Kontakt na Kaderníctvo Košútka, Hodžova 3 – Košúty 1, Martin. Telefón 0907 700 646, e-mail, mapa a otváracie hodiny.';
$pageJs = 'assets/js/contact.js';
include __DIR__ . '/includes/header.php';
page_hero('Kontakt', 'Ozvite sa <mark>nám</mark>', 'Najrýchlejšie nás zastihnete telefonicky. Termín si môžete rezervovať aj online.');
?>
<section class="section">
  <div class="container contact-page">
    <div class="contact-cards">
      <a class="c-card" href="<?= e(tel_href()) ?>" data-aos="fade-up">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>
        <span>Telefón</span><b><?= e(setting('phone')) ?></b>
      </a>
      <a class="c-card" href="mailto:<?= e(setting('email')) ?>" data-aos="fade-up" data-aos-delay="70">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m22 7-10 6L2 7"/></svg>
        <span>E-mail</span><b><?= e(setting('email')) ?></b>
      </a>
      <div class="c-card" data-aos="fade-up" data-aos-delay="140">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>
        <span>Adresa</span><b><?= e(setting('address')) ?><br><?= e(setting('zip') . ' ' . setting('city')) ?></b>
      </div>
    </div>

    <div class="contact-main">
      <div class="form-card" data-aos="fade-right">
        <span class="kicker">Správa</span>
        <h2>Napíšte nám</h2>
        <p class="fc-lead">Máte otázku k službe alebo termínu? Napíšte a ozveme sa vám.</p>
        <form class="form" id="contactForm" novalidate>
          <?= csrf_field() ?>
          <input type="text" name="hp_ref_x9" class="hp" tabindex="-1" autocomplete="off" data-lpignore="true" data-form-type="other" aria-hidden="true">
          <div class="field"><label for="c-name">Meno</label><input id="c-name" name="name" required autocomplete="name"></div>
          <div class="row2">
            <div class="field"><label for="c-email">E-mail</label><input id="c-email" type="email" name="email" required autocomplete="email"></div>
            <div class="field"><label for="c-tel">Telefón <small>(nepovinné)</small></label><input id="c-tel" type="tel" name="tel" autocomplete="tel"></div>
          </div>
          <div class="field"><label for="c-msg">Správa</label><textarea id="c-msg" name="message" rows="5" required></textarea></div>
          <label class="check"><input type="checkbox" name="consent" value="1" required> <span>Súhlasím so spracovaním osobných údajov na účely odpovede. <a href="<?= url('ochrana-udajov') ?>" target="_blank">Viac</a></span></label>
          <div class="form-msg" id="contactMsg" role="status" aria-live="polite"></div>
          <button class="btn btn-yellow btn-lg" type="submit">Odoslať správu</button>
        </form>
      </div>
      <div data-aos="fade-left">
        <?php hours_card(); ?>
        <div style="height:22px"></div>
        <?php map_embed(); ?>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
