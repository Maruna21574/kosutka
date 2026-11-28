<?php $r = $d['r'];
$auto = $r['status'] === 'confirmed';
$subject = $auto ? 'Rezervácia potvrdená – ' . date('j.n. H:i', strtotime($r['start_dt'])) : 'Prijali sme vašu rezerváciu';
$preheader = $auto ? 'Tešíme sa na vás!' : 'Čoskoro sa vám ozveme s potvrdením.'; ?>
<h1 style="margin:0 0 14px;font:800 30px 'Arial Black',Arial,sans-serif;letter-spacing:-1px;line-height:1.1">Ďakujeme, <?= e(explode(' ', trim($r['name']))[0]) ?>!</h1>
<?php if ($auto): ?>
<p style="margin:0 0 6px">Vaša rezervácia je <strong>potvrdená</strong>. Tešíme sa na vás.</p>
<?php else: ?>
<p style="margin:0 0 6px">Vašu rezerváciu sme prijali. <strong>Termín vám potvrdíme</strong> e-mailom (zvyčajne do niekoľkých hodín v pracovnom čase).</p>
<?php endif; ?>
<?= mail_details($r) ?>
<?php if ($r['note']): ?><p style="margin:0 0 18px;color:#6b6b6b"><em>Vaša poznámka: <?= e($r['note']) ?></em></p><?php endif; ?>
<p style="margin:0 0 6px">Ak sa vám termín nehodí, môžete ho zrušiť alebo nám zavolať:</p>
<?= mail_btn($d['manage_url'], 'Spravovať rezerváciu', 'secondary') ?>
<?= mail_btn($d['cal_url'], 'Pridať do kalendára') ?>
