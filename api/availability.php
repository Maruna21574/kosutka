<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$svc = service_get((int)($_GET['service'] ?? 0));
if (!$svc) json_out(['error' => 'service'], 404);
$dur = (int)$svc['duration'];

if (!empty($_GET['date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['date'])) {
    json_out(['slots' => free_slots($_GET['date'], $dur)]);
}
$month = $_GET['month'] ?? date('Y-m');
if (!preg_match('/^\d{4}-\d{2}$/', $month)) json_out(['error' => 'month'], 400);
json_out(['days' => available_days($month, $dur)]);
