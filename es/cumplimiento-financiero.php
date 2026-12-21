<?php
// Vecchio indirizzo della pagina Quality Reporting Hub 360: rimanda in modo permanente al nuovo
require_once __DIR__ . '/../config.php';
$qs = $_SERVER['QUERY_STRING'] ?? '';
header('Location: ' . page_url('compliance', 'es') . ($qs !== '' ? '?' . $qs : ''), true, 301);
exit;
