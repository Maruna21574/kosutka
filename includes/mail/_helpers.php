<?php
function mail_btn(string $href, string $label, string $style = 'primary'): string {
    $bg = $style === 'primary' ? '#0d0d0d' : '#ffffff'; $fg = $style === 'primary' ? '#FFC81F' : '#0d0d0d';
    return '<table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin:6px 8px 6px 0;display:inline-block"><tr><td style="background:' . $bg . ';border:2px solid #0d0d0d;border-radius:999px">'
        . '<a href="' . e($href) . '" style="display:inline-block;padding:13px 26px;font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:700;color:' . $fg . ';text-decoration:none;letter-spacing:1.4px;text-transform:uppercase">' . e($label) . '</a></td></tr></table>';
}
function mail_details(array $r): string {
    $rows = [
        'Služba' => $r['service_name'],
        'Termín' => date_sk($r['start_dt']),
        'Trvanie' => duration_label((int)$r['duration']),
        'Cena' => (float)$r['price'] > 0 ? money($r['price']) : 'podľa dohody',
        'Meno' => $r['name'],
    ];
    $h = '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:22px 0;border:1px solid #e3dfd4;border-radius:10px;overflow:hidden">';
    $i = 0;
    foreach ($rows as $k => $v) {
        $bg = $i++ % 2 ? '#fff8e0' : '#fffdf4';
        $h .= '<tr><td style="padding:11px 16px;background:' . $bg . ';font:13px Arial,sans-serif;color:#6b6b6b;width:32%;text-transform:uppercase;letter-spacing:.6px">' . e($k) . '</td>'
            . '<td style="padding:11px 16px;background:' . $bg . ';font:bold 15px Arial,sans-serif;color:#0d0d0d">' . e($v) . '</td></tr>';
    }
    return $h . '</table>';
}
