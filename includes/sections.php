<?php
/** Opakované časti stránok. */

/** SVG nožníc (dve čepele sa pri animácii otvárajú/zatvárajú) */
function scissors_svg(int $size = 30): string {
    return '<svg viewBox="0 0 24 24" width="' . $size . '" height="' . $size . '" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . '<g class="b1"><circle cx="6" cy="6" r="3"/><path d="M8.1 8.1 20 20"/></g>'
        . '<g class="b2"><circle cx="6" cy="18" r="3"/><path d="M20 4 8.1 15.9"/></g></svg>';
}

function section_head(string $kicker, string $title, string $lead = '', string $align = ''): void { ?>
  <div class="section-head <?= e($align) ?>" data-aos="fade-up">
    <span class="kicker"><?= e($kicker) ?></span>
    <h2><?= $title /* povolené <mark> */ ?></h2>
    <?php if ($lead): ?><p class="lead"><?= e($lead) ?></p><?php endif; ?>
  </div>
<?php }

function page_hero(string $kicker, string $title, string $lead = '', string $next = '', string $media = ''): void { ?>
  <section class="page-hero <?= $next === 'dark' ? 'to-dark' : '' ?> <?= $media ? 'has-media' : '' ?>">
    <div class="container <?= $media ? 'hero-split' : '' ?>">
      <div class="hero-text">
        <span class="kicker" data-aos="fade-up"><?= e($kicker) ?></span>
        <h1 data-aos="fade-up" data-aos-delay="80"><?= $title ?></h1>
        <?php if ($lead): ?><p class="lead" data-aos="fade-up" data-aos-delay="160"><?= e($lead) ?></p><?php endif; ?>
      </div>
      <?= $media ?>
    </div>
    <i class="hero-spine" aria-hidden="true"></i>
  </section>
<?php }

/** Veľké CTA s hrebeňom na hornom okraji */
function cta_band(string $title = 'Tvoj termín <mark>čaká</mark>.', string $text = ''): void { ?>
  <section class="cta-big">
    <div class="cta-big-sc" aria-hidden="true"></div>
    <div class="container" data-aos="fade-up">
      <h2><?= $title ?></h2>
      <div class="cta-row">
        <a href="<?= url('rezervacia') ?>" class="btn btn-dark btn-lg">Rezervovať online</a>
        <a class="cta-phone" href="<?= e(tel_href()) ?>"><small>Alebo zavolajte</small><?= e(setting('phone')) ?></a>
      </div>
    </div>
  </section>
<?php }

/** Stav salónu práve teraz + kedy sa otvára */
function salon_status(): array {
    $hours = opening_hours();
    $byDay = []; foreach ($hours as $h) $byDay[(int)$h['weekday']] = $h;
    $now = (int)date('G') * 60 + (int)date('i');
    $today = (int)date('N');
    $h = $byDay[$today] ?? null;
    if ($h && !$h['closed'] && !is_closed_day(date('Y-m-d'))) {
        $o = to_min($h['open']); $c = to_min($h['close']);
        $onBreak = $h['break_start'] && $h['break_end'] && $now >= to_min($h['break_start']) && $now < to_min($h['break_end']);
        if ($now >= $o && $now < $c && !$onBreak) return ['open' => true, 'text' => 'Práve otvorené', 'sub' => 'do ' . $h['close']];
        if ($onBreak) return ['open' => false, 'text' => 'Prestávka', 'sub' => 'pokračujeme o ' . $h['break_end']];
        if ($now < $o) return ['open' => false, 'text' => 'Zatvorené', 'sub' => 'dnes otvárame o ' . $h['open']];
    }
    for ($i = 1; $i <= 7; $i++) {
        $d = (($today - 1 + $i) % 7) + 1;
        $n = $byDay[$d] ?? null;
        if ($n && !$n['closed'] && !is_closed_day(date('Y-m-d', strtotime("+$i day")))) {
            return ['open' => false, 'text' => 'Zatvorené', 'sub' => ($i === 1 ? 'zajtra' : mb_strtolower(DAYS_SK[$d])) . ' otvárame o ' . $n['open']];
        }
    }
    return ['open' => false, 'text' => 'Zatvorené', 'sub' => ''];
}

