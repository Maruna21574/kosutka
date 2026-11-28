<?php $subject = 'Správa z webu od ' . $d['name'];
$preheader = mb_substr($d['message'], 0, 90); ?>
<h1 style="margin:0 0 14px;font:800 28px 'Arial Black',Arial,sans-serif;letter-spacing:-1px;line-height:1.1">Nová správa z webu</h1>
<p style="margin:0 0 4px"><strong>Meno:</strong> <?= e($d['name']) ?><br>
<strong>E-mail:</strong> <a href="mailto:<?= e($d['email']) ?>" style="color:#0d0d0d"><?= e($d['email']) ?></a><br>
<?php if (!empty($d['tel'])): ?><strong>Telefón:</strong> <?= e($d['tel']) ?><br><?php endif; ?></p>
<div style="margin:16px 0;padding:16px 18px;background:#fff8e0;border-left:5px solid #FFC81F;border-radius:6px;white-space:pre-wrap"><?= e($d['message']) ?></div>
<p style="color:#6b6b6b;font-size:13px">Na správu môžete odpovedať priamo na tento e-mail.</p>
