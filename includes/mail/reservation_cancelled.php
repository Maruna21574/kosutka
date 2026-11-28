<?php $r = $d['r'];
$subject = 'Rezervácia zrušená – ' . date('j.n.Y H:i', strtotime($r['start_dt']));
$preheader = 'Vaša rezervácia bola zrušená.'; ?>
<h1 style="margin:0 0 14px;font:800 30px 'Arial Black',Arial,sans-serif;letter-spacing:-1px;line-height:1.1">Rezervácia zrušená</h1>
<p style="margin:0 0 6px">Dobrý deň, <?= e(explode(' ', trim($r['name']))[0]) ?>. Nasledujúca rezervácia bola zrušená:</p>
<?= mail_details($r) ?>
<p style="margin:0 0 10px">Ak ide o omyl alebo si chcete vybrať nový termín, objednajte sa znova:</p>
<?= mail_btn($d['site'] . 'rezervacia', 'Nová rezervácia') ?>
