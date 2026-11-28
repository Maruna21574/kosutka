<?php
require_once __DIR__ . '/_auth.php';
require_once __DIR__ . '/_layout.php';
require_admin();

$validTime = fn($t) => preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', (string)$t) ? $t : '';
$validDate = fn($d) => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$d) === 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post_csrf();
    $a = $_POST['action'] ?? '';
    if ($a === 'hours') {
        $rows = []; $err = false;
        for ($d = 1; $d <= 7; $d++) {
            $closed = empty($_POST['open_' . $d]) ? 1 : 0;
            $o = $validTime($_POST['from_' . $d] ?? '') ?: '09:00'; $c = $validTime($_POST['to_' . $d] ?? '') ?: '17:00';
            $bs = $validTime($_POST['bs_' . $d] ?? ''); $be = $validTime($_POST['be_' . $d] ?? '');
            if (!$bs || !$be) { $bs = ''; $be = ''; }
            if (!$closed && to_min($c) <= to_min($o)) { $err = true; continue; }
            $rows[$d] = ['closed' => $closed, 'open' => $o, 'close' => $c, 'break_start' => $bs, 'break_end' => $be];
        }
        hours_save($rows);
        flash($err ? 'Niektoré dni boli preskočené – koniec musí byť po začiatku.' : 'Otváracie hodiny boli uložené.', $err ? 'err' : 'ok');
    } elseif ($a === 'closure_add') {
        $f = $_POST['date_from'] ?? ''; $t = ($_POST['date_to'] ?? '') ?: $f;
        $reason = trim($_POST['reason_custom'] ?? '') ?: trim($_POST['reason'] ?? '');
        if ($validDate($f) && $validDate($t) && $t >= $f) {
            $n = closure_add($f, $t, mb_substr($reason, 0, 80));
            flash('Pridané: ' . ($reason ?: 'Zatvorené') . ' (' . ($f === $t ? date('j.n.Y', strtotime($f)) : date('j.n.', strtotime($f)) . ' – ' . date('j.n.Y', strtotime($t))) . ').' . ($n ? " Pozor: v tomto období už máte $n rezervácií, skontrolujte ich." : ''), $n ? 'err' : 'ok');
        } else flash('Zadajte platné dátumy (koniec nesmie byť pred začiatkom).', 'err');
    } elseif ($a === 'closure_today') {
        $n = closure_add(date('Y-m-d'), date('Y-m-d'), 'Dnes zatvorené');
        flash('Dnešný deň je označený ako zatvorený.' . ($n ? " Pozor: na dnes už máte $n rezervácií." : ''), $n ? 'err' : 'ok');
    } elseif ($a === 'closure_del') {
        closure_del((int)($_POST['id'] ?? 0));
        flash('Záznam bol odstránený, dni sú opäť otvorené.');
    }
    redirect('hodiny.php');
}

$hours = opening_hours();
$closures = closures_upcoming();
$byDay = []; foreach ($hours as $h) $byDay[(int)$h['weekday']] = $h;

/** Mesačný prehľad: otvorené / zatvorené podľa týždňa / dovolenka, s počtom rezervácií */
function month_cal(string $ym, array $byDay): void {
    $first = strtotime($ym . '-01'); $days = (int)date('t', $first); $lead = (int)date('N', $first) - 1;
    $cnt = [];
    foreach (reservations_all() as $r) if (in_array($r['status'], ['pending', 'confirmed'], true)) { $k = substr($r['start_dt'], 0, 10); $cnt[$k] = ($cnt[$k] ?? 0) + 1; }
    $today = date('Y-m-d'); ?>
  <div class="mcal">
    <h4><?= e(ucfirst(MONTHS_SK_NOM[(int)date('n', $first)])) ?> <?= date('Y', $first) ?></h4>
    <div class="mcal-grid">
      <?php foreach (['Po', 'Ut', 'St', 'Št', 'Pi', 'So', 'Ne'] as $w): ?><span class="w"><?= $w ?></span><?php endforeach; ?>
      <?php for ($i = 0; $i < $lead; $i++): ?><span class="d empty"></span><?php endfor; ?>
      <?php for ($d = 1; $d <= $days; $d++):
          $date = $ym . '-' . sprintf('%02d', $d);
          $wd = (int)date('N', strtotime($date));
          $why = closure_for_date($date);
          $weekClosed = !empty($byDay[$wd]['closed']);
          $cls = $why ? 'off' : ($weekClosed ? 'wk' : 'on');
          if ($date === $today) $cls .= ' today';
          if ($date < $today) $cls .= ' past';
          $title = $why ? $why : ($weekClosed ? 'Zatvorené (podľa týždňa)' : 'Otvorené'); ?>
        <span class="d <?= $cls ?>" title="<?= e($title) ?>"><?= $d ?><?php if (!empty($cnt[$date])): ?><i><?= $cnt[$date] ?></i><?php endif; ?></span>
      <?php endfor; ?>
    </div>
  </div>
<?php }

