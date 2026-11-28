<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['ok' => false, 'error' => 'Neplatná požiadavka.'], 405);
if (!csrf_check()) json_out(['ok' => false, 'error' => 'Platnosť stránky vypršala. Obnovte ju prosím.'], 419);
if (!empty($_POST['hp_ref_x9'])) json_out(['ok' => true]);

// jednoduchý limit: max 3 správy za hodinu na reláciu
$_SESSION['contact_log'] = array_filter($_SESSION['contact_log'] ?? [], fn($t) => $t > time() - 3600);
if (count($_SESSION['contact_log']) >= 3) json_out(['ok' => false, 'error' => 'Príliš veľa správ. Skúste to neskôr alebo nám zavolajte.'], 429);

$name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? '');
$tel = trim($_POST['tel'] ?? ''); $msg = trim($_POST['message'] ?? '');
if (mb_strlen($name) < 2) json_out(['ok' => false, 'error' => 'Zadajte prosím meno.'], 422);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) json_out(['ok' => false, 'error' => 'Zadajte platný e-mail.'], 422);
if (mb_strlen($msg) < 5 || mb_strlen($msg) > 2000) json_out(['ok' => false, 'error' => 'Napíšte prosím správu.'], 422);
if (empty($_POST['consent'])) json_out(['ok' => false, 'error' => 'Je potrebný súhlas so spracovaním údajov.'], 422);

$ok = send_mail(setting('admin_email', MAIL_ADMIN_DEFAULT), 'contact_message',
    ['name' => mb_substr($name, 0, 80), 'email' => $email, 'tel' => mb_substr($tel, 0, 25), 'message' => $msg], $email);
if (!$ok) json_out(['ok' => false, 'error' => 'Správu sa nepodarilo odoslať. Zavolajte nám prosím.'], 500);
$_SESSION['contact_log'][] = time();
json_out(['ok' => true]);
