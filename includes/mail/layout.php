<?php /** @var string $subject @var string $body @var string $preheader @var array $d */ ?>
<!doctype html>
<html lang="sk"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e($subject) ?></title></head>
<body style="margin:0;padding:0;background:#f2efe6">
<div style="display:none;max-height:0;overflow:hidden;opacity:0;color:#f2efe6"><?= e($preheader) ?></div>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f2efe6"><tr><td align="center" style="padding:28px 12px">
  <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="width:100%;max-width:600px;background:#ffffff;border:1px solid #e3dfd4;border-radius:14px;overflow:hidden">
    <tr><td align="center" style="background:#FFC81F;padding:30px 20px 26px">
      <img src="<?= e(abs_url('assets/img/logo.png')) ?>" width="104" height="104" alt="<?= e($d['salon']) ?>" style="display:block;border-radius:50%;border:3px solid #0d0d0d">
    </td></tr>
    <tr><td style="background:#0d0d0d;height:6px;line-height:6px;font-size:0">&nbsp;</td></tr>
    
    <tr><td style="padding:34px 34px 26px;font-family:Arial,Helvetica,sans-serif;font-size:16px;line-height:1.6;color:#1a1a1a">
      <?= $body ?>
    </td></tr>
    <tr><td style="background:#0d0d0d;padding:22px 34px;font-family:Arial,Helvetica,sans-serif;font-size:13px;line-height:1.6;color:#bdbdbd" align="center">
      <strong style="color:#FFC81F;letter-spacing:1px;text-transform:uppercase"><?= e($d['salon']) ?></strong><br>
      <?= e($d['address']) ?><br>
      <a href="tel:<?= e(preg_replace('/\s/', '', $d['phone'])) ?>" style="color:#ffffff;text-decoration:none"><?= e($d['phone']) ?></a>
      &nbsp;·&nbsp; <a href="<?= e($d['site']) ?>" style="color:#ffffff;text-decoration:none"><?= e(preg_replace('#^https?://#', '', rtrim($d['site'], '/'))) ?></a>
    </td></tr>
  </table>
</td></tr></table>
</body></html>
