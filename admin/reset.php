<?php
/**
 * reset.php — recuperar la contrasenya del panell /admin per correu.
 *
 *  1. Es demana l'adreça del panell → si coincideix amb ADMIN_EMAIL s'envia un
 *     enllaç d'un sol ús (val 20 min) a aquesta adreça. La resposta és sempre
 *     la mateixa, hi coincideixi o no.
 *  2. L'enllaç porta a aquesta mateixa pàgina amb ?token=… → formulari de
 *     contrasenya nova (12+ caràcters, dues vegades).
 *  3. En desar-la: hash bcrypt nou a ~/.llumatics-secrets.php, el token es
 *     crema, s'apuja l'«epoch» (totes les sessions obertes cauen) i s'envia un
 *     correu d'avís.
 *
 * El token viatja en clar només dins del correu; a ~/.llumatics-admin-state.json
 * es desa el seu hash SHA-256.
 */
require __DIR__ . '/_auth.php';
llum_admin_boot();
if (is_file(__DIR__ . '/config.php'))     { require_once __DIR__ . '/config.php'; }
if (is_file(__DIR__ . '/../mailer.php'))  { require_once __DIR__ . '/../mailer.php'; }

define('LLUM_ADMIN_URL', 'https://llumatics.com/admin/');

function llum_admin_mail_to(): string {
    if (defined('ADMIN_EMAIL') && ADMIN_EMAIL !== '') { return ADMIN_EMAIL; }
    if (defined('MAIL_TO') && MAIL_TO !== '') { return MAIL_TO; }
    return 'hola@llumatics.com';
}

function llum_admin_mail(string $to, string $subject, string $title, string $html, string $text, string $ctaLabel, string $ctaUrl): bool {
    if (!function_exists('llum_send_html')) { return false; }
    $cta = '';
    if ($ctaUrl !== '' && function_exists('llum_button')) {
        $cta = llum_button($ctaUrl, $ctaLabel);
    }
    return llum_send_html($to, $subject, $title, $html, $text, $cta, '', 'ca');
}

$rawToken = (string)($_POST['token'] ?? $_GET['token'] ?? '');
$step     = $rawToken !== '' ? 'set' : 'request';
$error    = '';
$info     = '';

if ($step === 'set' && !llum_reset_valid($rawToken)) {
    $error = "L'enllaç no és vàlid o ha caducat (val 20 minuts).";
    $step  = 'request';
}

/* ── Pas 3: desar la contrasenya nova ────────────────── */
if ($step === 'set' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pwd1'], $_POST['pwd2'])) {
    $p1 = (string)$_POST['pwd1'];
    $p2 = (string)$_POST['pwd2'];
    if (!llum_csrf_ok()) {
        $error = 'La pàgina ha caducat. Torna-ho a provar.';
    } elseif (strlen($p1) < LLUM_AUTH_MIN_LEN) {
        $error = 'La contrasenya ha de tenir com a mínim ' . LLUM_AUTH_MIN_LEN . ' caràcters.';
    } elseif ($p1 !== $p2) {
        $error = 'Les dues contrasenyes no coincideixen.';
    } else {
        $hash = password_hash($p1, PASSWORD_DEFAULT);
        if (!is_string($hash) || !llum_admin_set_hash($hash)) {
            $error = "No s'ha pogut desar la contrasenya nova. Per SSH: bash ~/admin-set-password.sh";
        } else {
            llum_reset_consume($rawToken);
            llum_admin_bump_epoch();     // tanca totes les sessions obertes
            llum_admin_logout();

            $to    = llum_admin_mail_to();
            $quan  = date('d/m/Y H:i');
            $ip    = llum_admin_ip();
            $html  = '<p style="margin:0 0 16px;font-size:16px;line-height:1.7;">Algú (esperem que tu) '
                   . 'ha canviat la contrasenya del panell <strong>/admin/</strong> de llumatics.com.</p>'
                   . '<p style="margin:0 0 16px;font-size:16px;line-height:1.7;">Data: <strong>' . llum_admin_e($quan) . '</strong><br>'
                   . 'Adreça IP: <strong>' . llum_admin_e($ip) . '</strong></p>'
                   . '<p style="margin:0 0 16px;font-size:16px;line-height:1.7;">Si no has estat tu, entra-hi i canvia-la de nou '
                   . 'immediatament (o des de SSH: <code>bash ~/admin-set-password.sh</code>).</p>';
            $text  = "Algú ha canviat la contrasenya del panell /admin/ de llumatics.com.\n\n"
                   . "Data: $quan\nIP: $ip\n\n"
                   . "Si no has estat tu, entra-hi i canvia-la de nou immediatament.\n";
            llum_admin_mail($to, 'Contrasenya del panell de Llumàtics canviada', 'Contrasenya nova desada', $html, $text, 'Entrar al panell', LLUM_ADMIN_URL . 'login.php');

            $step = 'done';
        }
    }
}

