<?php
/**
 * _auth.php — autenticació del panell /admin de Llumàtics.
 *
 * · La contrasenya no existeix enlloc en text pla: només el hash bcrypt
 *   ADMIN_PASS_HASH dins ~/.llumatics-secrets.php (fora del repo i del webroot, 600).
 * · La sessió és de servidor: cookie httponly + Secure + SameSite=Lax, path /admin/.
 * · Intent de força bruta: 5 errors per IP → 15 min de bloqueig.
 * · Un reset de contrasenya (reset.php) apuja l'«epoch» i tanca totes les sessions.
 *
 * No s'ha de poder descarregar directament (ho impedeix .htaccess).
 */

if (defined('LLUM_AUTH_LOADED')) { return; }
define('LLUM_AUTH_LOADED', true);

define('LLUM_AUTH_ROOT',      dirname(__DIR__, 2));               // /home/llumatics (fora de www/)
define('LLUM_AUTH_SECRETS',   LLUM_AUTH_ROOT . '/.llumatics-secrets.php');
define('LLUM_AUTH_STATE',     LLUM_AUTH_ROOT . '/.llumatics-admin-state.json');
define('LLUM_AUTH_IDLE',      7200);    // 2 h d'inactivitat
define('LLUM_AUTH_MAX_AGE',   43200);   // 12 h des del login
define('LLUM_AUTH_TRIES',     5);       // errors permesos
define('LLUM_AUTH_LOCK',      900);     // bloqueig de 15 min
define('LLUM_AUTH_RESET_TTL', 1200);    // el token del correu val 20 min
define('LLUM_AUTH_RL_WINDOW', 3600);    // finestra de peticions de reset
define('LLUM_AUTH_RL_MAX',    5);
define('LLUM_AUTH_MIN_LEN',   12);

/* ── capçaleres i sessió ─────────────────────────────── */

function llum_admin_headers(): void {
    if (headers_sent()) { return; }
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('X-Robots-Tag: noindex, nofollow');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: no-referrer');
    header('X-Content-Type-Options: nosniff');
}

function llum_admin_boot(): void {
    llum_admin_secrets();
    if (session_status() === PHP_SESSION_ACTIVE) { return; }
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/admin/',
        'secure'   => true,      // el web només serveix HTTPS (Dinahosting fa SSL termination)
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name('llumadm');
    session_start();
}

function llum_admin_secrets(): void {
    if (!defined('ADMIN_PASS_HASH') && is_file(LLUM_AUTH_SECRETS)) {
        require_once LLUM_AUTH_SECRETS;
    }
}

/* ── estat persistent (throttle, tokens de reset, epoch) ── */

function llum_admin_state(): array {
    $raw = @file_get_contents(LLUM_AUTH_STATE);
    $s = is_string($raw) && $raw !== '' ? json_decode($raw, true) : null;
    if (!is_array($s)) { $s = []; }
    if (!isset($s['reset']) || !is_array($s['reset'])) { $s['reset'] = []; }
    if (!isset($s['fail'])  || !is_array($s['fail']))  { $s['fail']  = []; }
    if (!isset($s['rl'])    || !is_array($s['rl']))    { $s['rl']    = []; }
    if (!isset($s['epoch'])) { $s['epoch'] = 1; }
    return $s;
}

