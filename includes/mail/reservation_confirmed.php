<?php $r = $d['r'];
$subject = 'Termín potvrdený – ' . date_sk($r['start_dt']);
$preheader = 'Vaša rezervácia v Kaderníctve Košútka je potvrdená.'; ?>
<h1 style="margin:0 0 14px;font:800 30px 'Arial Black',Arial,sans-serif;letter-spacing:-1px;line-height:1.1">Termín je potvrdený ✔</h1>
<p style="margin:0 0 6px">Dobrá správa, <?= e(explode(' ', trim($r['name']))[0]) ?>! Vašu rezerváciu sme potvrdili. Čakáme na vás:</p>
<?= mail_details($r) ?>
<p style="margin:0 0 6px"><strong>Kde nás nájdete:</strong><br><?= e($d['address']) ?></p>
<p style="margin:12px 0 6px;color:#6b6b6b;font-size:14px">Ak by ste nemohli prísť, dajte nám prosím vedieť čo najskôr, uvoľnený termín potešíme niekoho iného.</p>
<?= mail_btn($d['cal_url'], 'Pridať do kalendára') ?>
<?= mail_btn($d['manage_url'], 'Zrušiť rezerváciu', 'secondary') ?>
