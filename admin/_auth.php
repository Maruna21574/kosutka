<?php
require_once __DIR__ . '/../includes/bootstrap.php';

function admin_exists(): bool { return users_count() > 0; }
function admin_logged(): bool { return !empty($_SESSION['admin_id']); }
function require_admin(): void {
    if (!admin_logged()) redirect(url('admin/'));
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex, nofollow');
}
function require_post_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_check()) { http_response_code(419); exit('Neplatná požiadavka (CSRF). Obnovte stránku.'); }
}
