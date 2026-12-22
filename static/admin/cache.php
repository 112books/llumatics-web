<?php
/**
 * cache.php — analytics-cache.json protegit per sessió.
 * analytics-cache.json queda tancat directament per .htaccess.
 */
require __DIR__ . '/_auth.php';
llum_admin_boot();
llum_admin_headers();
if (!llum_admin_ok()) {
    http_response_code(401);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Cal iniciar sessió', 'login' => 'login.php']);
    exit;
}
header('Content-Type: application/json; charset=utf-8');
$f = __DIR__ . '/analytics-cache.json';
if (!is_readable($f)) {
    http_response_code(404);
    echo json_encode(['error' => 'Encara no hi ha dades']);
    exit;
}
header('Content-Length: ' . filesize($f));
readfile($f);
