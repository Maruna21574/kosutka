<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/sections.php';

$page = 'zrusit';
$noindex = true;
$title = 'Správa rezervácie';
$r = reservation_by_token((string)($_GET['t'] ?? ''));
$msg = null;

if ($r && $_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
    $limit = (int)setting('cancel_hours', '12');
    if (!in_array($r['status'], ['pending', 'confirmed'], true)) {
        $msg = ['err', 'Túto rezerváciu už nie je možné zrušiť.'];
    } elseif (strtotime($r['start_dt']) - time() < $limit * 3600) {
        $msg = ['err', 'Rezerváciu je možné zrušiť online najneskôr ' . $limit . ' hodín pred termínom. Zavolajte nám prosím: ' . setting('phone') . '.'];
    } else {
        reservation_set_status((int)$r['id'], 'cancelled');
        $r = reservation_get((int)$r['id']);
        $msg = ['ok', 'Rezervácia bola zrušená. Potvrdenie sme vám poslali e-mailom.'];
    }
}
include __DIR__ . '/includes/header.php';
page_hero('Rezervácia', 'Správa <mark>rezervácie</mark>');
?>
<section class="section">
  <div class="container narrow">
    <?php if (!$r): ?>
      <div class="notice err">Rezerváciu sa nepodarilo nájsť. Skontrolujte odkaz v e-maile.</div>
      <p class="center"><a class="btn btn-primary" href="<?= url('rezervacia') ?>">Nová rezervácia</a></p>
    <?php else: ?>
      <?php if ($msg): ?><div class="notice <?= $msg[0] ?>"><?= e($msg[1]) ?></div><?php endif; ?>
      <div class="manage-card" data-aos="fade-up">
        <span class="status status-<?= e($r['status']) ?>"><?= e(STATUSES[$r['status']]) ?></span>
        <h2><?= e($r['service_name']) ?></h2>
        <dl>
          <dt>Termín</dt><dd><?= e(date_sk($r['start_dt'])) ?></dd>
          <dt>Trvanie</dt><dd><?= e(duration_label((int)$r['duration'])) ?></dd>
          <dt>Cena</dt><dd><?= (float)$r['price'] > 0 ? e(money($r['price'])) : 'podľa dohody' ?></dd>
          <dt>Meno</dt><dd><?= e($r['name']) ?></dd>
        </dl>
        <?php if (in_array($r['status'], ['pending', 'confirmed'], true) && strtotime($r['start_dt']) > time()): ?>
          <div class="manage-actions">
            <a class="btn btn-outline" href="<?= e(google_calendar_link($r)) ?>" target="_blank" rel="noopener">Pridať do kalendára</a>
            <form method="post" onsubmit="return confirm('Naozaj chcete zrušiť túto rezerváciu?')">
              <?= csrf_field() ?>
              <button class="btn btn-danger" type="submit">Zrušiť rezerváciu</button>
            </form>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