/** Otváracie hodiny: zoskupené dni (Pondelok – Štvrtok …) a stav práve teraz */
function hours_card(): void {
    $today = (int)date('N');
    $groups = [];
    foreach (opening_hours() as $h) {
        $key = $h['closed'] ? 'closed' : $h['open'] . '–' . $h['close'] . '|' . $h['break_start'] . '–' . $h['break_end'];
        $last = count($groups) - 1;
        if ($last >= 0 && $groups[$last]['key'] === $key) { $groups[$last]['to'] = (int)$h['weekday']; $groups[$last]['days'][] = (int)$h['weekday']; }
        else $groups[] = ['key' => $key, 'from' => (int)$h['weekday'], 'to' => (int)$h['weekday'], 'days' => [(int)$h['weekday']], 'h' => $h];
    }
    ?>
  <div class="card-hours">
    <h3>Otváracie hodiny</h3>
    <ul class="hours-list">
      <?php foreach ($groups as $g): $label = $g['from'] === $g['to'] ? DAYS_SK[$g['from']] : DAYS_SK[$g['from']] . ' – ' . DAYS_SK[$g['to']]; ?>
        <li class="<?= in_array($today, $g['days'], true) ? 'is-today' : '' ?> <?= $g['h']['closed'] ? 'is-off' : '' ?>">
          <span class="hl-day"><?= e($label) ?><?php if (in_array($today, $g['days'], true)): ?><em>dnes</em><?php endif; ?></span>
          <b class="hl-time"><?= $g['h']['closed'] ? 'Zatvorené' : e($g['h']['open'] . ' – ' . $g['h']['close']) ?><?php if (!$g['h']['closed'] && $g['h']['break_start']): ?><small>prestávka <?= e($g['h']['break_start'] . ' – ' . $g['h']['break_end']) ?></small><?php endif; ?></b>
        </li>
      <?php endforeach; ?>
    </ul>
    <p class="note">V inom čase len po dohode. Termín si môžete rezervovať online kedykoľvek.</p>
  </div>
<?php }

function map_embed(): void {
    $q = urlencode(setting('address') . ', ' . setting('zip') . ' ' . setting('city') . ', Slovensko'); ?>
  <div class="map">
    <iframe title="Mapa – Kaderníctvo Košútka" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
      src="https://www.google.com/maps?q=<?= $q ?>&output=embed&hl=sk"></iframe>
    <a class="btn btn-dark map-btn" target="_blank" rel="noopener" href="https://www.google.com/maps/dir/?api=1&destination=<?= $q ?>">Navigovať</a>
  </div>
<?php }

/** Cenové lístky: tri odtrhávacie lístky (Dámske / Pánske / Detské) */
function tickets(array $groups, bool $descriptions = false, int $limit = 0): void {
    $n = 0; ?>
  <div class="ticket-grid">
  <?php foreach (CATEGORIES as $k => $label): if (empty($groups[$k])) continue; $n++;
      $list = $limit ? array_slice($groups[$k], 0, $limit) : $groups[$k]; ?>
    <article class="ticket" data-aos="fade-up" data-aos-delay="<?= ($n - 1) * 110 ?>">
      <header class="ticket-head"><small>Cenník · <?= sprintf('%02d', $n) ?></small><h3><?= e($label) ?></h3></header>
      <ul class="ticket-list">
        <?php foreach ($list as $s):
            $isLink = $s['bookable'];
            $tag = $isLink ? 'a' : 'div';
            $href = $isLink ? ' href="' . e(url('rezervacia?sluzba=' . $s['id'])) . '"' : ''; ?>
          <li><<?= $tag ?> class="t-row"<?= $href ?>>
            <span class="t-name"><?= e($s['name']) ?><small><?= e(duration_label((int)$s['duration'])) ?><?= $s['price_note'] ? ' · ' . e($s['price_note']) : '' ?></small><?php if ($descriptions): ?><p><?= e($s['description']) ?></p><?php endif; ?></span>
            <i class="t-dots" aria-hidden="true"></i>
            <b class="t-price"><?= e(price_label($s)) ?></b>
          </<?= $tag ?>></li>
        <?php endforeach; ?>
      </ul>
      <div class="ticket-stub"><span class="barcode" aria-hidden="true"></span><a href="<?= url('rezervacia') ?>" class="btn btn-sm">Rezervovať</a></div>
    </article>
  <?php endforeach; ?>
  </div>
<?php }