function llum_admin_state_put(array $s): bool {
    $json = json_encode($s, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($json === false) { return false; }
    $tmp = LLUM_AUTH_STATE . '.tmp';
    if (@file_put_contents($tmp, $json, LOCK_EX) === false) { return false; }
    @chmod($tmp, 0600);
    if (!@rename($tmp, LLUM_AUTH_STATE)) { return false; }
    @chmod(LLUM_AUTH_STATE, 0600);
    return true;
}

function llum_admin_ip(): string {
    return (string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
}

/* ── sessió ──────────────────────────────────────────── */

function llum_admin_ok(bool $touch = true): bool {
    if (empty($_SESSION['llum_admin'])) { return false; }
    $now  = time();
    $from = (int)($_SESSION['llum_start'] ?? 0);
    $last = (int)($_SESSION['llum_at'] ?? 0);
    if ($now - $last > LLUM_AUTH_IDLE || $now - $from > LLUM_AUTH_MAX_AGE) {
        llum_admin_logout();
        return false;
    }
    $state = llum_admin_state();
    if ((int)($_SESSION['llum_epoch'] ?? 0) !== (int)$state['epoch']) {
        llum_admin_logout();
        return false;
    }
    if ($touch) { $_SESSION['llum_at'] = $now; }
    return true;
}

function llum_admin_require(bool $json = false): void {
    llum_admin_boot();
    llum_admin_headers();
    if (llum_admin_ok()) { return; }
    if ($json) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Cal iniciar sessió', 'login' => 'login.php']);
        exit;
    }
    header('Location: login.php?next=' . rawurlencode((string)($_SERVER['REQUEST_URI'] ?? '/admin/')));
    exit;
}

function llum_admin_login_success(): void {
    llum_admin_boot();
    $state = llum_admin_state();
    session_regenerate_id(true);
    $_SESSION['llum_admin'] = true;
    $_SESSION['llum_start'] = time();
    $_SESSION['llum_at']    = time();
    $_SESSION['llum_epoch'] = (int)$state['epoch'];
    unset($_SESSION['llum_csrf']);
    unset($state['fail'][llum_admin_ip()]);
    llum_admin_state_put($state);
}

function llum_admin_logout(): void {
    llum_admin_boot();
    $_SESSION = [];
    if (ini_get('session.use_cookies') && !headers_sent()) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 42000,
            'path'     => $p['path'],
            'domain'   => $p['domain'],
            'secure'   => true,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
    if (session_status() === PHP_SESSION_ACTIVE) { @session_destroy(); }
}

/* ── força bruta ─────────────────────────────────────── */

/** Segons que falten perquè es desbloquegi la IP (0 = no bloquejada). */
function llum_admin_locked(): int {
    $state = llum_admin_state();
    $f = $state['fail'][llum_admin_ip()] ?? null;
    if (!is_array($f) || empty($f['until'])) { return 0; }
    $left = (int)$f['until'] - time();
    return $left > 0 ? $left : 0;
}

/** 'ok' | 'fail' | 'locked' | 'nohash' */
function llum_admin_attempt(string $pwd): string {
    llum_admin_secrets();
    if (!defined('ADMIN_PASS_HASH') || !is_string(ADMIN_PASS_HASH) || ADMIN_PASS_HASH === '') {
        return 'nohash';
    }
    $ip = llum_admin_ip();
    $state = llum_admin_state();
    $now = time();
    $f = $state['fail'][$ip] ?? ['n' => 0, 'first' => 0, 'until' => 0];

    if (!empty($f['until']) && (int)$f['until'] > $now) { return 'locked'; }

    if (password_verify($pwd, ADMIN_PASS_HASH)) {
        unset($state['fail'][$ip]);
        llum_admin_state_put($state);
        return 'ok';
    }

    if (empty($f['first']) || ($now - (int)$f['first']) > LLUM_AUTH_LOCK) {
        $f = ['n' => 0, 'first' => $now, 'until' => 0];
    }
    $f['n'] = (int)$f['n'] + 1;
    if ($f['n'] >= LLUM_AUTH_TRIES) {
        $f = ['n' => 0, 'first' => $now, 'until' => $now + LLUM_AUTH_LOCK];
    }
    $state['fail'][$ip] = $f;
    llum_admin_state_put($state);
    return 'fail';
}

/* ── CSRF ────────────────────────────────────────────── */

function llum_csrf(): string {
    llum_admin_boot();
    if (empty($_SESSION['llum_csrf'])) {
        $_SESSION['llum_csrf'] = bin2hex(random_bytes(16));
    }
    return (string)$_SESSION['llum_csrf'];
}

function llum_csrf_ok(): bool {
    llum_admin_boot();
    $t = $_POST['csrf'] ?? '';
    return is_string($t) && !empty($_SESSION['llum_csrf'])
        && hash_equals((string)$_SESSION['llum_csrf'], $t);
}

/* ── hash de la contrasenya ──────────────────────────── */

/** Desa un hash nou a ~/.llumatics-secrets.php (còpia .bak + escriptura atòmica). */
function llum_admin_set_hash(string $hash): bool {
    if (!preg_match('/^\$2[aby]\$\d\d\$[.\/A-Za-z0-9]{53}$/', $hash)) { return false; }
    $file = LLUM_AUTH_SECRETS;
    $src = @file_get_contents($file);
    if ($src === false) { return false; }
    $line = "define('ADMIN_PASS_HASH', '" . $hash . "');";
    if (strpos($src, 'ADMIN_PASS_HASH') !== false) {
        $out = preg_replace_callback("/define\('ADMIN_PASS_HASH',[^;]*\);/", function () use ($line) {
            return $line;
        }, $src, 1);
    } else {
        $out = rtrim($src) . "\n" . $line . "\n";
    }
    if (!is_string($out) || $out === '') { return false; }
    @copy($file, $file . '.bak-' . date('Ymd-His'));
    @chmod($file . '.bak-' . date('Ymd-His'), 0600);
    $tmp = $file . '.tmp';
    if (@file_put_contents($tmp, $out, LOCK_EX) === false) { return false; }
    @chmod($tmp, 0600);
    if (!@rename($tmp, $file)) { return false; }
    @chmod($file, 0600);
    return true;
}

/* ── tokens de reset (només es desa el hash SHA-256) ─── */

function llum_admin_bump_epoch(): void {
    $s = llum_admin_state();
    $s['epoch'] = (int)$s['epoch'] + 1;
    $s['reset'] = [];
    llum_admin_state_put($s);
}

/** Crea un token i retorna el valor en clar (per anar al correu). */
function llum_reset_new(): string {
    $raw = bin2hex(random_bytes(32));
    $h   = hash('sha256', $raw);
    $s   = llum_admin_state();
    $now = time();
    foreach ($s['reset'] as $k => $v) {
        if ((int)($v['exp'] ?? 0) <= $now) { unset($s['reset'][$k]); }
    }
    $s['reset'][$h] = ['exp' => $now + LLUM_AUTH_RESET_TTL, 'ip' => llum_admin_ip(), 'at' => $now];
    llum_admin_state_put($s);
    return $raw;
}

function llum_reset_valid(string $raw): bool {
    if ($raw === '' || !ctype_xdigit($raw) || strlen($raw) !== 64) { return false; }
    $s = llum_admin_state();
    $v = $s['reset'][hash('sha256', $raw)] ?? null;
    return is_array($v) && (int)($v['exp'] ?? 0) > time();
}

function llum_reset_consume(string $raw): void {
    $s = llum_admin_state();
    unset($s['reset'][hash('sha256', $raw)]);
    llum_admin_state_put($s);
}

/* ── límit de peticions de correu de reset ───────────── */

function llum_reset_limited(): int {
    $s = llum_admin_state();
    $v = $s['rl'][llum_admin_ip()] ?? null;
    if (!is_array($v) || empty($v['until'])) { return 0; }
    $left = (int)$v['until'] - time();
    return $left > 0 ? $left : 0;
}

function llum_reset_record(): void {
    $s = llum_admin_state();
    $ip = llum_admin_ip();
    $now = time();
    $v = $s['rl'][$ip] ?? ['n' => 0, 'first' => 0, 'until' => 0];
    if (empty($v['first']) || ($now - (int)$v['first']) > LLUM_AUTH_RL_WINDOW) {
        $v = ['n' => 0, 'first' => $now, 'until' => 0];
    }
    $v['n'] = (int)$v['n'] + 1;
    if ($v['n'] >= LLUM_AUTH_RL_MAX) { $v['until'] = $now + LLUM_AUTH_RL_WINDOW; }
    $s['rl'][$ip] = $v;
    $s = ['fail' => $s['fail'], 'rl' => $s['rl'], 'reset' => $s['reset'], 'epoch' => $s['epoch']];
    llum_admin_state_put($s);
}

/* ── utilitats de navegació ──────────────────────────── */

/** Només permet tornar a una pàgina de /admin/ (evita open redirect). */
function llum_admin_safe_next(string $n): string {
    if ($n === '' || $n[0] !== '/' ) { return 'index.php'; }
    if (strpos($n, '/admin/') !== 0) { return 'index.php'; }
    if (strpos($n, '//') !== false || strpos($n, '\\') !== false) { return 'index.php'; }
    if (preg_match('/[\r\n\0]/', $n)) { return 'index.php'; }
    return $n;
}

function llum_admin_e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/* ── pàgina de login/reset amb el mateix estil ───────── */

function llum_admin_page(string $title, string $sub, string $inner): void {
    llum_admin_headers();
    header('Content-Type: text/html; charset=UTF-8');
    $t = llum_admin_e($title);
    $s = llum_admin_e($sub);
    echo <<<HTML
<!DOCTYPE html>
<html lang="ca">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>{$t} — Llumàtics</title>
<style>
  :root { --bg:#111110; --card:#1c1b19; --fg:#f4f1ea; --dim:#9b958a; --accent:#c9a227; --err:#d9534f; --ok:#4f9d69; }
  * { box-sizing:border-box; }
  body { margin:0; min-height:100vh; display:flex; align-items:center; justify-content:center;
         background:var(--bg); color:var(--fg);
         font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif; padding:24px; }
  .box { width:100%; max-width:360px; }
  .logo { font-family:Georgia,"Times New Roman",serif; font-size:34px; text-align:center; letter-spacing:.01em; }
  .logo span { color:var(--accent); }
  .sub { text-align:center; font-size:13px; color:var(--dim); letter-spacing:.14em; text-transform:uppercase;
         margin:4px 0 30px; }
  form { display:block; }
  label { display:block; font-size:12px; color:var(--dim); margin:0 0 6px; letter-spacing:.04em; }
  input[type=password], input[type=email], input[type=text] {
    width:100%; padding:12px 4px; margin:0 0 18px; background:transparent; border:0;
    border-bottom:1px solid #3a3833; color:var(--fg); font-size:16px; outline:none; }
  input:focus { border-bottom-color:var(--accent); }
  button { width:100%; padding:13px; background:var(--accent); color:#141310; border:0; border-radius:6px;
           font-size:15px; font-weight:600; cursor:pointer; }
  button:hover { filter:brightness(1.08); }
  .msg { font-size:13px; line-height:1.6; margin:18px 0 0; padding:12px 14px; border-radius:8px;
         background:#221f1c; color:var(--dim); }
  .msg.ok  { border-left:3px solid var(--ok); }
  .msg.err { border-left:3px solid var(--err); color:#f0c4c2; }
  .link { display:block; text-align:center; font-size:13px; color:var(--dim); margin:26px 0 0; }
  .link a { color:var(--accent); text-decoration:none; }
  .link a:hover { text-decoration:underline; }
</style>
</head>
<body>
<div class="box">
  <div class="logo">Llum<span>à</span>tics</div>
  <div class="sub">{$s}</div>
  {$inner}
</div>
</body>
</html>
HTML;
}
