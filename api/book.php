<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['ok' => false, 'error' => 'Neplatná požiadavka.'], 405);
if (!csrf_check()) json_out(['ok' => false, 'error' => 'Platnosť stránky vypršala. Obnovte ju prosím a skúste znova.'], 419);
// honeypot + časová pasca proti robotom
if (!empty($_POST['hp_ref_x9'])) json_out(['ok' => true, 'token' => str_repeat('0', 32)]);
if (empty($_POST['consent'])) json_out(['ok' => false, 'error' => 'Pre odoslanie je potrebný súhlas so spracovaním údajov.'], 422);

$res = reservation_create($_POST);
if (!$res['ok']) json_out($res, 422);

$r = $res['reservation'];
send_reservation_mail($r, 'received');
notify_admin_new($r);
json_out(['ok' => true, 'token' => $r['token'], 'status' => $r['status']]);
