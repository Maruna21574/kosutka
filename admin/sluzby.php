<?php
require_once __DIR__ . '/_auth.php';
require_once __DIR__ . '/_layout.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post_csrf();
    $a = $_POST['action'] ?? '';
    if ($a === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $cat = array_key_exists($_POST['category'] ?? '', CATEGORIES) ? $_POST['category'] : 'damske';
        $vals = [
            'category' => $cat, 'name' => trim($_POST['name'] ?? ''), 'description' => trim($_POST['description'] ?? ''),
            'price' => max(0, (float)str_replace(',', '.', $_POST['price'] ?? '0')), 'price_from' => !empty($_POST['price_from']) ? 1 : 0,
            'price_note' => trim($_POST['price_note'] ?? ''), 'duration' => max(5, min(480, (int)($_POST['duration'] ?? 30))),
            'bookable' => !empty($_POST['bookable']) ? 1 : 0, 'active' => !empty($_POST['active']) ? 1 : 0, 'sort' => (int)($_POST['sort'] ?? 0),
        ];
        if ($vals['name'] === '') { flash('Názov služby je povinný.', 'err'); }
        else { service_save($id, $vals); flash($id ? 'Služba bola uložená.' : 'Služba bola pridaná.'); }
    } elseif ($a === 'delete') {
        $res = service_delete((int)($_POST['id'] ?? 0));
        flash($res === 'hidden' ? 'Služba má rezervácie, preto bola len skrytá.' : 'Služba bola vymazaná.');
    }
    redirect('sluzby.php');
}

$rows = services_all();
$edit = null;
if (isset($_GET['edit'])) foreach ($rows as $r) if ((int)$r['id'] === (int)$_GET['edit']) $edit = $r;
$new = isset($_GET['new']);

admin_head('Služby a ceny', 'sluzby');
?>
<div class="toolbar"><p class="muted">Zmeny sa hneď prejavia na webe aj v rezervačnom systéme.</p><a class="btn btn-primary" href="?new=1#form">+ Pridať službu</a></div>

<?php if ($edit || $new): $s = $edit ?: ['id' => 0, 'category' => $_GET['cat'] ?? 'damske', 'name' => '', 'description' => '', 'price' => '', 'price_from' => 0, 'price_note' => '', 'duration' => 30, 'bookable' => 1, 'active' => 1, 'sort' => 0]; ?>
<section class="panel" id="form">
  <div class="panel-head"><h2><?= $edit ? 'Upraviť službu' : 'Nová služba' ?></h2><a href="sluzby.php">Zavrieť ✕</a></div>
  <form method="post" class="form-admin">
    <?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
    <div class="row3">
      <label>Kategória<select name="category"><?php foreach (CATEGORIES as $k => $l): ?><option value="<?= $k ?>" <?= $s['category'] === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></label>
      <label class="span2">Názov<input name="name" required value="<?= e($s['name']) ?>"></label>
    </div>
    <label>Popis<textarea name="description" rows="2"><?= e($s['description']) ?></textarea></label>
    <div class="row4">
      <label>Cena (€)<input name="price" inputmode="decimal" value="<?= e((string)$s['price']) ?>" placeholder="0 = na dohodu"></label>
      <label>Trvanie (min)<input type="number" name="duration" min="5" max="480" step="5" value="<?= (int)$s['duration'] ?>"></label>
      <label>Poradie<input type="number" name="sort" value="<?= (int)$s['sort'] ?>"></label>
      <label>Poznámka k cene<input name="price_note" value="<?= e($s['price_note']) ?>" placeholder="napr. podľa dĺžky vlasov"></label>
    </div>
    <div class="checks">
      <label class="check"><input type="checkbox" name="price_from" value="1" <?= $s['price_from'] ? 'checked' : '' ?>> Cena „od“</label>
      <label class="check"><input type="checkbox" name="bookable" value="1" <?= $s['bookable'] ? 'checked' : '' ?>> Dá sa rezervovať online</label>
      <label class="check"><input type="checkbox" name="active" value="1" <?= $s['active'] ? 'checked' : '' ?>> Zobrazovať na webe</label>
    </div>
    <div class="modal-actions"><button class="btn btn-primary">Uložiť</button></div>
  </form>
</section>
<?php endif; ?>

<?php foreach (CATEGORIES as $k => $label): ?>
<section class="panel">
  <div class="panel-head"><h2><?= e($label) ?></h2><a href="?new=1&cat=<?= $k ?>#form">+ pridať</a></div>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Názov</th><th>Cena</th><th>Trvanie</th><th>Online</th><th class="r">Akcie</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r) if ($r['category'] === $k): ?>
      <tr class="<?= $r['active'] ? '' : 'is-off' ?>">
        <td><b><?= e($r['name']) ?></b><?= $r['active'] ? '' : ' <span class="muted">(skrytá)</span>' ?><br><span class="muted small"><?= e(mb_strimwidth($r['description'], 0, 80, '…')) ?></span></td>
        <td data-l="Cena"><?= e(price_label($r)) ?></td>
        <td data-l="Trvanie"><?= e(duration_label((int)$r['duration'])) ?></td>
        <td data-l="Online rezervácia"><?= $r['bookable'] ? '✔ áno' : '– nie' ?></td>
        <td class="r actions">
          <a class="btn btn-sm btn-dark" href="?edit=<?= (int)$r['id'] ?>#form">Upraviť</a>
          <form method="post" class="inline" onsubmit="return confirm('Vymazať službu?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-sm btn-danger">Zmazať</button></form>
        </td>
      </tr>
    <?php endif; ?>
    </tbody>
  </table></div>
</section>
<?php endforeach; ?>
<?php admin_foot(); ?>
