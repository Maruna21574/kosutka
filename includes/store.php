<?php
declare(strict_types=1);

/**
 * Úložisko dát v jednom súbore data/data.json (bez databázy).
 * - zápis je pod zámkom (flock) a atómový (dočasný súbor + premenovanie), takže pri súčasných rezerváciách sa nič nestratí
 * - raz denne sa automaticky robí záloha do data/backup/ (uchováva sa posledných 14)
 * - súbor je čitateľný aj upraviteľný ručne (formátovaný JSON)
 */

/* ============================== Jadro ============================== */

/** Skutočné Google recenzie (ďalšie sa pridávajú v administrácii → Recenzie) */
function store_seed_reviews(): array {
    return [
        ['id' => 1, 'name' => 'Jennifer Bodenekova', 'rating' => 5, 'when' => 'pred mesiacom', 'visible' => 1,
         'text' => 'veľmi milá, príjemná a komunikatívna. Vypočula si moje predstavy a výsledok bol presne taký, aký som si želala. Vidno, že svoju prácu robí s láskou a precíznosťou. Určite odporúčam a rada sa k nej opäť vrátim! ❤️✨'],
        ['id' => 2, 'name' => 'Šejla Gerliciová', 'rating' => 5, 'when' => 'pred 5 mesiacmi', 'visible' => 1,
         'text' => 'V salóne som strávila takmer 7 hodín a počas celej návštevy som sa cítila veľmi príjemne. Oceňujem profesionálny prístup, šikovnosť a najmä skvelú spoluprácu …'],
        ['id' => 3, 'name' => 'Maroš Struhár', 'rating' => 5, 'when' => 'pred rokom', 'visible' => 1,
         'text' => 'Odporúčam Kaderníctvo Milady 10 z 10'],
    ];
}

function store_seed(): array {
    $hours = [];
    foreach ([[1,0,'09:00','17:00'],[2,0,'09:00','17:00'],[3,0,'09:00','17:00'],[4,0,'09:00','17:00'],[5,0,'09:00','16:00'],[6,0,'09:00','17:00'],[7,0,'09:00','17:00']] as $r) {
        $hours[] = ['weekday' => $r[0], 'closed' => $r[1], 'open' => $r[2], 'close' => $r[3], 'break_start' => '', 'break_end' => ''];
    }
    // Služby a ceny – PREDVOLENÉ, upraviť v administrácii
    $rows = [
        ['damske','Dámsky strih','Konzultácia, umytie, strih a vyfúkanie podľa tvaru tváre a typu vlasov.',20,0,'',60,1],
        ['damske','Fúkaná / styling','Umytie a vyfúkanie alebo vyžehlenie – hladko, objemne alebo do vĺn.',14,0,'',40,1],
        ['damske','Farbenie odrastu','Prefarbenie odrastu s profesionálnou farbou a ošetrením.',35,1,'',90,1],
        ['damske','Farbenie celých vlasov','Zmena farby alebo osvieženie odtieňa po celej dĺžke.',48,1,'Cena podľa dĺžky a hustoty vlasov',120,1],
        ['damske','Melír / Balayage','Jemné prelivy a svetlejšie pramene pre prirodzený efekt.',70,1,'Cena podľa dĺžky a hustoty vlasov',150,1],
        ['damske','Spoločenský účes','Vlnky, vrkoče či elegantný drdol na ples, stužkovú alebo svadbu.',40,1,'',75,1],
        ['damske','Regeneračná kúra','Hĺbková regenerácia a ošetrenie poškodených vlasov.',22,0,'',45,1],
        ['damske','Predlžovanie vlasov','Konzultácia a cenová ponuka podľa množstva a typu vlasov.',0,0,'Cena na konzultácii',60,0],
        ['panske','Pánsky strih','Klasický strih nožnicami a strojčekom, umytie a úprava.',13,0,'',30,1],
        ['panske','Skin fade / Fade','Plynulý prechod do kože, presné kontúry a styling.',16,0,'',45,1],
        ['panske','Strih + brada','Pánsky strih a úprava brady v jednom termíne.',20,0,'',50,1],
        ['panske','Úprava brady','Zastrihnutie, tvarovanie kontúr a ošetrenie brady.',8,0,'',20,1],
        ['panske','Strih strojčekom','Rýchly strih na jednu dĺžku.',9,0,'',20,1],
        ['detske','Detský strih (do 12 rokov)','Trpezlivý prístup a strih, s ktorým budú spokojní malí aj veľkí.',10,0,'',30,1],
    ];
    $services = []; $i = 0;
    foreach ($rows as $r) {
        $i++;
        $services[] = ['id' => $i, 'category' => $r[0], 'name' => $r[1], 'description' => $r[2], 'price' => $r[3], 'price_from' => $r[4],
                       'price_note' => $r[5], 'duration' => $r[6], 'bookable' => $r[7], 'active' => 1, 'sort' => $i];
    }
    return [
        'version' => 1,
        'seq' => ['services' => $i, 'closures' => 0, 'reservations' => 0, 'users' => 0, 'reviews' => 3],
        'settings' => [
            'salon_name' => 'Kaderníctvo Košútka', 'phone' => '0907 700 646', 'email' => 'rezervacie@kosutka.sk',
            'address' => 'Hodžova 3 – Košúty 1', 'city' => 'Martin', 'zip' => '036 01',
            'instagram' => 'https://www.instagram.com/kadernictvokosutka/', 'facebook' => 'https://www.facebook.com/KadernictvoKosutka/',
            'admin_email' => MAIL_ADMIN_DEFAULT, 'auto_confirm' => '0', 'slot_step' => '30', 'min_notice_hours' => '3',
            'max_days_ahead' => '60', 'capacity' => '1', 'cancel_hours' => '12',
        ],
        'services' => $services,
        'hours' => $hours,
        'closures' => [],
        'reservations' => [],
        'users' => [],
        'reviews' => store_seed_reviews(),
    ];
}

