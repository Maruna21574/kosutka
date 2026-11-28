<?php
require_once __DIR__ . '/_auth.php';
require_once __DIR__ . '/_layout.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post_csrf();
    $a = $_POST['action'] ?? '';
    if ($a === 'settings') {
        $text = ['salon_name', 'phone', 'email', 'address', 'city', 'zip', 'instagram', 'facebook'];
        $kv = [];
        foreach ($text as $k) $kv[$k] = mb_substr(trim($_POST[$k] ?? ''), 0, 200);
        $ae = trim($_POST['admin_email'] ?? '');
        if (filter_var($ae, FILTER_VALIDATE_EMAIL)) $kv['admin_email'] = $ae;
        $kv['auto_confirm'] = !empty($_POST['auto_confirm']) ? '1' : '0';
        $kv['slot_step'] = (string)max(10, min(120, (int)($_POST['slot_step'] ?? 30)));
        $kv['min_notice_hours'] = (string)max(0, min(168, (int)($_POST['min_notice_hours'] ?? 3)));
        $kv['max_days_ahead'] = (string)max(7, min(365, (int)($_POST['max_days_ahead'] ?? 60)));
        $kv['capacity'] = (string)max(1, min(10, (int)($_POST['capacity'] ?? 1)));
        $kv['cancel_hours'] = (string)max(0, min(168, (int)($_POST['cancel_hours'] ?? 12)));
        set_settings($kv);
        flash('Nastavenia boli uložené.');
    } elseif ($a === 'password') {
        $u = user_by_id((int)$_SESSION['admin_id']);
        $new = $_POST['new'] ?? '';
        if (!$u || !password_verify($_POST['current'] ?? '', $u['password_hash'])) flash('Súčasné heslo nie je správne.', 'err');
        elseif (mb_strlen($new) < 10) flash('Nové heslo musí mať aspoň 10 znakov.', 'err');
        elseif ($new !== ($_POST['new2'] ?? '')) flash('Nové heslá sa nezhodujú.', 'err');
        else { user_set_password((int)$u['id'], $new); flash('Heslo bolo zmenené.'); }
    } elseif ($a === 'testmail') {
        $ok = send_mail(setting('admin_email'), 'contact_message', ['name' => 'Test', 'email' => setting('admin_email'), 'tel' => '', 'message' => 'Toto je skúšobný e-mail z administrácie. Ak ho vidíte, odosielanie funguje.']);
        flash($ok ? (is_local() ? 'Testovací e-mail uložený do data/outbox (lokálne sa neodosiela).' : 'Testovací e-mail bol odoslaný na ' . setting('admin_email') . '.') : 'Odoslanie zlyhalo, pozrite data/mail.log.', $ok ? 'ok' : 'err');
    }
    redirect('nastavenia.php');
}
$s = settings();
admin_head('Nastavenia', 'nastavenia');
?>
<div class="cols">
<section class="panel">
  <div class="panel-head"><h2>Salón a kontakty</h2></div>
  <form method="post" class="form-admin">
    <?= csrf_field() ?><input type="hidden" name="action" value="settings">
    <label>Názov salónu<input name="salon_name" value="<?= e($s['salon_name'] ?? '') ?>"></label>
    <div class="row2"><label>Telefón<input name="phone" value="<?= e($s['phone'] ?? '') ?>"></label><label>Verejný e-mail<input type="email" name="email" value="<?= e($s['email'] ?? '') ?>"></label></div>
    <label>Adresa<input name="address" value="<?= e($s['address'] ?? '') ?>"></label>
    <div class="row2"><label>PSČ<input name="zip" value="<?= e($s['zip'] ?? '') ?>"></label><label>Mesto<input name="city" value="<?= e($s['city'] ?? '') ?>"></label></div>
    <div class="row2"><label>Instagram (URL)<input name="instagram" value="<?= e($s['instagram'] ?? '') ?>"></label><label>Facebook (URL)<input name="facebook" value="<?= e($s['facebook'] ?? '') ?>"></label></div>

    <h3>Rezervácie</h3>
    <label>E-mail pre upozornenia na nové rezervácie a správy<input type="email" name="admin_email" value="<?= e($s['admin_email'] ?? '') ?>"></label>
    <label class="check"><input type="checkbox" name="auto_confirm" value="1" <?= ($s['auto_confirm'] ?? '0') === '1' ? 'checked' : '' ?>> Potvrdzovať rezervácie automaticky (inak čakajú na schválenie)</label>
    <div class="row3">
      <label>Krok termínov (min)<select name="slot_step"><?php foreach ([15, 20, 30, 45, 60] as $v): ?><option <?= (int)($s['slot_step'] ?? 30) === $v ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></label>
      <label>Min. predstih (hod.)<input type="number" name="min_notice_hours" min="0" value="<?= e($s['min_notice_hours'] ?? '3') ?>"></label>
      <label>Rezervácie max. dni dopredu<input type="number" name="max_days_ahead" min="7" value="<?= e($s['max_days_ahead'] ?? '60') ?>"></label>
    </div>
    <div class="row3">
      <label>Počet kresiel naraz<input type="number" name="capacity" min="1" max="10" value="<?= e($s['capacity'] ?? '1') ?>"></label>
      <label>Zrušenie zákazníkom najneskôr (hod. vopred)<input type="number" name="cancel_hours" min="0" value="<?= e($s['cancel_hours'] ?? '12') ?>"></label>
    </div>
    <div class="modal-actions"><button class="btn btn-primary">Uložiť nastavenia</button></div>
  </form>
</section>
<div>
  <section class="panel">
    <div class="panel-head"><h2>Zmena hesla</h2></div>
    <form method="post" class="form-admin">
      <?= csrf_field() ?><input type="hidden" name="action" value="password">
      <label>Súčasné heslo<input type="password" name="current" required autocomplete="current-password"></label>
      <label>Nové heslo (min. 10 znakov)<input type="password" name="new" required autocomplete="new-password"></label>
      <label>Nové heslo znova<input type="password" name="new2" required autocomplete="new-password"></label>
      <div class="modal-actions"><button class="btn btn-dark">Zmeniť heslo</button></div>
    </form>
  </section>
  <section class="panel">
    <div class="panel-head"><h2>Test e-mailov</h2></div>
    <p class="muted small">Pošle skúšobnú správu na <b><?= e($s['admin_email'] ?? '') ?></b>. Odosielateľ: <b><?= e(MAIL_FROM) ?></b>.</p>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="testmail"><button class="btn btn-ghost">Odoslať test</button></form>
  </section>
</div>
</div>
<?php admin_foot(); ?>
