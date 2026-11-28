<?php
require_once __DIR__ . '/_auth.php';
require_once __DIR__ . '/_layout.php';
require_admin();

/* ---- týždeň, ktorý sa zobrazuje ---- */
$refTs = (isset($_GET['w']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['w']) && strtotime($_GET['w'])) ? strtotime($_GET['w']) : time();
$monday = strtotime('-' . ((int)date('N', $refTs) - 1) . ' days', strtotime(date('Y-m-d', $refTs)));
$days = [];
for ($i = 0; $i < 7; $i++) $days[] = date('Y-m-d', strtotime("+$i days", $monday));
$prevWeek = date('Y-m-d', strtotime('-7 days', $monday));
$nextWeek = date('Y-m-d', strtotime('+7 days', $monday));
$today = date('Y-m-d');
$isThisWeek = in_array($today, $days, true);

$hoursBy = []; foreach (opening_hours() as $h) $hoursBy[(int)$h['weekday']] = $h;

/* ---- rezervácie v týždni (zrušené sa nezobrazujú) ---- */
$byDay = array_fill_keys($days, []);
$events = [];
foreach (reservations_all() as $r) {
    $d = substr($r['start_dt'], 0, 10);
    if (!isset($byDay[$d]) || $r['status'] === 'cancelled') continue;
    $s = (int)date('G', strtotime($r['start_dt'])) * 60 + (int)date('i', strtotime($r['start_dt']));
    $e = $s + (int)$r['duration'];
    $r['_s'] = $s; $r['_e'] = $e;
    $byDay[$d][] = $r;
    $events[$r['id']] = [
        'id' => (int)$r['id'], 'name' => $r['name'], 'phone' => $r['phone'], 'email' => $r['email'], 'service' => $r['service_name'],
        'when' => date_sk($r['start_dt'], false) . ', ' . date('H:i', strtotime($r['start_dt'])) . ' – ' . date('H:i', strtotime($r['end_dt'])),
        'dur' => duration_label((int)$r['duration']), 'price' => (float)$r['price'] > 0 ? money($r['price']) : 'podľa dohody',
        'note' => $r['note'], 'status' => $r['status'], 'statusLabel' => STATUSES[$r['status']] ?? $r['status'], 'source' => $r['source'],
    ];
}

/* ---- rozsah hodín mriežky ---- */
$minM = 24 * 60; $maxM = 0;
foreach ($days as $d) {
    $h = $hoursBy[(int)date('N', strtotime($d))] ?? null;
    if ($h && !$h['closed']) { $minM = min($minM, to_min($h['open'])); $maxM = max($maxM, to_min($h['close'])); }
    foreach ($byDay[$d] as $r) { $minM = min($minM, $r['_s']); $maxM = max($maxM, $r['_e']); }
}
if ($minM >= $maxM) { $minM = 8 * 60; $maxM = 18 * 60; }
$startH = (int)floor($minM / 60); $endH = (int)ceil($maxM / 60);
$PX = 64 / 60;                       // pixelov na minútu (1 hodina = 64 px)
$gridH = ($endH - $startH) * 64;

/** rozloženie prekrývajúcich sa rezervácií do pruhov */
function wk_layout(array $evs): array {
    usort($evs, fn($a, $b) => $a['_s'] <=> $b['_s']);
    $out = []; $cluster = []; $end = -1;
    $flush = function () use (&$cluster, &$out) {
        $lanes = 1; foreach ($cluster as $c) $lanes = max($lanes, $c['lane'] + 1);
        foreach ($cluster as $c) { $c['lanes'] = $lanes; $out[] = $c; }
        $cluster = [];
    };
    foreach ($evs as $ev) {
        if ($ev['_s'] >= $end) { $flush(); $end = -1; }
        $lane = 0;
        while (true) { $busy = false; foreach ($cluster as $c) if ($c['lane'] === $lane && $c['_e'] > $ev['_s']) { $busy = true; break; } if (!$busy) break; $lane++; }
        $ev['lane'] = $lane; $cluster[] = $ev; $end = max($end, $ev['_e']);
    }
    $flush();
    return $out;
}

$total = 0; $pend = 0;
foreach ($byDay as $l) foreach ($l as $r) { $total++; if ($r['status'] === 'pending') $pend++; }
$d1 = $days[0]; $d7 = $days[6];
$title = 'Týždeň ' . date('W', $monday) . ' · ' . date('j.', strtotime($d1)) . (date('n', strtotime($d1)) !== date('n', strtotime($d7)) ? ' ' . MONTHS_SK[(int)date('n', strtotime($d1))] : '') . ' – ' . date('j.', strtotime($d7)) . ' ' . MONTHS_SK[(int)date('n', strtotime($d7))] . ' ' . date('Y', strtotime($d7));
$backUrl = 'kalendar.php?w=' . $d1;
$nowMin = (int)date('G') * 60 + (int)date('i');

