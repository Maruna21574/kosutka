<?php
declare(strict_types=1);

function service_get(int $id, bool $onlyBookable = true): ?array {
    foreach (store()['services'] as $s) {
        if ((int)$s['id'] === $id && $s['active'] && (!$onlyBookable || $s['bookable'])) return $s;
    }
    return null;
}

function services_grouped(bool $onlyBookable = false): array {
    $out = ['damske' => [], 'panske' => [], 'detske' => []];
    foreach (services_all() as $s) {
        if (!$s['active'] || ($onlyBookable && !$s['bookable'])) continue;
        $out[$s['category']][] = $s;
    }
    return $out;
}

function price_label(array $s): string {
    if ((float)$s['price'] <= 0) return $s['price_note'] ?: 'Na dohodu';
    return ($s['price_from'] ? 'od ' : '') . money($s['price']);
}

function to_min(string $hhmm): int { [$h, $m] = array_map('intval', explode(':', $hhmm . ':0')); return $h * 60 + $m; }
function from_min(int $m): string { return sprintf('%02d:%02d', intdiv($m, 60), $m % 60); }

function is_closed_day(string $date): ?string { return closure_for_date($date); }

/**
 * Zoznam voľných začiatkov (HH:MM) pre daný deň a dĺžku služby.
 * $S = dáta (pri zápise rezervácie sa odovzdávajú čerstvé dáta pod zámkom).
 */
function free_slots(string $date, int $duration, ?array $S = null): array {
    $S ??= store();
    $ts = strtotime($date . ' 00:00:00');
    if (!$ts) return [];
    $today = date('Y-m-d');
    $maxDays = (int)setting('max_days_ahead', '60');
    if ($date < $today || $date > date('Y-m-d', strtotime("+{$maxDays} days"))) return [];
    if (closure_for_date($date, $S)) return [];

    $h = null;
    foreach ($S['hours'] as $row) if ((int)$row['weekday'] === (int)date('N', $ts)) $h = $row;
    if (!$h || $h['closed']) return [];

    $open = to_min($h['open']); $close = to_min($h['close']);
    $bs = $h['break_start'] ? to_min($h['break_start']) : null;
    $be = $h['break_end'] ? to_min($h['break_end']) : null;
    $step = max(10, (int)setting('slot_step', '30'));
    $capacity = max(1, (int)setting('capacity', '1'));
    $earliest = time() + (int)setting('min_notice_hours', '3') * 3600;

    $busy = [];
    foreach ($S['reservations'] as $row) {
        if (!in_array($row['status'], ['pending', 'confirmed'], true)) continue;
        if ($row['start_dt'] < $date . ' 23:59:59' && $row['end_dt'] > $date . ' 00:00:00') {
            $busy[] = [(strtotime($row['start_dt']) - $ts) / 60, (strtotime($row['end_dt']) - $ts) / 60];
        }
    }

    $slots = [];
    for ($t = $open; $t + $duration <= $close; $t += $step) {
        $end = $t + $duration;
        if ($bs !== null && $be !== null && $t < $be && $end > $bs) continue;
        if ($ts + $t * 60 < $earliest) continue;
        $n = 0;
        foreach ($busy as [$bsx, $bex]) if ($t < $bex && $end > $bsx) $n++;
        if ($n >= $capacity) continue;
        $slots[] = from_min($t);
    }
    return $slots;
}

/** Dni v mesiaci (YYYY-MM), ktoré majú aspoň jeden voľný termín. */
function available_days(string $month, int $duration): array {
    $first = strtotime($month . '-01');
    if (!$first) return [];
    $days = (int)date('t', $first);
    $out = [];
    for ($d = 1; $d <= $days; $d++) {
        $date = date('Y-m-', $first) . sprintf('%02d', $d);
        if (free_slots($date, $duration)) $out[] = $date;
    }
    return $out;
}

/**
 * Vytvorí rezerváciu. Vracia ['ok'=>true,'reservation'=>[...]] alebo ['ok'=>false,'error'=>'...'].
 * Dostupnosť sa overuje pod zámkom súboru, takže dvaja ľudia nezaberú ten istý termín.
 */