/** Veľké riadky služieb (podstránka Služby) */
function service_rows(array $list): void { ?>
  <div class="rows">
    <?php foreach ($list as $s):
        $tag = $s['bookable'] ? 'a' : 'div';
        $href = $s['bookable'] ? ' href="' . e(url('rezervacia?sluzba=' . $s['id'])) . '"' : ''; ?>
      <<?= $tag ?> class="row-svc"<?= $href ?> data-aos="fade-up" data-name="<?= e(mb_strtolower($s['name'] . ' ' . $s['description'])) ?>">
        <div class="r-name">
          <h3><?= e($s['name']) ?></h3>
          <p><?= e($s['description']) ?></p>
          <?php if ($s['price_note']): ?><small><?= e($s['price_note']) ?></small><?php endif; ?>
        </div>
        <span class="r-dur"><?= e(duration_label((int)$s['duration'])) ?></span>
        <span class="r-price<?= (float)$s['price'] <= 0 ? ' is-text' : '' ?>"><?= e(price_label($s)) ?></span>
      </<?= $tag ?>>
    <?php endforeach; ?>
  </div>
<?php }

/** Galéria – definícia fotiek (súbory v assets/img/gallery) */
function gallery_items(): array {
    $m = ['Pánsky strih', 'Detský strih', 'Strih s vyholením', 'Moderný pánsky strih', 'Skin fade', 'Strih s dizajnom', 'Pánsky strih s ofinou', 'Strih strojčekom'];
    $w = ['Pletený spoločenský účes', 'Poloupnutý účes s vlnami', 'Svadobný účes', 'Elegantný drdol', 'Uvoľnený drdol', 'Spoločenský účes s kvetmi', 'Kučery a objem', 'Dlhé vlasy – blond'];
    $out = [];
    foreach ($w as $i => $c) $out[] = ['cat' => 'damske', 'file' => 'w' . ($i + 1), 'alt' => $c . ' – Kaderníctvo Košútka'];
    foreach ($m as $i => $c) $out[] = ['cat' => 'panske', 'file' => 'm' . ($i + 1), 'alt' => $c . ' – Kaderníctvo Košútka'];
    return $out;
}

/** Logo Google „G“ (oficiálne farby) */
function google_g(int $size = 22): string {
    return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 48 48" aria-hidden="true" focusable="false">'
        . '<path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>'
        . '<path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>'
        . '<path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>'
        . '<path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>';
}

function stars_html(int $n, int $size = 20): string {
    $n = max(0, min(5, $n)); $out = '<span class="stars" role="img" aria-label="' . $n . ' z 5 hviezdičiek">';
    for ($i = 1; $i <= 5; $i++) {
        $out .= '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" class="' . ($i <= $n ? 'on' : 'off') . '" aria-hidden="true"><path d="M12 2.4l2.9 6.2 6.8.8-5 4.7 1.3 6.7L12 17.4 6 20.8l1.3-6.7-5-4.7 6.8-.8z"/></svg>';
    }
    return $out . '</span>';
}

/** Slider recenzií z Google (data/ administrácia → Recenzie) */
function reviews_slider(): void {
    $rev = reviews_all();
    if (!$rev) return; ?>
  <section class="section rev-sec" id="recenzie">
    <div class="container">
      <div class="rev-head" data-aos="fade-up">
        <div>
          <span class="kicker">Recenzie</span>
          <h2>Čo hovoria <mark>zákazníci</mark></h2>
          <p class="rev-badge"><?= google_g(24) ?> <span>Recenzie z Google</span></p>
        </div>
        <div class="rev-nav" aria-label="Posúvanie recenzií">
          <button type="button" class="rev-prev" aria-label="Predchádzajúce recenzie"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M15 5l-7 7 7 7"/></svg></button>
          <button type="button" class="rev-next" aria-label="Ďalšie recenzie"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5l7 7-7 7"/></svg></button>
        </div>
      </div>
      <div class="rev-track" tabindex="0" role="region" aria-label="Recenzie zákazníkov" data-aos="fade-up" data-aos-delay="100">
        <?php foreach ($rev as $r):
            $parts = preg_split('/\s+/u', trim($r['name']));
            $ini = mb_strtoupper(mb_substr($parts[0] ?? '', 0, 1) . (count($parts) > 1 ? mb_substr(end($parts), 0, 1) : '')); ?>
          <figure class="rev-card">
            <div class="rc-top"><span class="rc-g" title="Recenzia z Google"><?= google_g(22) ?></span><?= stars_html((int)$r['rating'], 20) ?></div>
            <blockquote><?= nl2br(e($r['text'])) ?></blockquote>
            <figcaption class="rc-by"><span class="rc-av" aria-hidden="true"><?= e($ini) ?></span><span><b><?= e($r['name']) ?></b><small><?= e($r['when']) ?> · Google</small></span></figcaption>
          </figure>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php }
