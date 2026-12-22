<?php
/**
 * index.php — porta d'entrada del panell /admin.
 * Serveix el dashboard (index.html) només amb sessió oberta; sense sessió
 * redirigeix a login.php. index.html queda tancat directament per .htaccess.
 */
require __DIR__ . '/_auth.php';
llum_admin_boot();
llum_admin_require();
llum_admin_headers();
header('Content-Type: text/html; charset=UTF-8');

$tpl = __DIR__ . '/index.html';
if (!is_readable($tpl)) {
    http_response_code(500);
    echo 'Falta index.html al directori del panell.';
    exit;
}
readfile($tpl);
