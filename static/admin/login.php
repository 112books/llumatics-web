<?php
/**
 * login.php — accés al panell /admin (sessió de servidor).
 * La contrasenya es comprova amb password_verify() contra ADMIN_PASS_HASH.
 */
require __DIR__ . '/_auth.php';
llum_admin_boot();

/* Sortir de la sessió */
if (isset($_GET['logout']) || isset($_POST['logout'])) {
    llum_admin_logout();
    header('Location: login.php?bye=1');
    exit;
}

$next = llum_admin_safe_next((string)($_POST['next'] ?? $_GET['next'] ?? ''));
if (llum_admin_ok()) {
    header('Location: ' . $next);
    exit;
}

$error = '';
$info  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pwd'])) {
    if (!llum_csrf_ok()) {
        $error = 'La pàgina ha caducat. Torna-ho a provar.';
    } else {
        $res = llum_admin_attempt((string)$_POST['pwd']);
        if ($res === 'ok') {
            llum_admin_login_success();
            header('Location: ' . $next);
            exit;
        }
        if ($res === 'locked') {
            $left  = llum_admin_locked();
            $error = 'Massa intents. Torna-ho a provar d\'aquí a ' . max(1, (int)ceil($left / 60)) . ' min.';
        } elseif ($res === 'nohash') {
            $error = 'El panell no té cap contrasenya configurada. Executa admin-set-password.sh per SSH.';
        } else {
            $left  = llum_admin_locked();
            $error = $left > 0
                ? 'Massa intents. Torna-ho a provar d\'aquí a ' . max(1, (int)ceil($left / 60)) . ' min.'
                : 'Contrasenya incorrecta.';
        }
    }
}

if (isset($_GET['bye'])) {
    $info = 'Sessió tancada.';
}

$csrf = llum_admin_e(llum_csrf());
$nextH = llum_admin_e($next);
$inner = '<form method="post" action="login.php" autocomplete="on">' . "\n"
       . '  <input type="hidden" name="csrf" value="' . $csrf . '">' . "\n"
       . '  <input type="hidden" name="next" value="' . $nextH . '">' . "\n"
       . '  <label for="pwd">Contrasenya</label>' . "\n"
       . '  <input id="pwd" type="password" name="pwd" autocomplete="current-password" autofocus required>' . "\n"
       . '  <button type="submit">Entrar</button>' . "\n"
       . '</form>' . "\n";
if ($error !== '') {
    $inner .= '<div class="msg err">' . llum_admin_e($error) . '</div>' . "\n";
}
if ($info !== '') {
    $inner .= '<div class="msg ok">' . llum_admin_e($info) . '</div>' . "\n";
}
$inner .= '<div class="link"><a href="reset.php">He oblidat la contrasenya</a></div>' . "\n";

llum_admin_page('Accés', 'Panell', $inner);
