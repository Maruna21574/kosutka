<?php
/**
 * Pripomienky rezervácií deň vopred.
 * Spúšťajte raz denne (napr. o 16:00) cez cron na hostingu:
 *   https://kosutka.sk/cron/reminders.php?token=TAJNY_KLUC     (cez URL cron / wget)
 *   alebo: php /cesta/k/webu/cron/reminders.php                (CLI)
 */
require_once __DIR__ . '/../includes/bootstrap.php';

if (PHP_SAPI !== 'cli' && !hash_equals(CRON_TOKEN, (string)($_GET['token'] ?? ''))) { http_response_code(403); exit('Forbidden'); }

$from = date('Y-m-d 00:00:00', strtotime('+1 day'));
$to   = date('Y-m-d 23:59:59', strtotime('+1 day'));
$n = 0;
foreach (reservations_all() as $r) {
    if ($r['status'] !== 'confirmed' || !empty($r['reminded']) || $r['email'] === '') continue;
    if ($r['start_dt'] < $from || $r['start_dt'] > $to) continue;
    send_reservation_mail($r, 'reminder');
    reservation_update((int)$r['id'], ['reminded' => 1]);
    $n++;
}
// údaje starších ako 12 mesiacov sa mažú (viď Ochrana údajov)
reservations_purge_before(date('Y-m-d H:i:s', strtotime('-12 months')));
echo "Odoslané pripomienky: $n\n";