admin_head('Kalendár', 'kalendar');
?>
<div class="wk-bar">
  <div class="wk-nav">
    <a class="btn btn-sm btn-ghost" href="?w=<?= $prevWeek ?>" aria-label="Predchádzajúci týždeň">← Späť</a>
    <a class="btn btn-sm <?= $isThisWeek ? 'btn-dark' : 'btn-ghost' ?>" href="?w=<?= $today ?>">Tento týždeň</a>
    <a class="btn btn-sm btn-ghost" href="?w=<?= $nextWeek ?>" aria-label="Nasledujúci týždeň">Ďalej →</a>
  </div>
  <h2 class="wk-title"><?= e($title) ?></h2>
  <div class="wk-sum"><b><?= $total ?></b> rezervácií<?php if ($pend): ?> · <span class="wk-pend"><?= $pend ?> čaká na potvrdenie</span><?php endif; ?></div>
</div>

<div class="wk-legend">
  <span><i class="st-pending"></i> Čaká na potvrdenie</span>
  <span><i class="st-confirmed"></i> Potvrdená</span>
  <span><i class="st-done"></i> Dokončená</span>
  <span><i class="st-noshow"></i> Neprišiel/-a</span>
  <span class="muted">Kliknutím na prázdne miesto pridáte rezerváciu, kliknutím na rezerváciu otvoríte detail.</span>
</div>

<!-- MRIEŽKA (počítač) -->
<div class="wk" style="--hh: 64px">
  <div class="wk-head">
    <div class="wk-corner"></div>
    <?php foreach ($days as $d): $wd = (int)date('N', strtotime($d)); $why = closure_for_date($d); $cl = !empty($hoursBy[$wd]['closed']); ?>
      <div class="wk-dh <?= $d === $today ? 'is-today' : '' ?>">
        <b><?= e(mb_substr(DAYS_SK[$wd], 0, 2)) ?></b> <span><?= date('j.n.', strtotime($d)) ?></span>
        <?php if ($why): ?><small class="off"><?= e($why) ?></small><?php elseif ($cl): ?><small>zatvorené</small><?php else: ?><small><?= count($byDay[$d]) ?> rez.</small><?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
  <div class="wk-body" style="height: <?= $gridH ?>px">
    <div class="wk-axis">
      <?php for ($h = $startH; $h < $endH; $h++): ?><span style="top: <?= ($h - $startH) * 64 ?>px"><?= sprintf('%02d:00', $h) ?></span><?php endfor; ?>
    </div>
    <?php foreach ($days as $d):
        $wd = (int)date('N', strtotime($d)); $hh = $hoursBy[$wd] ?? null; $why = closure_for_date($d); $closed = $why || !$hh || $hh['closed']; ?>
      <div class="wk-col <?= $d === $today ? 'is-today' : '' ?> <?= $closed ? 'is-closed' : '' ?> <?= $why ? 'is-off' : '' ?>" data-date="<?= $d ?>" data-start="<?= $startH * 60 ?>">
        <?php if ($closed): ?>
          <div class="wk-shade" style="top:0;height:100%"><?php if ($why): ?><em><?= e($why) ?></em><?php endif; ?></div>
        <?php else:
            $o = to_min($hh['open']); $c = to_min($hh['close']); ?>
          <div class="wk-shade" style="top:0;height:<?= max(0, ($o - $startH * 60) * $PX) ?>px"></div>
          <div class="wk-shade" style="top:<?= ($c - $startH * 60) * $PX ?>px;bottom:0"></div>
          <?php if ($hh['break_start'] && $hh['break_end']): ?>
            <div class="wk-shade brk" style="top:<?= (to_min($hh['break_start']) - $startH * 60) * $PX ?>px;height:<?= (to_min($hh['break_end']) - to_min($hh['break_start'])) * $PX ?>px"><em>prestávka</em></div>
          <?php endif; ?>
        <?php endif; ?>
        <?php foreach (wk_layout($byDay[$d]) as $r):
            $top = ($r['_s'] - $startH * 60) * $PX; $ht = max(26, ($r['_e'] - $r['_s']) * $PX - 2);
            $w = 100 / $r['lanes']; ?>
          <button type="button" class="wk-ev st-<?= e($r['status']) ?><?= $ht < 46 || $r['lanes'] > 1 ? ' is-short' : '' ?>" data-id="<?= (int)$r['id'] ?>"
                  style="top:<?= round($top, 1) ?>px;height:<?= round($ht, 1) ?>px;left:calc(<?= round($w * $r['lane'], 2) ?>% + 2px);width:calc(<?= round($w, 2) ?>% - 4px)"
                  title="<?= e($r['name'] . ' · ' . $r['service_name']) ?>">
            <b><?= e(date('H:i', strtotime($r['start_dt']))) ?></b> <?= e($r['name']) ?>
            <small><?= e($r['service_name']) ?></small>
          </button>
        <?php endforeach; ?>
        <?php if ($d === $today && $nowMin >= $startH * 60 && $nowMin <= $endH * 60): ?><div class="wk-now" style="top:<?= ($nowMin - $startH * 60) * $PX ?>px"></div><?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- AGENDA (telefón) -->
