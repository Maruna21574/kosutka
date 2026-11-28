<?php
require_once __DIR__ . '/_auth.php';
require_once __DIR__ . '/_layout.php';
require_admin();

/* ---- Akcie ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post_csrf();
    $action = $_POST['action'] ?? '';
    $backIn = (string)($_POST['back'] ?? '');
    $back = preg_match('/^(dashboard|kalendar)\.php(\?[a-z0-9=&_-]*)?$/', $backIn) ? $backIn : 'rezervacie.php?' . http_build_query(array_filter(['status' => $_POST['f_status'] ?? '', 'from' => $_POST['f_from'] ?? '', 'to' => $_POST['f_to'] ?? '', 'q' => $_POST['f_q'] ?? '']));

    if ($action === 'create') {
        $res = reservation_create([
            'service_id' => $_POST['service_id'] ?? 0, 'name' => $_POST['name'] ?? '', 'phone' => $_POST['phone'] ?? '',
            'email' => $_POST['email'] ?? '', 'note' => $_POST['note'] ?? '', 'date' => $_POST['date'] ?? '', 'time' => $_POST['time'] ?? '',
            'status' => 'confirmed',
        ], 'admin', true);
        if ($res['ok']) {
            if ($res['reservation']['email'] !== '' && !empty($_POST['notify'])) send_reservation_mail($res['reservation'], 'confirmed');
            flash('Rezervácia bola vytvorená.');
        } else flash($res['error'], 'err');
    } elseif ($action === 'delete') {
        reservation_delete((int)($_POST['id'] ?? 0));
        flash('Rezervácia bola vymazaná.');
    } elseif (isset(STATUSES[$action])) {
        $id = (int)($_POST['id'] ?? 0);
        $r = reservation_get($id);
        reservation_set_status($id, $action, $r && $r['email'] !== '');
        flash('Stav zmenený: ' . STATUSES[$action] . (in_array($action, ['confirmed', 'cancelled']) ? ' (zákazník informovaný e-mailom)' : ''));
    }
    redirect($back);
}

/* ---- predvyplnenie z kalendára (kliknutie na prázdne miesto) ---- */
$preDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['new'] ?? '') ? $_GET['new'] : date('Y-m-d');
$preTime = preg_match('/^\d{2}:\d{2}$/', $_GET['t'] ?? '') ? $_GET['t'] : '';
$openNew = isset($_GET['new']);

/* ---- Filtre ---- */
$fStatus = $_GET['status'] ?? '';
$fFrom = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['from'] ?? '') ? $_GET['from'] : '';
$fTo = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['to'] ?? '') ? $_GET['to'] : '';
$fQ = trim($_GET['q'] ?? '');
if (!isset(STATUSES[$fStatus])) $fStatus = '';
$upcomingDefault = !$fFrom && !$fTo && !$fStatus && $fQ === '';
$rows = reservations_query(['status' => $fStatus, 'from' => $fFrom, 'to' => $fTo, 'q' => $fQ, 'upcoming' => $upcomingDefault]);
$services = array_values(array_filter(services_all(), fn($s) => $s['active']));

admin_head('Rezervácie', 'rezervacie');
?>
<div class="toolbar">
  <form class="filters" method="get">
    <select name="status"><option value="">Všetky stavy</option>
      <?php foreach (STATUSES as $k => $l): ?><option value="<?= $k ?>" <?= $fStatus === $k ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select>
    <input type="date" name="from" value="<?= e($fFrom) ?>" title="Od"><input type="date" name="to" value="<?= e($fTo) ?>" title="Do">
    <input type="search" name="q" placeholder="Meno, telefón, e-mail…" value="<?= e($fQ) ?>">
    <button class="btn btn-sm btn-dark">Filtrovať</button>
    <?php if (!$upcomingDefault): ?><a class="btn btn-sm btn-ghost" href="rezervacie.php">Zrušiť filter</a><?php endif; ?>
  </form>
  <button class="btn btn-primary" onclick="document.getElementById('newRes').showModal()">+ Nová rezervácia</button>
</div>
<p class="muted small"><?= $upcomingDefault ? 'Zobrazené sú nadchádzajúce rezervácie.' : 'Výsledky podľa filtra.' ?> Počet: <?= count($rows) ?></p>

