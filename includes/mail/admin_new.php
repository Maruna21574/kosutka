<?php $r = $d['r'];
$subject = 'Nová rezervácia: ' . $r['name'] . ' – ' . date('j.n. H:i', strtotime($r['start_dt']));
$preheader = $r['service_name']; ?>
<h1 style="margin:0 0 14px;font:800 28px 'Arial Black',Arial,sans-serif;letter-spacing:-1px;line-height:1.1">Nová rezervácia</h1>
<?= mail_details($r) ?>
<p style="margin:0 0 4px"><strong>Telefón:</strong> <a href="tel:<?= e($r['phone']) ?>" style="color:#0d0d0d"><?= e($r['phone']) ?></a><br>
<strong>E-mail:</strong> <a href="mailto:<?= e($r['email']) ?>" style="color:#0d0d0d"><?= e($r['email']) ?></a><br>
<strong>Stav:</strong> <?= e(STATUSES[$r['status']]) ?></p>
<?php if ($r['note']): ?><p style="margin:10px 0 0"><strong>Poznámka:</strong> <?= e($r['note']) ?></p><?php endif; ?>
<p style="margin:20px 0 0"><?= mail_btn($d['admin_url'], 'Otvoriť v administrácii') ?></p>