<div class="wk-agenda">
  <?php foreach ($days as $d): $wd = (int)date('N', strtotime($d)); $why = closure_for_date($d); $cl = !empty($hoursBy[$wd]['closed']); $list = $byDay[$d]; usort($list, fn($a, $b) => $a['_s'] <=> $b['_s']); ?>
    <section class="ag-day <?= $d === $today ? 'is-today' : '' ?>">
      <h3><?= e(DAYS_SK[$wd]) ?> <span><?= date('j.n.', strtotime($d)) ?></span><?php if ($d === $today): ?><em>dnes</em><?php endif; ?></h3>
      <?php if ($why): ?><p class="ag-off"><?= e($why) ?></p>
      <?php elseif ($cl && !$list): ?><p class="ag-off">Zatvorené</p>
      <?php elseif (!$list): ?><p class="ag-empty">Žiadne rezervácie · <a href="rezervacie.php?new=<?= $d ?>">pridať</a></p>
      <?php else: foreach ($list as $r): ?>
        <button type="button" class="ag-ev st-<?= e($r['status']) ?>" data-id="<?= (int)$r['id'] ?>">
          <b><?= e(date('H:i', strtotime($r['start_dt']))) ?></b>
          <span><strong><?= e($r['name']) ?></strong><small><?= e($r['service_name']) ?> · <?= e(duration_label((int)$r['duration'])) ?></small></span>
          <?= status_badge($r['status']) ?>
        </button>
      <?php endforeach; endif; ?>
    </section>
  <?php endforeach; ?>
</div>

<!-- DETAIL REZERVÁCIE -->
<dialog id="evDlg" class="modal ev-dlg">
  <div id="evBody"></div>
</dialog>

<script>
(function () {
  const EV = <?= json_encode($events, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
  const CSRF = <?= json_encode(csrf_token()) ?>, BACK = <?= json_encode($backUrl) ?>;
  const dlg = document.getElementById('evDlg'), body = document.getElementById('evBody');
  const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  function form(id, action, label, cls, confirmMsg) {
    return `<form method="post" action="rezervacie.php" ${confirmMsg ? `onsubmit="return confirm('${confirmMsg}')"` : ''}>
      <input type="hidden" name="_csrf" value="${esc(CSRF)}"><input type="hidden" name="id" value="${id}"><input type="hidden" name="back" value="${esc(BACK)}">
      <button class="btn btn-sm ${cls}" name="action" value="${action}">${label}</button></form>`;
  }
  function open(id) {
    const e = EV[id]; if (!e) return;
    const acts = [];
    if (e.status === 'pending') acts.push(form(id, 'confirmed', 'Potvrdiť', ''));
    if (e.status === 'confirmed') { acts.push(form(id, 'done', 'Hotovo', 'btn-dark')); acts.push(form(id, 'noshow', 'Neprišiel/-a', 'btn-ghost')); }
    if (e.status === 'pending' || e.status === 'confirmed') acts.push(form(id, 'cancelled', 'Zrušiť', 'btn-ghost', 'Zrušiť rezerváciu? Zákazník dostane e-mail.'));
    acts.push(form(id, 'delete', 'Zmazať', 'btn-danger', 'Natrvalo zmazať túto rezerváciu?'));
    body.innerHTML = `
      <div class="ev-head"><span class="status status-${esc(e.status)}">${esc(e.statusLabel)}</span><button type="button" class="ev-x" aria-label="Zavrieť">✕</button></div>
      <h2>${esc(e.name)}</h2>
      <p class="ev-when">${esc(e.when)}</p>
      <dl class="ev-dl">
        <dt>Služba</dt><dd>${esc(e.service)} <span class="muted">· ${esc(e.dur)} · ${esc(e.price)}</span></dd>
        <dt>Telefón</dt><dd><a href="tel:${esc(e.phone)}">${esc(e.phone)}</a></dd>
        ${e.email ? `<dt>E-mail</dt><dd><a href="mailto:${esc(e.email)}">${esc(e.email)}</a></dd>` : ''}
        ${e.note ? `<dt>Poznámka</dt><dd class="ev-note">${esc(e.note)}</dd>` : ''}
        ${e.source === 'admin' ? `<dt>Zdroj</dt><dd>zadané ručne</dd>` : ''}
      </dl>
      <div class="ev-actions">${acts.join('')}</div>`;
    dlg.showModal();
  }
  document.addEventListener('click', (ev) => {
    const b = ev.target.closest('.wk-ev, .ag-ev'); if (b) { open(b.dataset.id); return; }
    if (ev.target.closest('.ev-x') || ev.target === dlg) { dlg.close(); return; }
    // klik na prázdne miesto v stĺpci dňa -> nová rezervácia v danom čase
    const col = ev.target.closest('.wk-col'); if (col && !ev.target.closest('.wk-ev')) {
      const r = col.getBoundingClientRect(), min = Math.floor(((ev.clientY - r.top) / (64 / 60)) / 30) * 30 + parseInt(col.dataset.start, 10);
      const t = String(Math.floor(min / 60)).padStart(2, '0') + ':' + String(min % 60).padStart(2, '0');
      location.href = 'rezervacie.php?new=' + col.dataset.date + '&t=' + t;
    }
  });
})();
</script>
<?php admin_foot(); ?>