<div class="table-wrap">
<table class="table tbl-res">
  <thead><tr><th>Termín</th><th>Zákazník</th><th>Služba</th><th>Stav</th><th class="r">Akcie</th></tr></thead>
  <tbody>
  <?php if (!$rows): ?><tr><td colspan="5" class="empty">Nič sa nenašlo.</td></tr><?php endif; ?>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td data-l="Termín"><b><?= e(date('j.n.Y', strtotime($r['start_dt']))) ?></b><br><span class="muted"><?= e(date('H:i', strtotime($r['start_dt'])) . '–' . date('H:i', strtotime($r['end_dt']))) ?></span></td>
      <td data-l="Zákazník"><b><?= e($r['name']) ?></b><br>
        <a href="tel:<?= e($r['phone']) ?>"><?= e($r['phone']) ?></a><?php if ($r['email']): ?><br><a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a><?php endif; ?>
        <?php if ($r['note']): ?><br><em class="note">„<?= e($r['note']) ?>“</em><?php endif; ?></td>
      <td data-l="Služba"><?= e($r['service_name']) ?><br><span class="muted"><?= e(duration_label((int)$r['duration'])) ?> · <?= (float)$r['price'] > 0 ? e(money($r['price'])) : '–' ?></span></td>
      <td data-l="Stav"><?= status_badge($r['status']) ?><?php if ($r['source'] === 'admin'): ?><br><span class="muted small">zadané ručne</span><?php endif; ?></td>
      <td class="r actions">
        <form method="post" class="inline">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
          <input type="hidden" name="f_status" value="<?= e($fStatus) ?>"><input type="hidden" name="f_from" value="<?= e($fFrom) ?>"><input type="hidden" name="f_to" value="<?= e($fTo) ?>"><input type="hidden" name="f_q" value="<?= e($fQ) ?>">
          <?php if ($r['status'] === 'pending'): ?><button name="action" value="confirmed" class="btn btn-sm btn-primary">Potvrdiť</button><?php endif; ?>
          <?php if ($r['status'] === 'confirmed'): ?><button name="action" value="done" class="btn btn-sm btn-dark">Hotovo</button><button name="action" value="noshow" class="btn btn-sm btn-ghost">Neprišiel</button><?php endif; ?>
          <?php if (in_array($r['status'], ['pending', 'confirmed'])): ?><button name="action" value="cancelled" class="btn btn-sm btn-ghost" onclick="return confirm('Zrušiť rezerváciu? Zákazník dostane e-mail.')">Zrušiť</button><?php endif; ?>
          <button name="action" value="delete" class="btn btn-sm btn-danger" onclick="return confirm('Natrvalo zmazať túto rezerváciu?')">Zmazať</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>

<dialog id="newRes" class="modal">
  <form method="post" class="form-admin">
    <?= csrf_field() ?><input type="hidden" name="action" value="create">
    <h2>Nová rezervácia</h2>
    <p class="muted small">Ručné zadanie (telefonát, osobne). Preskočí kontrolu voľných termínov.</p>
    <label>Služba<select name="service_id" required><?php foreach ($services as $s): ?><option value="<?= (int)$s['id'] ?>"><?= e($s['name']) ?> (<?= e(duration_label((int)$s['duration'])) ?>)</option><?php endforeach; ?></select></label>
    <div class="row2"><label>Dátum<input type="date" name="date" required value="<?= e($preDate) ?>"></label><label>Čas<input type="time" name="time" required step="300" value="<?= e($preTime) ?>"></label></div>
    <label>Meno<input name="name" required></label>
    <div class="row2"><label>Telefón<input name="phone" required></label><label>E-mail (nepovinné)<input type="email" name="email"></label></div>
    <label>Poznámka<input name="note"></label>
    <label class="check"><input type="checkbox" name="notify" value="1" checked> Poslať zákazníkovi potvrdenie e-mailom</label>
    <div class="modal-actions"><button type="button" class="btn btn-ghost" onclick="this.closest('dialog').close()">Zavrieť</button><button class="btn btn-primary">Vytvoriť</button></div>
  </form>
</dialog>
<?php if ($openNew): ?><script>document.getElementById('newRes').showModal();</script><?php endif; ?>
<?php admin_foot(); ?>