admin_head('Hodiny a voľno', 'hodiny');
?>

<div class="legend">
  <span><i class="lg on"></i> Otvorené</span>
  <span><i class="lg wk"></i> Zatvorené (podľa týždňa)</span>
  <span><i class="lg off"></i> Dovolenka / voľno</span>
  <span><i class="lg dot"></i> Počet rezervácií v daný deň</span>
</div>

<div class="cols cols-wide">
  <div>
    <!-- DOVOLENKA / ZATVORENÉ -->
    <section class="panel">
      <div class="panel-head"><h2>Dovolenka a zatvorené dni</h2></div>
      <p class="muted small">V týchto dňoch sa nedá rezervovať online. Ak je zatvorené len jeden deň, pole „Do“ nechajte prázdne.</p>

      <form method="post" class="form-admin closure-form">
        <?= csrf_field() ?><input type="hidden" name="action" value="closure_add">
        <div class="reason-chips" role="radiogroup" aria-label="Dôvod">
          <?php foreach (['Dovolenka', 'Sviatok', 'Choroba', 'Zatvorené'] as $i => $rz): ?>
            <label class="rchip"><input type="radio" name="reason" value="<?= e($rz) ?>" <?= $i === 0 ? 'checked' : '' ?>><span><?= e($rz) ?></span></label>
          <?php endforeach; ?>
        </div>
        <div class="row3">
          <label>Od<input type="date" name="date_from" required min="<?= date('Y-m-d') ?>"></label>
          <label>Do <small class="muted">(nepovinné)</small><input type="date" name="date_to" min="<?= date('Y-m-d') ?>"></label>
          <label>Vlastný popis <small class="muted">(nepovinné)</small><input name="reason_custom" maxlength="80" placeholder="napr. Školenie"></label>
        </div>
        <div class="form-actions">
          <button class="btn">Pridať do kalendára</button>
          <button class="btn btn-ghost" name="action" value="closure_today" formnovalidate onclick="return confirm('Označiť dnešný deň ako zatvorený?')">Zatvoriť dnes</button>
        </div>
      </form>

      <h3 class="sub">Naplánované</h3>
      <?php if (!$closures): ?>
        <p class="empty">Zatiaľ nemáte naplánované žiadne voľno.</p>
      <?php else: ?>
        <ul class="closure-list">
          <?php foreach ($closures as $c):
              $days = (int)((strtotime($c['date_to']) - strtotime($c['date_from'])) / 86400) + 1;
              $same = $c['date_from'] === $c['date_to']; ?>
            <li>
              <div class="cl-dates">
                <b><?= e(date('j.n.Y', strtotime($c['date_from']))) ?><?= $same ? '' : ' – ' . e(date('j.n.Y', strtotime($c['date_to']))) ?></b>
                <span class="cl-days"><?= $days ?> <?= $days === 1 ? 'deň' : ($days < 5 ? 'dni' : 'dní') ?></span>
              </div>
              <span class="cl-reason"><?= e($c['reason'] ?: 'Zatvorené') ?></span>
              <form method="post" onsubmit="return confirm('Zmazať toto voľno? Dni budú opäť otvorené.')">
                <?= csrf_field() ?><input type="hidden" name="action" value="closure_del"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                <button class="btn btn-sm btn-danger">Zmazať</button>
              </form>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>

    <!-- KALENDÁR -->
    <section class="panel">
      <div class="panel-head"><h2>Prehľad na 3 mesiace</h2></div>
      <div class="mcal-wrap">
        <?php for ($i = 0; $i < 3; $i++) month_cal(date('Y-m', strtotime("first day of +$i month")), $byDay); ?>
      </div>
    </section>
  </div>

  <!-- OTVÁRACIE HODINY -->
  <section class="panel">
    <div class="panel-head"><h2>Otváracie hodiny</h2></div>
    <p class="muted small">Zapnutý deň = dá sa rezervovať online v danom čase. Vypnutý deň = zatvorené.</p>
    <form method="post" id="hoursForm">
      <?= csrf_field() ?><input type="hidden" name="action" value="hours">
      <div class="hours-edit">
        <?php foreach ($hours as $h): $d = (int)$h['weekday']; $hasBreak = $h['break_start'] && $h['break_end']; ?>
          <div class="hrow <?= $h['closed'] ? 'is-off' : '' ?>">
            <label class="switch">
              <input type="checkbox" name="open_<?= $d ?>" value="1" <?= $h['closed'] ? '' : 'checked' ?>>
              <span class="sw" aria-hidden="true"></span>
              <b><?= e(DAYS_SK[$d]) ?></b>
            </label>
            <div class="times">
              <input type="time" name="from_<?= $d ?>" value="<?= e($h['open']) ?>" aria-label="Otvorenie">
              <span>–</span>
              <input type="time" name="to_<?= $d ?>" value="<?= e($h['close']) ?>" aria-label="Zatvorenie">
            </div>
            <button type="button" class="link-btn add-brk" data-brk="<?= $d ?>" <?= $hasBreak ? 'hidden' : '' ?>>+ pridať prestávku</button>
            <div class="times brk" id="brk<?= $d ?>" <?= $hasBreak ? '' : 'hidden' ?>>
              <small>prestávka</small>
              <input type="time" name="bs_<?= $d ?>" value="<?= e($h['break_start']) ?>" aria-label="Začiatok prestávky">
              <span>–</span>
              <input type="time" name="be_<?= $d ?>" value="<?= e($h['break_end']) ?>" aria-label="Koniec prestávky">
              <button type="button" class="link-btn" data-brk-off="<?= $d ?>">odstrániť</button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="form-actions">
        <button class="btn">Uložiť hodiny</button>
        <button type="button" class="btn btn-ghost" id="copyMon">Pondelok pre všetky dni</button>
      </div>
    </form>
  </section>
