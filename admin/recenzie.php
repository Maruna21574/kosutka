<?php
require_once __DIR__ . '/_auth.php';
require_once __DIR__ . '/_layout.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post_csrf();
    $a = $_POST['action'] ?? '';
    if ($a === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? ''); $text = trim($_POST['text'] ?? '');
        if ($name === '' || mb_strlen($text) < 3) { flash('Vyplňte meno a text recenzie.', 'err'); }
        else {
            review_save($id, [
                'name' => mb_substr($name, 0, 80), 'rating' => max(1, min(5, (int)($_POST['rating'] ?? 5))),
                'when' => mb_substr(trim($_POST['when'] ?? ''), 0, 40), 'visible' => !empty($_POST['visible']) ? 1 : 0,
                'text' => mb_substr($text, 0, 1200),
            ]);
            flash($id ? 'Recenzia bola uložená.' : 'Recenzia bola pridaná, zobrazí sa na webe.');
        }
    } elseif ($a === 'delete') {
        review_delete((int)($_POST['id'] ?? 0));
        flash('Recenzia bola zmazaná.');
    }
    redirect('recenzie.php');
}

$rows = reviews_all(false);
$edit = null;
if (isset($_GET['edit'])) foreach ($rows as $r) if ((int)$r['id'] === (int)$_GET['edit']) $edit = $r;
$form = $edit ?: ['id' => 0, 'name' => '', 'rating' => 5, 'when' => '', 'text' => '', 'visible' => 1];

admin_head('Recenzie', 'recenzie');
?>
<div class="cols cols-wide">
  <section class="panel">
    <div class="panel-head"><h2><?= $edit ? 'Upraviť recenziu' : 'Pridať recenziu' ?></h2><?php if ($edit): ?><a href="recenzie.php">Zrušiť úpravu ✕</a><?php endif; ?></div>
    <p class="muted small">Skopírujte skutočnú recenziu z Google (meno, text, hviezdičky a „pred mesiacom“). Vymyslené ani upravené recenzie nepridávajte, zákazníkov by to klamalo.</p>
    <form method="post" class="form-admin">
      <?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)$form['id'] ?>">
      <label>Meno zákazníka<input name="name" required maxlength="80" value="<?= e($form['name']) ?>" placeholder="napr. Jana Nováková"></label>
      <div class="row2">
        <label>Hviezdičky<select name="rating"><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>" <?= (int)$form['rating'] === $i ? 'selected' : '' ?>><?= str_repeat('★', $i) . str_repeat('☆', 5 - $i) ?> (<?= $i ?>/5)</option><?php endfor; ?></select></label>
        <label>Kedy<input name="when" maxlength="40" value="<?= e($form['when']) ?>" placeholder="napr. pred mesiacom"></label>
      </div>
      <label>Text recenzie<textarea name="text" rows="6" required maxlength="1200"><?= e($form['text']) ?></textarea></label>
      <label class="check"><input type="checkbox" name="visible" value="1" <?= $form['visible'] ? 'checked' : '' ?>> Zobrazovať na webe</label>
      <div class="form-actions"><button class="btn"><?= $edit ? 'Uložiť' : 'Pridať recenziu' ?></button></div>
    </form>
  </section>

  <section class="panel">
    <div class="panel-head"><h2>Recenzie na webe (<?= count($rows) ?>)</h2></div>
    <?php if (!$rows): ?><p class="empty">Zatiaľ žiadne recenzie.</p><?php else: ?>
      <ul class="closure-list rev-admin">
        <?php foreach ($rows as $r): ?>
          <li class="<?= $r['visible'] ? '' : 'is-off' ?>">
            <div class="cl-dates"><b><?= e($r['name']) ?></b><span class="cl-days"><?= str_repeat('★', (int)$r['rating']) ?> · <?= e($r['when']) ?><?= $r['visible'] ? '' : ' · skrytá' ?></span>
              <span class="ra-text"><?= e(mb_strimwidth($r['text'], 0, 110, '…')) ?></span></div>
            <a class="btn btn-sm btn-ghost" href="?edit=<?= (int)$r['id'] ?>">Upraviť</a>
            <form method="post" onsubmit="return confirm('Zmazať túto recenziu?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-sm btn-danger">Zmazať</button></form>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>
</div>
<?php admin_foot(); ?>
