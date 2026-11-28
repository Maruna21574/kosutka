<?php
$extraJs ??= [];
$hours = opening_hours();
$ld = [
    '@context' => 'https://schema.org', '@type' => 'HairSalon',
    'name' => setting('salon_name'), 'image' => abs_url('assets/img/priestory.jpg'),
    'telephone' => '+421907700646', 'email' => setting('email'), 'url' => abs_url(''),
    'priceRange' => '€€',
    'address' => ['@type' => 'PostalAddress', 'streetAddress' => setting('address'), 'addressLocality' => setting('city'), 'postalCode' => setting('zip'), 'addressCountry' => 'SK'],
    'openingHoursSpecification' => array_values(array_map(fn($h) => [
        '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'][$h['weekday'] - 1],
        'opens' => $h['open'], 'closes' => $h['close']], array_filter($hours, fn($h) => !$h['closed']))),
];
?>
</main>

<?php if (($page ?? '') !== 'rezervacia'): ?>
<a href="<?= url('rezervacia') ?>" class="fab" aria-label="Rezervovať termín">
  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="3"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
  Rezervovať
</a>
<?php endif; ?>

<footer class="site-footer">
  <div class="footer-stripe" aria-hidden="true"></div>
  <div class="container f-top">
    <div class="f-call">
      <span class="f-eyebrow">Máte otázku? Radi poradíme</span>
      <a class="f-phone" href="<?= e(tel_href()) ?>"><?= e(setting('phone')) ?></a>
      <a class="f-mail" href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a>
    </div>
    <div class="f-actions">
      <a href="<?= url('rezervacia') ?>" class="btn btn-yellow btn-lg">Rezervovať termín</a>
      <div class="social">
        <?php if (setting('instagram')): ?><a href="<?= e(setting('instagram')) ?>" target="_blank" rel="noopener" aria-label="Instagram"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a><?php endif; ?>
        <?php if (setting('facebook')): ?><a href="<?= e(setting('facebook')) ?>" target="_blank" rel="noopener" aria-label="Facebook"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M14 8V6.5c0-.7.2-1 1.2-1H17V2h-2.7C11.4 2 10 3.6 10 6v2H8v3.5h2V22h4V11.5h2.7L17 8h-3z"/></svg></a><?php endif; ?>
      </div>
    </div>
  </div>

  <div class="container footer-grid">
    <nav class="f-nav" aria-label="Pätička">
      <h4>Menu</h4>
      <ul>
        <li><a href="<?= url('sluzby') ?>">Služby</a></li>
        <li><a href="<?= url('cennik') ?>">Cenník</a></li>
        <li><a href="<?= url('galeria') ?>">Galéria</a></li>
        <li><a href="<?= url('o-nas') ?>">O nás</a></li>
        <li><a href="<?= url('kontakt') ?>">Kontakt</a></li>
      </ul>
    </nav>
    <div class="f-hours">
      <h4>Otváracie hodiny</h4>
      <ul class="hours">
        <?php foreach ($hours as $h): ?>
          <li class="<?= $h['weekday'] === (int)date('N') ? 'is-today' : '' ?><?= $h['closed'] ? ' is-closed' : '' ?>"><span><?= e(DAYS_SK[$h['weekday']]) ?></span><i></i><b><?= $h['closed'] ? 'Zatvorené' : e($h['open'] . ' – ' . $h['close']) ?></b></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="f-where">
      <h4>Nájdete nás</h4>
      <address>
        <b><?= e(setting('address')) ?></b><br>
        <?= e(setting('zip') . ' ' . setting('city')) ?>, Slovensko
      </address>
      <a class="f-dir" href="https://www.google.com/maps/dir/?api=1&destination=<?= urlencode(setting('address') . ', ' . setting('zip') . ' ' . setting('city')) ?>" target="_blank" rel="noopener">Navigovať →</a>
      <img class="f-logo" src="<?= asset('assets/img/logo.png') ?>" width="96" height="96" alt="Kaderníctvo Košútka" loading="lazy">
    </div>
  </div>
  <div class="container footer-bottom">
    <span>© <?= date('Y') ?> Kaderníctvo Košútka. Všetky práva vyhradené.</span>
    <span><a href="<?= url('ochrana-udajov') ?>">Ochrana osobných údajov</a></span>
  </div>
  <div class="wordmark" aria-hidden="true">Košútka</div>
</footer>

<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<script>window.KOS = { base: <?= json_encode(rtrim(url(), "/")) ?>, csrf: <?= json_encode(csrf_token()) ?> };</script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/js/glightbox.min.js"></script>
<?php foreach ($extraJs as $j): ?><script src="<?= e($j) ?>"></script>
<?php endforeach; ?>
<script src="<?= asset('assets/js/main.js') ?>"></script>
<?php if (!empty($pageJs)): ?><script src="<?= asset($pageJs) ?>"></script><?php endif; ?>
</body>
</html>
