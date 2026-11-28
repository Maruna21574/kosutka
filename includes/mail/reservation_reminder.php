<?php $r = $d['r'];
$subject = 'Pripomienka: zajtra o ' . date('H:i', strtotime($r['start_dt'])) . ' – Kaderníctvo Košútka';
$preheader = 'Pripomíname váš zajtrajší termín.'; ?>
<h1 style="margin:0 0 14px;font:800 30px 'Arial Black',Arial,sans-serif;letter-spacing:-1px;line-height:1.1">Do zajtra!</h1>
<p style="margin:0 0 6px">Len krátka pripomienka vášho termínu:</p>
<?= mail_details($r) ?>
<p style="margin:0 0 10px;color:#6b6b6b;font-size:14px">Nemôžete prísť? Dajte nám vedieť, nech termín uvoľníme.</p>
<?= mail_btn($d['manage_url'], 'Zrušiť rezerváciu', 'secondary') ?>
