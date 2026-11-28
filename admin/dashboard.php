<?php
require_once __DIR__ . '/_auth.php';
require_once __DIR__ . '/_layout.php';
require_admin();

$now = date('Y-m-d H:i:s');
$today = date('Y-m-d');
$weekEnd = date('Y-m-d', strtotime('+7 days'));
$month = date('Y-m');
$byTime = fn($a, $b) => strcmp($a['start_dt'], $b['start_dt']);

$todayList = $pendingList = $nextList = [];
$todayCount = $pending = $weekCount = 0; $monthRev = 0.0;
foreach (reservations_all() as $r) {
    $day = substr($r['start_dt'], 0, 10);
    if ($day === $today && in_array($r['status'], ['pending', 'confirmed', 'done'], true)) { $todayCount++; $todayList[] = $r; }
    if ($r['status'] === 'pending' && $r['start_dt'] >= $now) { $pending++; $pendingList[] = $r; }
    if ($day >= $today && $day <= $weekEnd && in_array($r['status'], ['pending', 'confirmed'], true)) $weekCount++;
    if (in_array($r['status'], ['confirmed', 'done'], true) && substr($r['start_dt'], 0, 7) === $month) $monthRev += (float)$r['price'];
    if ($day > $today && $r['status'] === 'confirmed') $nextList[] = $r;
}
usort($todayList, $byTime); usort($pendingList, $byTime); usort($nextList, $byTime);
$pendingList = array_slice($pendingList, 0, 10);
$nextList = array_slice($nextList, 0, 8);

admin_head('Prehľad', 'dashboard');

function res_row(array $r, bool $actions = false): void { ?>
  <li class="res">
    <div class="res-time"><b><?= e(date('H:i', strtotime($r['start_dt']))) ?></b><small><?= e(date('j.n.', strtotime($r['start_dt']))) ?></small></div>
    <div class="res-info">
      <b><?= e($r['name']) ?></b>
      <span><?= e($r['service_name']) ?> · <?= e(duration_label((int)$r['duration'])) ?></span>
      <a href="tel:<?= e($r['phone']) ?>"><?= e($r['phone']) ?></a>
    </div>
    <div class="res-side"><?= status_badge($r['status']) ?>
      <?php if ($actions): ?>
        <form method="post" action="rezervacie.php" class="inline">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="back" value="dashboard.php">
          <button name="action" value="confirmed" class="btn btn-sm btn-primary">Potvrdiť</button>
          <button name="action" value="cancelled" class="btn btn-sm btn-ghost" onclick="return confirm('Zrušiť a informovať zákazníka e-mailom?')">Zrušiť</button>
        </form>
      <?php endif; ?>
    </div>
  </li>
<?php } ?>

<div class="stats">
  <div class="stat"><span>Dnes</span><b><?= $todayCount ?></b><small>rezervácií</small></div>
  <div class="stat accent"><span>Čaká na potvrdenie</span><b><?= $pending ?></b><small>nových</small></div>
  <div class="stat"><span>Najbližších 7 dní</span><b><?= $weekCount ?></b><small>rezervácií</small></div>
  <div class="stat"><span>Tržby tento mesiac*</span><b><?= e(money($monthRev)) ?></b><small>*podľa cenníka</small></div>
</div>

<div class="cols">
  <section class="panel">
    <div class="panel-head"><h2>Na potvrdenie</h2><a href="rezervacie.php?status=pending">Všetky →</a></div>
    <?php if (!$pendingList): ?><p class="empty">Žiadne čakajúce rezervácie. 🎉</p><?php else: ?>
      <ul class="res-list"><?php foreach ($pendingList as $r) res_row($r, true); ?></ul><?php endif; ?>
  </section>
  <section class="panel">
    <div class="panel-head"><h2>Dnes, <?= e(date_sk($today, false)) ?></h2><a href="rezervacie.php?from=<?= $today ?>&to=<?= $today ?>">Detail →</a></div>
    <?php if (!$todayList): ?><p class="empty">Dnes nemáte žiadne rezervácie.</p><?php else: ?>
      <ul class="res-list"><?php foreach ($todayList as $r) res_row($r); ?></ul><?php endif; ?>
  </section>
</div>

<section class="panel">
  <div class="panel-head"><h2>Najbližšie potvrdené</h2><a href="rezervacie.php">Všetky rezervácie →</a></div>
  <?php if (!$nextList): ?><p class="empty">Zatiaľ nič nie je naplánované.</p><?php else: ?>
    <ul class="res-list"><?php foreach ($nextList as $r) res_row($r); ?></ul><?php endif; ?>
</section>
<?php admin_foot(); ?>