function store_load(): array {
    $raw = @file_get_contents(DATA_FILE);
    if (is_string($raw) && str_starts_with($raw, '<?php')) $raw = (string)substr($raw, (int)strpos($raw, "
") + 1);   // odstráni zámku
    $d = is_string($raw) ? json_decode($raw, true) : null;
    if (!is_array($d)) throw new RuntimeException('Súbor data/data.json.php je poškodený. Obnovte ho zo zálohy v data/backup/.');
    return $d;
}

function store_write(array $d): void {
    if (!is_dir(DATA_DIR)) @mkdir(DATA_DIR, 0755, true);
    // denná záloha (pred prvým zápisom v daný deň)
    if (is_file(DATA_FILE)) {
        $bdir = DATA_DIR . '/backup';
        if (!is_dir($bdir)) @mkdir($bdir, 0755, true);
        $b = $bdir . '/data-' . date('Y-m-d') . '.json.php';
        if (!is_file($b)) {
            @copy(DATA_FILE, $b);
            $all = glob($bdir . '/data-*.json.php') ?: []; sort($all);
            foreach (array_slice($all, 0, max(0, count($all) - 14)) as $old) @unlink($old);
        }
    }
    $json = DATA_GUARD . json_encode($d, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    $tmp = DATA_DIR . '/data.tmp.' . bin2hex(random_bytes(4)) . '.php';
    if (file_put_contents($tmp, $json, LOCK_EX) === false) throw new RuntimeException('Nepodarilo sa zapísať dáta (skontrolujte práva priečinka data/).');
    if (!@rename($tmp, DATA_FILE)) { // záložný postup (niektoré systémy neprepíšu existujúci súbor)
        $ok = @copy($tmp, DATA_FILE); @unlink($tmp);
        if (!$ok) throw new RuntimeException('Nepodarilo sa uložiť data/data.json.');
    }
}

/** Načíta dáta (v rámci jednej požiadavky sa čítajú iba raz). Pri prvom spustení vytvorí súbor so základnými údajmi. */
function store(): array {
    if (!isset($GLOBALS['__store'])) {
        if (!is_file(DATA_FILE)) store_update(function (array &$d) {});
        else {
            $GLOBALS['__store'] = store_load();
            if (!array_key_exists('reviews', $GLOBALS['__store'])) {   // staršie dáta bez recenzií: doplní sa základ
                store_update(function (array &$d) { if (!isset($d['reviews'])) { $d['reviews'] = store_seed_reviews(); $d['seq']['reviews'] = 3; } });
            }
        }
    }
    return $GLOBALS['__store'];
}

/**
 * Bezpečná zmena dát: zamkne súbor, načíta čerstvé dáta, zavolá $fn(&$data) a uloží.
 * Návratová hodnota $fn sa vráti volajúcemu.
 */
function store_update(callable $fn) {
    if (!is_dir(DATA_DIR)) @mkdir(DATA_DIR, 0755, true);
    $lock = @fopen(DATA_DIR . '/.lock', 'c');
    if (!$lock) throw new RuntimeException('Nepodarilo sa otvoriť zámok (skontrolujte práva priečinka data/).');
    flock($lock, LOCK_EX);
    try {
        $d = is_file(DATA_FILE) ? store_load() : store_seed();
        $before = json_encode($d);
        $result = $fn($d);
        if (!is_file(DATA_FILE) || json_encode($d) !== $before) store_write($d);
        $GLOBALS['__store'] = $d;
        return $result;
    } finally {
        flock($lock, LOCK_UN);
        fclose($lock);
    }
}

function next_id(array &$d, string $table): int {
    $d['seq'][$table] = (int)($d['seq'][$table] ?? 0) + 1;
    return $d['seq'][$table];
}

/* ============================== Nastavenia ============================== */

function settings(): array { return store()['settings']; }
function setting(string $k, string $default = ''): string { $v = settings()[$k] ?? null; return $v === null ? $default : (string)$v; }
function set_settings(array $kv): void {
    store_update(function (array &$d) use ($kv) { foreach ($kv as $k => $v) $d['settings'][$k] = (string)$v; });
}
function set_setting(string $k, string $v): void { set_settings([$k => $v]); }
function tel_href(): string { return 'tel:+421' . ltrim(preg_replace('/\D/', '', setting('phone', '0907700646')), '0'); }

/* ============================== Otváracie hodiny a voľno ============================== */

function opening_hours(): array {
    $h = store()['hours'];
    usort($h, fn($a, $b) => $a['weekday'] <=> $b['weekday']);
    return $h;
}
function hours_save(array $rows): void {   // $rows: weekday => [closed, open, close, break_start, break_end]
    store_update(function (array &$d) use ($rows) {
        foreach ($d['hours'] as &$h) if (isset($rows[$h['weekday']])) $h = ['weekday' => $h['weekday']] + $rows[$h['weekday']];
    });
}
function closure_for_date(string $date, ?array $S = null): ?string {
    foreach (($S ?? store())['closures'] as $c) if ($date >= $c['date_from'] && $date <= $c['date_to']) return $c['reason'] !== '' ? $c['reason'] : 'Zatvorené';
    return null;
}
function closures_upcoming(): array {
    $today = date('Y-m-d');
    $c = array_values(array_filter(store()['closures'], fn($x) => $x['date_to'] >= $today));
    usort($c, fn($a, $b) => strcmp($a['date_from'], $b['date_from']));
    return $c;
}
/** Pridá voľno; vráti počet už existujúcich aktívnych rezervácií v danom období. */
function closure_add(string $from, string $to, string $reason): int {
    return store_update(function (array &$d) use ($from, $to, $reason) {
        $d['closures'][] = ['id' => next_id($d, 'closures'), 'date_from' => $from, 'date_to' => $to, 'reason' => $reason];
        $n = 0;
        foreach ($d['reservations'] as $r) {
            $day = substr($r['start_dt'], 0, 10);
            if ($day >= $from && $day <= $to && in_array($r['status'], ['pending', 'confirmed'], true)) $n++;
        }
        return $n;
    });
}
function closure_del(int $id): void {
    store_update(function (array &$d) use ($id) { $d['closures'] = array_values(array_filter($d['closures'], fn($c) => (int)$c['id'] !== $id)); });
}

/* ============================== Služby ============================== */

function services_all(): array {   // aj skryté, zoradené podľa kategórie a poradia
    $s = store()['services'];
    $order = array_flip(array_keys(CATEGORIES));
    usort($s, fn($a, $b) => [$order[$a['category']] ?? 9, $a['sort'], $a['id']] <=> [$order[$b['category']] ?? 9, $b['sort'], $b['id']]);
    return $s;
}
function service_save(int $id, array $v): void {
    store_update(function (array &$d) use ($id, $v) {
        if ($id) {
            foreach ($d['services'] as &$s) if ((int)$s['id'] === $id) { $s = ['id' => $id] + $v; break; }
        } else {
            if (empty($v['sort'])) { $max = 0; foreach ($d['services'] as $s) $max = max($max, (int)$s['sort']); $v['sort'] = $max + 1; }
            $d['services'][] = ['id' => next_id($d, 'services')] + $v;
        }
    });
}
/** Vráti 'hidden' (má rezervácie, len sa skryje) alebo 'deleted'. */
function service_delete(int $id): string {
    return store_update(function (array &$d) use ($id) {
        foreach ($d['reservations'] as $r) if ((int)$r['service_id'] === $id) {
            foreach ($d['services'] as &$s) if ((int)$s['id'] === $id) $s['active'] = 0;
            return 'hidden';
        }
        $d['services'] = array_values(array_filter($d['services'], fn($s) => (int)$s['id'] !== $id));
        return 'deleted';
    });
}

/* ============================== Rezervácie ============================== */

function reservations_all(?array $S = null): array { return ($S ?? store())['reservations']; }
function reservation_get(int $id): ?array {
    foreach (store()['reservations'] as $r) if ((int)$r['id'] === $id) return $r;
    return null;
}
function reservation_by_token(string $token): ?array {
    if (!preg_match('/^[a-f0-9]{32}$/', $token)) return null;
    foreach (store()['reservations'] as $r) if (hash_equals($r['token'], $token)) return $r;
    return null;
}
function reservation_update(int $id, array $fields): void {
    store_update(function (array &$d) use ($id, $fields) {
        foreach ($d['reservations'] as &$r) if ((int)$r['id'] === $id) { $r = $fields + $r; break; }
    });
}
function reservation_delete(int $id): void {
    store_update(function (array &$d) use ($id) { $d['reservations'] = array_values(array_filter($d['reservations'], fn($r) => (int)$r['id'] !== $id)); });
}
/** Filtrovanie pre administráciu. $f: status, from, to, q, upcoming (bool) */
function reservations_query(array $f): array {
    $out = [];
    $q = isset($f['q']) ? mb_strtolower($f['q']) : '';
    foreach (store()['reservations'] as $r) {
        $day = substr($r['start_dt'], 0, 10);
        if (!empty($f['status']) && $r['status'] !== $f['status']) continue;
        if (!empty($f['from']) && $day < $f['from']) continue;
        if (!empty($f['to']) && $day > $f['to']) continue;
        if (!empty($f['upcoming']) && $day < date('Y-m-d')) continue;
        if ($q !== '' && mb_strpos(mb_strtolower($r['name'] . ' ' . $r['phone'] . ' ' . $r['email']), $q) === false) continue;
        $out[] = $r;
    }
    usort($out, fn($a, $b) => !empty($f['upcoming']) ? strcmp($a['start_dt'], $b['start_dt']) : strcmp($b['start_dt'], $a['start_dt']));
    return array_slice($out, 0, 300);
}
function reservations_pending_count(): int {
    $now = date('Y-m-d H:i:s'); $n = 0;
    foreach (store()['reservations'] as $r) if ($r['status'] === 'pending' && $r['start_dt'] >= $now) $n++;
    return $n;
}
function reservations_purge_before(string $dt): void {
    store_update(function (array &$d) use ($dt) { $d['reservations'] = array_values(array_filter($d['reservations'], fn($r) => $r['start_dt'] >= $dt)); });
}

/* ============================== Používatelia (admin) ============================== */

function users_count(): int { return count(store()['users']); }
function user_by_name(string $name): ?array {
    foreach (store()['users'] as $u) if (strcasecmp($u['username'], $name) === 0) return $u;
    return null;
}
function user_by_id(int $id): ?array {
    foreach (store()['users'] as $u) if ((int)$u['id'] === $id) return $u;
    return null;
}
function user_create(string $name, string $password): int {
    return store_update(function (array &$d) use ($name, $password) {
        $id = next_id($d, 'users');
        $d['users'][] = ['id' => $id, 'username' => $name, 'password_hash' => password_hash($password, PASSWORD_DEFAULT)];
        return $id;
    });
}
function user_set_password(int $id, string $password): void {
    store_update(function (array &$d) use ($id, $password) {
        foreach ($d['users'] as &$u) if ((int)$u['id'] === $id) $u['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
    });
}

/* ============================== Recenzie ============================== */

function reviews_all(bool $onlyVisible = true): array {
    $r = store()['reviews'] ?? [];
    if ($onlyVisible) $r = array_values(array_filter($r, fn($x) => !empty($x['visible'])));
    usort($r, fn($a, $b) => (int)$a['id'] <=> (int)$b['id']);
    return $r;
}
function review_save(int $id, array $v): void {
    store_update(function (array &$d) use ($id, $v) {
        $d['reviews'] ??= [];
        if ($id) { foreach ($d['reviews'] as &$r) if ((int)$r['id'] === $id) { $r = ['id' => $id] + $v; break; } }
        else $d['reviews'][] = ['id' => next_id($d, 'reviews')] + $v;
    });
}
function review_delete(int $id): void {
    store_update(function (array &$d) use ($id) { $d['reviews'] = array_values(array_filter($d['reviews'] ?? [], fn($r) => (int)$r['id'] !== $id)); });
}
