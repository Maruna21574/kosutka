<?php
// Len pre lokálny test: php -S localhost:8080 router.php  (na hostingu sa nepoužíva)
$p = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($p === '/admin' || $p === '/api') { header('Location: ' . $p . '/'); return true; }
if ($p !== '/' && is_file(__DIR__ . $p)) return false;
if (preg_match('#^/([a-z0-9-]+)/?$#', $p, $m) && is_file(__DIR__ . "/$m[1].php")) { require __DIR__ . "/$m[1].php"; return true; }
if ($p === '/') { require __DIR__ . '/index.php'; return true; }
return false;
