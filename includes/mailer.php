<?php
declare(strict_types=1);

/**
 * Odosielanie HTML e-mailov. Šablóny sú v includes/mail/*.php, obal v includes/mail/layout.php.
 * Na lokálnom vývoji (localhost) sa e-maily neposielajú, ukladajú sa do data/outbox/ na kontrolu.
 */

function mail_render(string $template, array $d): array {
    $file = __DIR__ . '/mail/' . $template . '.php';
    if (!is_file($file)) throw new RuntimeException('Chýba šablóna ' . $template);
    require_once __DIR__ . '/mail/_helpers.php';
    $d['salon'] = setting('salon_name');
    $d['phone'] = setting('phone');
    $d['address'] = setting('address') . ', ' . setting('zip') . ' ' . setting('city');
    $d['site'] = abs_url('');
    ob_start();
    $subject = '';
    $preheader = '';
    include $file;           // naplní $subject, $preheader a vypíše telo
    $body = ob_get_clean();
    ob_start();
    include __DIR__ . '/mail/layout.php';
    return [$subject, ob_get_clean()];
}

function send_mail(string $to, string $template, array $data, ?string $replyTo = null): bool {
    try {
        [$subject, $html] = mail_render($template, $data);
    } catch (Throwable $e) {
        mail_log('RENDER ERROR ' . $template . ': ' . $e->getMessage());
        return false;
    }
    $text = trim(html_entity_decode(strip_tags(preg_replace('/<(br|\/p|\/tr|\/h\d)[^>]*>/i', "\n", $html)), ENT_QUOTES, 'UTF-8'));
    $text = preg_replace("/\n{3,}/", "\n\n", $text);

    if (is_local()) {
        $dir = DATA_DIR . '/outbox';
        if (!is_dir($dir)) @mkdir($dir, 0755, true);
        file_put_contents($dir . '/' . date('Ymd-His') . '-' . $template . '-' . substr(md5($to . microtime()), 0, 5) . '.html',
            "<!-- TO: $to | SUBJECT: $subject -->\n" . $html);
        return true;
    }

    $boundary = 'b' . bin2hex(random_bytes(8));
    $headers = [
        'From: =?UTF-8?B?' . base64_encode(MAIL_FROM_NAME) . '?= <' . MAIL_FROM . '>',
        'Reply-To: ' . ($replyTo ?: MAIL_FROM),
        'MIME-Version: 1.0',
        'Content-Type: multipart/alternative; boundary="' . $boundary . '"',
        'X-Mailer: Kosutka-Web',
    ];
    $msg = "--$boundary\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($text))
         . "--$boundary\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($html))
         . "--$boundary--";
    $ok = @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $msg, implode("\r\n", $headers), '-f' . MAIL_FROM);
    if (!$ok) mail_log("FAILED to=$to template=$template");
    return $ok;
}

function mail_log(string $m): void {
    @file_put_contents(DATA_DIR . '/mail.log', '[' . date('c') . '] ' . $m . "\n", FILE_APPEND);
}

/** Šablóny: received | confirmed | cancelled | reminder (zákazník) + admin_new (salón) */
function send_reservation_mail(array $r, string $type): void {
    $data = ['r' => $r, 'manage_url' => abs_url('zrusit?t=' . $r['token']), 'cal_url' => google_calendar_link($r)];
    $map = ['received' => 'reservation_received', 'confirmed' => 'reservation_confirmed', 'cancelled' => 'reservation_cancelled', 'reminder' => 'reservation_reminder'];
    if (isset($map[$type])) send_mail($r['email'], $map[$type], $data, setting('admin_email', MAIL_ADMIN_DEFAULT));
}

function notify_admin_new(array $r): void {
    $to = setting('admin_email', MAIL_ADMIN_DEFAULT);
    send_mail($to, 'admin_new', ['r' => $r, 'admin_url' => abs_url('admin/rezervacie.php')], $r['email']);
}