function reservation_create(array $in, string $source = 'web', bool $skipChecks = false): array {
    $svc = service_get((int)($in['service_id'] ?? 0), !$skipChecks);
    if (!$svc) return ['ok' => false, 'error' => 'Vybraná služba nie je dostupná.'];

    $name  = trim((string)($in['name'] ?? ''));
    $phone = trim((string)($in['phone'] ?? ''));
    $email = trim((string)($in['email'] ?? ''));
    $note  = trim((string)($in['note'] ?? ''));
    $date  = (string)($in['date'] ?? '');
    $time  = (string)($in['time'] ?? '');

    if (mb_strlen($name) < 2 || mb_strlen($name) > 80) return ['ok' => false, 'error' => 'Zadajte prosím vaše meno.'];
    if (!preg_match('/^\+?[0-9 ()\/-]{9,20}$/', $phone)) return ['ok' => false, 'error' => 'Zadajte platné telefónne číslo.'];
    if (($source === 'web' || $email !== '') && (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120)) return ['ok' => false, 'error' => 'Zadajte platnú e-mailovú adresu.'];
    if (mb_strlen($note) > 500) $note = mb_substr($note, 0, 500);
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !preg_match('/^\d{2}:\d{2}$/', $time)) return ['ok' => false, 'error' => 'Vyberte termín.'];

    $dur = (int)$svc['duration'];
    $start = $date . ' ' . $time . ':00';
    $end = date('Y-m-d H:i:s', strtotime($start) + $dur * 60);
    $autoConfirm = setting('auto_confirm') === '1';

    try {
        return store_update(function (array &$d) use ($svc, $name, $phone, $email, $note, $date, $time, $dur, $start, $end, $source, $skipChecks, $in, $autoConfirm) {
            if (!$skipChecks) {
                if (!in_array($time, free_slots($date, $dur, $d), true)) {
                    return ['ok' => false, 'error' => 'Tento termín už bohužiaľ nie je voľný. Vyberte prosím iný.'];
                }
                $since = date('Y-m-d H:i:s', time() - 3600); $n = 0;
                foreach ($d['reservations'] as $r) if ($r['ip'] === client_ip() && $r['created_at'] > $since && $r['source'] === 'web') $n++;
                if ($n >= 5) return ['ok' => false, 'error' => 'Príliš veľa pokusov. Skúste to neskôr alebo nám zavolajte.'];
            }
            $status = (!$skipChecks && $autoConfirm) || ($in['status'] ?? '') === 'confirmed' ? 'confirmed' : 'pending';
            $row = [
                'id' => next_id($d, 'reservations'), 'service_id' => (int)$svc['id'], 'service_name' => $svc['name'], 'duration' => $dur,
                'price' => $svc['price'], 'start_dt' => $start, 'end_dt' => $end, 'name' => $name, 'phone' => $phone, 'email' => $email,
                'note' => $note, 'status' => $status, 'token' => bin2hex(random_bytes(16)), 'source' => $source, 'ip' => client_ip(),
                'reminded' => 0, 'created_at' => date('Y-m-d H:i:s'),
            ];
            $d['reservations'][] = $row;
            return ['ok' => true, 'reservation' => $row];
        });
    } catch (Throwable $e) {
        if (DEBUG) throw $e;
        mail_log('STORE ERROR: ' . $e->getMessage());
        return ['ok' => false, 'error' => 'Rezerváciu sa nepodarilo uložiť. Skúste to prosím znova alebo nám zavolajte.'];
    }
}

function reservation_set_status(int $id, string $status, bool $notify = true): void {
    if (!isset(STATUSES[$status])) return;
    $r = reservation_get($id);
    if (!$r || $r['status'] === $status) return;
    reservation_update($id, ['status' => $status]);
    if (!$notify) return;
    $r['status'] = $status;
    if ($status === 'confirmed') send_reservation_mail($r, 'confirmed');
    if ($status === 'cancelled') send_reservation_mail($r, 'cancelled');
}

function google_calendar_link(array $r): string {
    $f = fn($d) => gmdate('Ymd\THis\Z', strtotime($d));
    return 'https://calendar.google.com/calendar/render?' . http_build_query([
        'action' => 'TEMPLATE',
        'text' => $r['service_name'] . ' – ' . setting('salon_name'),
        'dates' => $f($r['start_dt']) . '/' . $f($r['end_dt']),
        'location' => setting('address') . ', ' . setting('zip') . ' ' . setting('city'),
    ]);
}
