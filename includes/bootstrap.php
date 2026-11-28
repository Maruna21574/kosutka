<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

if (DEBUG) { ini_set('display_errors', '1'); error_reporting(E_ALL); }
else { ini_set('display_errors', '0'); }

mb_internal_encoding('UTF-8');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);
    session_name('kosutka_sid');
    session_start();
}

/* ---------- Cesty a URL ---------- */
define('ROOT', str_replace('\\', '/', realpath(__DIR__ . '/..')));
$__doc = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
$__doc = str_replace('\\', '/', $__doc);
define('BASE', ($__doc !== '' && str_starts_with(ROOT, $__doc)) ? rtrim(substr(ROOT, strlen($__doc)), '/') : '');

function url(string $path = ''): string { return BASE . '/' . ltrim($path, '/'); }
function asset(string $path): string {
    $f = ROOT . '/' . ltrim($path, '/');
    return BASE . '/' . ltrim($path, '/') . (is_file($f) ? '?v=' . filemtime($f) : '');
}
function abs_url(string $path = ''): string {
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $host = $_SERVER['HTTP_HOST'] ?? 'kosutka.sk';
    return ($https ? 'https' : 'http') . '://' . $host . url($path);
}
function is_local(): bool {
    $h = $_SERVER['HTTP_HOST'] ?? '';
    return (bool)preg_match('/^(localhost|127\.0\.0\.1|.*\.test|.*\.local)(:\d+)?$/', $h) || PHP_SAPI === 'cli';
}

/* ---------- Pomocníci ---------- */
function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function redirect(string $to): never {
    // relatívne ciele (napr. dashboard.php) sa vždy berú od priečinka skriptu, aj keď sa stránka otvorila bez lomky (/admin)
    if (!preg_match('#^(https?:)?//|^/#', $to)) {
        $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
        $to = $dir . '/' . $to;
    }
    header('Location: ' . $to);
    exit;
}
function json_out(array $data, int $code = 200): never {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
function money($v): string {
    $v = (float)$v;
    return (floor($v) == $v ? number_format($v, 0, ',', ' ') : number_format($v, 2, ',', ' ')) . ' €';
}
function duration_label(int $min): string {
    if ($min < 60) return $min . ' min';
    $h = intdiv($min, 60); $m = $min % 60;
    return $h . ' h' . ($m ? ' ' . $m . ' min' : '');
}
const DAYS_SK  = [1 => 'Pondelok', 2 => 'Utorok', 3 => 'Streda', 4 => 'Štvrtok', 5 => 'Piatok', 6 => 'Sobota', 7 => 'Nedeľa'];
const MONTHS_SK = [1 => 'januára', 2 => 'februára', 3 => 'marca', 4 => 'apríla', 5 => 'mája', 6 => 'júna', 7 => 'júla', 8 => 'augusta', 9 => 'septembra', 10 => 'októbra', 11 => 'novembra', 12 => 'decembra'];
const MONTHS_SK_NOM = [1 => 'január', 2 => 'február', 3 => 'marec', 4 => 'apríl', 5 => 'máj', 6 => 'jún', 7 => 'júl', 8 => 'august', 9 => 'september', 10 => 'október', 11 => 'november', 12 => 'december'];
function date_sk(string $dt, bool $withTime = true): string {
    $t = strtotime($dt);
    $s = DAYS_SK[(int)date('N', $t)] . ' ' . date('j', $t) . '. ' . MONTHS_SK[(int)date('n', $t)] . ' ' . date('Y', $t);
    return $withTime ? $s . ' o ' . date('H:i', $t) : $s;
}
const CATEGORIES = ['damske' => 'Dámske', 'panske' => 'Pánske', 'detske' => 'Detské'];
const STATUSES = [
    'pending'   => 'Čaká na potvrdenie',
    'confirmed' => 'Potvrdená',
    'done'      => 'Dokončená',
    'cancelled' => 'Zrušená',
    'noshow'    => 'Neprišiel/-a',
];

/* ---------- CSRF ---------- */
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(24));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check(?string $t = null): bool {
    $t ??= $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return is_string($t) && $t !== '' && hash_equals($_SESSION['csrf'] ?? '', $t);
}
function client_ip(): string { return substr($_SERVER['REMOTE_ADDR'] ?? '', 0, 45); }

require_once __DIR__ . '/store.php';

/* ---------- Ostatné ---------- */
function flash(?string $msg = null, string $type = 'ok'): ?array {
    if ($msg !== null) { $_SESSION['flash'] = ['m' => $msg, 't' => $type]; return null; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}

require_once __DIR__ . '/booking.php';
require_once __DIR__ . '/mailer.php';