/* ── Pas 1: demanar el correu de restabliment ────────── */
if ($step === 'request' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    if (!llum_csrf_ok()) {
        $error = 'La pàgina ha caducat. Torna-ho a provar.';
    } elseif (($left = llum_reset_limited()) > 0) {
        $error = "Ja s'ha demanat fa poc. Espera " . max(1, (int)ceil($left / 60)) . ' minuts.';
    } else {
        $email = trim((string)$_POST['email']);
        $to    = llum_admin_mail_to();
        if ($email !== '' && strcasecmp($email, $to) === 0) {
            $tok  = llum_reset_new();
            $link = LLUM_ADMIN_URL . 'reset.php?token=' . $tok;
            $html = '<p style="margin:0 0 16px;font-size:16px;line-height:1.7;">Has demanat restablir la contrasenya '
                  . 'del panell <strong>/admin/</strong> de llumatics.com.</p>'
                  . '<p style="margin:0 0 16px;font-size:16px;line-height:1.7;">Prem el botó i tria una contrasenya nova. '
                  . "L'enllaç és d'un sol ús i val <strong>20 minuts</strong>.</p>"
                  . '<p style="margin:0 0 16px;font-size:13px;line-height:1.6;color:#7a7368;">Si no ho has demanat tu, '
                  . 'ignora aquest correu: no canvia res.</p>';
            $text = "Has demanat restablir la contrasenya del panell /admin/ de llumatics.com.\n\n"
                  . "Obre aquest enllaç (un sol ús, val 20 minuts):\n$link\n\n"
                  . "Si no ho has demanat tu, ignora aquest correu.\n";
            llum_admin_mail($to, 'Restablir la contrasenya del panell de Llumàtics', 'Contrasenya nova', $html, $text, 'Triar contrasenya nova', $link);
        }
        llum_reset_record();
        $info = "Si l'adreça és la del panell, t'hem enviat un correu amb l'enllaç (val 20 minuts). "
              . 'Mira també la carpeta de correu no desitjat.';
    }
}

/* ── Pintar ──────────────────────────────────────────── */
$csrf = llum_admin_e(llum_csrf());

if ($step === 'done') {
    $inner = '<div class="msg ok">Contrasenya nova desada. Les sessions obertes s\'han tancat.</div>' . "\n"
           . '<div class="link"><a href="login.php">Entrar al panell</a></div>' . "\n";
    llum_admin_page('Contrasenya desada', 'Panell', $inner);
    exit;
}

if ($step === 'set') {
    $tok = llum_admin_e($rawToken);
    $inner = '<form method="post" action="reset.php" autocomplete="off">' . "\n"
           . '  <input type="hidden" name="csrf" value="' . $csrf . '">' . "\n"
           . '  <input type="hidden" name="token" value="' . $tok . '">' . "\n"
           . '  <label for="pwd1">Contrasenya nova (mínim ' . LLUM_AUTH_MIN_LEN . ' caràcters)</label>' . "\n"
           . '  <input id="pwd1" type="password" name="pwd1" autocomplete="new-password" autofocus required>' . "\n"
           . '  <label for="pwd2">Repeteix-la</label>' . "\n"
           . '  <input id="pwd2" type="password" name="pwd2" autocomplete="new-password" required>' . "\n"
           . '  <button type="submit">Desar la contrasenya</button>' . "\n"
           . '</form>' . "\n";
    if ($error !== '') { $inner .= '<div class="msg err">' . llum_admin_e($error) . '</div>' . "\n"; }
    llum_admin_page('Contrasenya nova', 'Panell', $inner);
    exit;
}

$inner = '<form method="post" action="reset.php" autocomplete="off">' . "\n"
       . '  <input type="hidden" name="csrf" value="' . $csrf . '">' . "\n"
       . '  <label for="email">Adreça del panell</label>' . "\n"
       . '  <input id="email" type="email" name="email" autocomplete="username" autofocus required>' . "\n"
       . '  <button type="submit">Enviar-me un enllaç</button>' . "\n"
       . '</form>' . "\n";
if ($error !== '') { $inner .= '<div class="msg err">' . llum_admin_e($error) . '</div>' . "\n"; }
if ($info !== '')  { $inner .= '<div class="msg ok">' . llum_admin_e($info) . '</div>' . "\n"; }
$inner .= '<div class="link"><a href="login.php">Tornar a l\'accés</a></div>' . "\n";

llum_admin_page('He oblidat la contrasenya', 'Panell', $inner);
