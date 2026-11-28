<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/sections.php';

$page = 'rezervacia';
$title = 'Online rezervácia';
$desc = 'Objednajte sa online do Kaderníctva Košútka v Martine. Vyberte službu, voľný termín a dostanete potvrdenie e-mailom.';
$extraCss = ['https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css'];
$extraJs = ['https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js', 'https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/l10n/sk.js'];
$pageJs = 'assets/js/booking.js';
$groups = services_grouped(true);
$preselect = (int)($_GET['sluzba'] ?? 0);
$data = [];
foreach ($groups as $cat => $list) foreach ($list as $s) {
    $data[$s['id']] = ['id' => (int)$s['id'], 'cat' => $cat, 'name' => $s['name'], 'duration' => (int)$s['duration'], 'price' => price_label($s), 'desc' => $s['description']];
}
$maxDays = (int)setting('max_days_ahead', '60');
include __DIR__ . '/includes/header.php';
page_hero('Rezervácia', 'Objednajte sa <mark>online</mark>', 'Tri jednoduché kroky. Potvrdenie vám príde e-mailom.');
?>
<section class="section booking" id="booking">
  <div class="container booking-wrap">

    <ol class="stepper" id="stepper" aria-label="Postup">
      <li class="is-active" data-s="1"><span>1</span> Služba</li>
      <li data-s="2"><span>2</span> Termín</li>
      <li data-s="3"><span>3</span> Údaje</li>
    </ol>

    <div class="booking-grid">
      <div class="booking-main">

        <!-- KROK 1 -->
        <div class="bstep is-active" data-step="1">
          <h2>Vyberte službu</h2>
          <div class="tabs" role="tablist">
            <?php $f = true; foreach (CATEGORIES as $k => $label): if (!$groups[$k]) continue; ?>
              <button type="button" class="tab <?= $f ? 'is-active' : '' ?>" data-cat="<?= $k ?>"><?= e($label) ?></button>
            <?php $f = false; endforeach; ?>
          </div>
          <?php $f = true; foreach (CATEGORIES as $k => $label): if (!$groups[$k]) continue; ?>
            <div class="opt-list <?= $f ? 'is-active' : '' ?>" data-catlist="<?= $k ?>">
              <?php foreach ($groups[$k] as $s): ?>
                <label class="opt">
                  <input type="radio" name="service" value="<?= (int)$s['id'] ?>" <?= $preselect === (int)$s['id'] ? 'checked' : '' ?>>
                  <span class="opt-body">
                    <b><?= e($s['name']) ?></b>
                    <small><?= e($s['description']) ?></small>
                  </span>
                  <span class="opt-meta"><b><?= e(price_label($s)) ?></b><small><?= e(duration_label((int)$s['duration'])) ?></small></span>
                </label>
              <?php endforeach; ?>
            </div>
          <?php $f = false; endforeach; ?>
          <div class="bnav"><span></span><button type="button" class="btn btn-primary" id="to2" disabled>Pokračovať →</button></div>
        </div>

        <!-- KROK 2 -->
        <div class="bstep" data-step="2">
          <h2>Vyberte termín</h2>
          <div class="date-time">
            <div class="cal-box"><input type="text" id="datePicker" aria-label="Dátum"><div class="cal-hint" id="calHint">Načítavam voľné dni…</div></div>
            <div class="slots-box">
              <h3 id="slotsTitle">Vyberte deň</h3>
              <div class="slots" id="slots" aria-live="polite"></div>
            </div>
          </div>
          <div class="bnav"><button type="button" class="btn btn-ghost" data-back="1">← Späť</button><button type="button" class="btn btn-primary" id="to3" disabled>Pokračovať →</button></div>
        </div>

        <!-- KROK 3 -->
        <div class="bstep" data-step="3">
          <h2>Vaše údaje</h2>
          <form class="form" id="bookForm" novalidate>
            <?= csrf_field() ?>
            <input type="text" name="hp_ref_x9" class="hp" tabindex="-1" autocomplete="off" data-lpignore="true" data-form-type="other" aria-hidden="true">
            <input type="hidden" name="service_id" id="f-service"><input type="hidden" name="date" id="f-date"><input type="hidden" name="time" id="f-time">
            <div class="field"><label for="b-name">Meno a priezvisko</label><input id="b-name" name="name" required autocomplete="name"></div>
            <div class="row2">
              <div class="field"><label for="b-phone">Telefón</label><input id="b-phone" name="phone" type="tel" required autocomplete="tel" placeholder="+421 9xx xxx xxx"></div>
              <div class="field"><label for="b-email">E-mail</label><input id="b-email" name="email" type="email" required autocomplete="email"></div>
            </div>
            <div class="field"><label for="b-note">Poznámka <small>(nepovinné, napr. dĺžka vlasov, referenčná fotka)</small></label><textarea id="b-note" name="note" rows="3" maxlength="500"></textarea></div>
            <label class="check"><input type="checkbox" name="consent" value="1" required> <span>Súhlasím so spracovaním osobných údajov na účely rezervácie. <a href="<?= url('ochrana-udajov') ?>" target="_blank">Viac</a></span></label>
            <div class="form-msg" id="bookMsg" role="alert" aria-live="assertive"></div>
            <div class="bnav"><button type="button" class="btn btn-ghost" data-back="2">← Späť</button><button type="submit" class="btn btn-primary btn-lg" id="submitBtn">Odoslať rezerváciu</button></div>
          </form>
        </div>

        <!-- HOTOVO -->
        <div class="bstep done" data-step="4">
          <div class="done-icon"><svg viewBox="0 0 52 52" width="64" height="64"><circle cx="26" cy="26" r="24" fill="none" stroke="currentColor" stroke-width="3"/><path d="M14 27l8 8 16-17" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
          <h2 id="doneTitle">Rezervácia odoslaná!</h2>
          <p class="lead" id="doneText"></p>
          <div class="done-sum" id="doneSum"></div>
          <div class="done-actions">
            <a class="btn btn-primary" id="doneManage" href="#">Spravovať rezerváciu</a>
            <a class="btn btn-outline" href="<?= url() ?>">Späť na úvod</a>
          </div>
        </div>
      </div>

      <aside class="summary" id="summary">
        <h3>Vaša rezervácia</h3>
        <dl>
          <dt>Služba</dt><dd id="sum-service">–</dd>
          <dt>Trvanie</dt><dd id="sum-dur">–</dd>
          <dt>Termín</dt><dd id="sum-when">–</dd>
          <dt>Cena</dt><dd id="sum-price">–</dd>
        </dl>
        <p class="sum-note">Termín vám potvrdíme e-mailom. Rezerváciu môžete kedykoľvek zrušiť.</p>
        <a class="sum-phone" href="<?= e(tel_href()) ?>">Radšej telefonicky? <b><?= e(setting('phone')) ?></b></a>
      </aside>
    </div>
  </div>
</section>
<script>window.KOS_SERVICES = <?= json_encode($data, JSON_UNESCAPED_UNICODE) ?>; window.KOS_MAXDAYS = <?= $maxDays ?>; window.KOS_AUTO = <?= setting('auto_confirm') === '1' ? 'true' : 'false' ?>;</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