</div>

<script>
(function () {
  const f = document.getElementById('hoursForm');
  f.querySelectorAll('[data-brk]').forEach(b => b.addEventListener('click', () => {
    document.getElementById('brk' + b.dataset.brk).hidden = false; b.hidden = true;
  }));
  f.querySelectorAll('[data-brk-off]').forEach(b => b.addEventListener('click', () => {
    const d = b.dataset.brkOff, box = document.getElementById('brk' + d);
    box.querySelectorAll('input').forEach(i => i.value = ''); box.hidden = true;
    f.querySelector('[data-brk="' + d + '"]').hidden = false;
  }));
  f.querySelectorAll('.switch input').forEach(c => c.addEventListener('change', () => c.closest('.hrow').classList.toggle('is-off', !c.checked)));
  document.getElementById('copyMon').addEventListener('click', () => {
    const v = n => f.querySelector('[name="' + n + '"]').value;
    for (let d = 2; d <= 7; d++) {
      f.querySelector('[name="from_' + d + '"]').value = v('from_1'); f.querySelector('[name="to_' + d + '"]').value = v('to_1');
      f.querySelector('[name="bs_' + d + '"]').value = v('bs_1'); f.querySelector('[name="be_' + d + '"]').value = v('be_1');
      const has = v('bs_1') && v('be_1'); document.getElementById('brk' + d).hidden = !has; f.querySelector('[data-brk="' + d + '"]').hidden = !!has;
    }
  });
})();
</script>
<?php admin_foot(); ?>
