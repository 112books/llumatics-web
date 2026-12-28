<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: https://llumatics.com');
header('Access-Control-Allow-Methods: POST, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

// ── Configuració ───────────────────────────────────────────────────────────
// Tot el correu surt pel MTA local de Dinahosting (mail()); sense Brevo.
define('MAIL_FROM',      'hola@llumatics.com');
define('MAIL_FROM_NAME', 'Llumàtics');
define('MAIL_TO',        'hola@llumatics.com');
define('VALS_DB',        __DIR__ . '/admin/vals.db');

require_once __DIR__ . '/mailer.php';

// ── Validació entrada ──────────────────────────────────────────────────────
$email  = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$taller = preg_replace('/[^a-z0-9\-]/', '', strtolower(trim($_POST['taller'] ?? '')));
$type   = trim($_POST['type'] ?? '');

if ($type === 'val') {
    // El val no necessita email validat (email comprador pot no existir al POST)
    $email = filter_var(trim($_POST['email_comprador'] ?? ''), FILTER_VALIDATE_EMAIL) ?: '';
} else {
    if (!$email) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Email invàlid']);
        exit;
    }
}

if (!in_array($type, ['avisa', 'newsletter', 'val', 'contacte'], true)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Tipus desconegut']);
    exit;
}

// Honeypot: si el camp "website" ve ple, és un bot
if (!empty($_POST['website'])) {
    echo json_encode(['ok' => true]);
    exit;
}

// ── Anti-bot: la petició ha de venir del web ───────────────────────────────
$origin   = $_SERVER['HTTP_ORIGIN']  ?? '';
$referer  = $_SERVER['HTTP_REFERER'] ?? '';
$req_host = '';
if ($origin !== '') {
    $req_host = (string) parse_url($origin, PHP_URL_HOST);
} elseif ($referer !== '') {
    $req_host = (string) parse_url($referer, PHP_URL_HOST);
}
if (!in_array(strtolower($req_host), ['llumatics.com', 'www.llumatics.com'], true)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Origen no permès']);
    exit;
}

// ── Anti-bot: límit d'enviaments per IP (avisa/newsletter) ─────────────────
if ($type !== 'val' && !rate_limit_ok(client_ip())) {
    error_log('form-handler.php: 429 límit per IP (' . client_ip() . ', tipus ' . $type . ')');
    http_response_code(429);
    echo json_encode(['ok' => false, 'error' => 'Massa sol·licituds']);
    exit;
}

// ── Preparació missatges ───────────────────────────────────────────────────
$p = 'margin:0 0 16px;font-size:16px;line-height:1.7;';

// Extreu el títol real del taller del camp "subject" (format: "Avisa'm — Títol del Taller")
$raw_subject  = trim($_POST['subject'] ?? '');
$taller_title = $taller; // fallback: slug
$em = "\xe2\x80\x94"; // em dash —
if ($raw_subject && strpos($raw_subject, " $em ") !== false) {
    $parts = explode(" $em ", $raw_subject, 2);
    $taller_title = trim($parts[1]);
}

if ($type === 'avisa') {
    // Guardar a SQLite i obtenir el total per a aquest taller
    $wl    = waitlist_insert($email, $taller, $taller_title ?: $taller);
    $count = $wl['count'];

    // Si ja hi era (email+taller únics), no tornem a enviar correus.
    if ($wl['inserted']) {
        $taller_display = $taller_title ?: $taller;
        $ales = ($count >= 2);

        // 1. Notificació interna
        $subject_admin = ($ales ? '[ACCIÓ] ' : '') . "Llista d'espera — $taller_display";
        $intro_admin   = $ales
            ? '<p style="' . $p . '"><strong>Ja hi ha ' . $count . ' persones esperant aquest taller.</strong> Val la pena proposar una data.</p>'
            : '<p style="' . $p . '">Nova inscripció a la llista d\'espera.</p>';
        $rows_admin = llum_rows([
            'Taller'         => llum_e($taller_display),
            'Email'          => '<a href="mailto:' . llum_e($email) . '" style="color:#1a1a1a;">' . llum_e($email) . '</a>',
            'Total esperant' => $count . ' ' . ($count === 1 ? 'persona' : 'persones'),
            'Idioma'         => strtoupper(llum_lang_norm($_POST['_language'] ?? $_POST['lang'] ?? 'ca')),
            'Data'           => date('Y-m-d H:i:s'),
        ]);
        $lang_avisa = llum_lang_norm($_POST['_language'] ?? $_POST['lang'] ?? 'ca');
        $text_admin = ($ales ? "Acció: ja hi ha $count persones esperant.\n\n" : '')
                    . "Nova inscripció a la llista d'espera.\n\n"
                    . "Taller: $taller_display\nEmail: $email\n"
                    . "Total esperant: $count " . ($count === 1 ? 'persona' : 'persones') . "\n"
                    . "Idioma: " . strtoupper($lang_avisa) . "\n"
                    . "Data: " . date('Y-m-d H:i:s') . "\n";
        llum_send_html(MAIL_TO, $subject_admin, $subject_admin,
                       $intro_admin . $rows_admin, $text_admin,
                       llum_button('https://llumatics.com/admin/alumnes.php', 'Veure el panell'));

        // 2. Confirmació a l'inscrit, en l'idioma de la pàgina on ha demanat l'avís
        $am = llum_avisa_mail($lang_avisa, (string)($taller_title ?: $taller), $p);
        llum_send_html($email, $am['subject'], $am['title'], $am['html'], $am['text'],
                       $am['cta'], '', $lang_avisa);
    }

    rate_limit_record(client_ip());
    echo json_encode(['ok' => true, 'count' => $count, 'duplicate' => !$wl['inserted']]);

} elseif ($type === 'val') {

    $lang_val = preg_replace('/[^a-z]/', '', strtolower(trim($_POST['lang'] ?? 'ca')));
    $lang_val = str_starts_with($lang_val, 'es') ? 'es' : (str_starts_with($lang_val, 'en') ? 'en' : 'ca');

    $codi           = trim($_POST['codi']            ?? '');
    $taller_nom     = trim($_POST['taller']          ?? '');
    $import_val     = trim($_POST['import']          ?? '');
    $per_a          = trim($_POST['per_a']           ?? '');
    $de_part_de     = trim($_POST['de_part_de']      ?? '');
    $email_comprador = trim($_POST['email_comprador'] ?? '');
    $paypal_order   = trim($_POST['paypal_order']    ?? '');
    $missatge_val   = trim($_POST['missatge']        ?? '');
    $data_compra    = date('Y-m-d');
    $data_caducitat = date('Y-m-d', strtotime('+6 months'));

    if (!$codi) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Codi buit']);
        exit;
    }

    try {
        $pdo = new PDO('sqlite:' . VALS_DB);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->exec("CREATE TABLE IF NOT EXISTS vals (
            id              INTEGER PRIMARY KEY AUTOINCREMENT,
            codi            TEXT UNIQUE NOT NULL,
            taller          TEXT NOT NULL,
            import          TEXT NOT NULL,
            per_a           TEXT NOT NULL,
            de_part_de      TEXT NOT NULL,
            email_comprador TEXT NOT NULL,
            paypal_order    TEXT,
            missatge        TEXT,
            data_compra     TEXT NOT NULL,
            data_caducitat  TEXT NOT NULL,
            estat           TEXT NOT NULL DEFAULT 'actiu',
            notes           TEXT,
            created_at      TEXT DEFAULT (datetime('now'))
        )");
        $stmt = $pdo->prepare("INSERT OR IGNORE INTO vals
            (codi,taller,import,per_a,de_part_de,email_comprador,paypal_order,missatge,data_compra,data_caducitat)
            VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$codi, $taller_nom, $import_val, $per_a, $de_part_de,
                        $email_comprador, $paypal_order, $missatge_val,
                        $data_compra, $data_caducitat]);

        // Correus: avís intern + confirmació al comprador
        $rows_reg = llum_rows([
            'Codi'      => '<strong>' . llum_e($codi) . '</strong>',
            'Per a'     => llum_e($per_a),
            'De'        => llum_e($de_part_de),
            'Taller'    => llum_e($taller_nom),
            'Import'    => llum_e($import_val),
            'Comprador' => $email !== '' ? '<a href="mailto:' . llum_e($email) . '">' . llum_e($email) . '</a>' : '',
            'PayPal'    => llum_e($paypal_order),
            'Idioma'    => strtoupper($lang_val),
            'Missatge'  => llum_e($missatge_val),
        ]);
        $subj_reg = 'Nou val-regal — ' . $codi;
        $body_reg = '<p style="' . $p . '">S\'ha emès un nou val-regal.</p>' . $rows_reg;
        $text_reg = "Nou val-regal\n\nCodi: $codi\nPer a: $per_a\nDe: $de_part_de\n"
                  . "Taller: $taller_nom\nImport: $import_val\nComprador: $email\nPayPal: $paypal_order\n"
                  . "Idioma: " . strtoupper($lang_val) . "\n";
        llum_send_html(MAIL_TO, $subj_reg, $subj_reg, $body_reg, $text_reg,
                       llum_button('https://llumatics.com/admin/vals.php', 'Veure els vals'),
                       $email !== '' ? $email : '');

        if ($email !== '') {
            // Confirmació al comprador en l'idioma de la pàgina on s'ha comprat
            $vm = llum_val_buyer_mail($lang_val, $codi, $per_a, $de_part_de,
                                      $taller_nom, $import_val, $data_caducitat,
                                      $missatge_val, $p);
            llum_send_html($email, $vm['subject'], $vm['title'], $vm['html'], $vm['text'],
                           $vm['cta'], '', $lang_val);
        }

        echo json_encode(['ok' => true]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'DB error']);
    }

} elseif ($type === 'contacte') {
    $nom_c    = trim($_POST['name'] ?? '');
    $missatge = trim($_POST['message'] ?? '');
    $tipus    = trim($_POST['tipus'] ?? '');
    $taller_c = trim($_POST['taller'] ?? '');
    $data_c   = trim($_POST['data'] ?? '');
    $horari   = trim($_POST['horari'] ?? '');
    $alumnes  = trim($_POST['alumnes'] ?? '');
    $idioma   = trim($_POST['_language'] ?? '');

    $assumpte = 'Contacte web — ' . ($nom_c !== '' ? $nom_c : $email);
    if ($taller_c !== '') { $assumpte .= ' · ' . $taller_c; }

    $files = [
        'Nom'   => llum_e($nom_c),
        'Email' => '<a href="mailto:' . llum_e($email) . '">' . llum_e($email) . '</a>',
    ];
    if ($tipus !== '')    $files['Tipus']   = llum_e($tipus);
    if ($taller_c !== '') $files['Taller']  = llum_e($taller_c);
    if ($data_c !== '')   $files['Data']    = llum_e($data_c);
    if ($horari !== '')   $files['Horari']  = llum_e($horari);
    if ($alumnes !== '')  $files['Alumnes'] = llum_e($alumnes);
    if ($idioma !== '')   $files['Idioma']  = llum_e($idioma);

    $body_c = ($missatge !== '' ? '<p style="' . $p . '">' . nl2br(llum_e($missatge)) . '</p>' : '') . llum_rows($files);
    $text_c = "Contacte web\n\n" . ($missatge !== '' ? "$missatge\n\n" : '')
            . "Nom: $nom_c\nEmail: $email\n"
            . ($taller_c !== '' ? "Taller: $taller_c\n" : '') . "Tipus: $tipus\n";
    $ok = llum_send_html(MAIL_TO, $assumpte, $assumpte, $body_c, $text_c,
                         llum_button('mailto:' . $email, 'Respondre'), $email);
    if (!$ok) {
        // El MTA no ha acceptat el correu: ho deixem al log i ho diem al navegador
        // (l'usuari veu «no s'ha pogut enviar» i l'adreça de correu com a sortida).
        error_log('form-handler.php: mail() ha fallat en un contacte de ' . $email);
        http_response_code(502);
        echo json_encode(['ok' => false, 'error' => 'mail_failed']);
        exit;
    }
    rate_limit_record(client_ip());
    echo json_encode(['ok' => true]);

} else {
    // newsletter — avís intern (el formulari públic viu a subscribe.php)
    $subject = 'Subscripció al butlletí — Llumàtics';
    $body    = '<p style="' . $p . '">Nova subscripció al butlletí.</p>'
             . llum_rows([
                   'Email' => llum_e($email),
                   'Data'  => date('Y-m-d H:i:s'),
               ]);
    $text    = "Nova subscripció al butlletí.\n\nEmail: $email\nData: " . date('Y-m-d H:i:s') . "\n";
    $ok = llum_send_html(MAIL_TO, $subject, $subject, $body, $text);
    if ($ok) { rate_limit_record(client_ip()); }
    echo json_encode(['ok' => $ok]);
}

// ── Funcions auxiliars ─────────────────────────────────────────────────────
function waitlist_insert(string $email, string $taller, string $taller_nom): array {
    try {
        $pdo = new PDO('sqlite:' . VALS_DB);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->exec("CREATE TABLE IF NOT EXISTS waitlist (
            id              INTEGER PRIMARY KEY AUTOINCREMENT,
            email           TEXT NOT NULL,
            taller          TEXT NOT NULL,
            taller_nom      TEXT NOT NULL,
            estat           TEXT NOT NULL DEFAULT 'espera',
            data_inscripcio TEXT NOT NULL,
            notes           TEXT,
            created_at      TEXT DEFAULT (datetime('now')),
            UNIQUE(email, taller)
        )");
        $ins = $pdo->prepare("INSERT OR IGNORE INTO waitlist (email, taller, taller_nom, data_inscripcio) VALUES (?,?,?,?)");
        $ins->execute([$email, $taller, $taller_nom, date('Y-m-d')]);
        $inserted = $ins->rowCount() > 0;
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM waitlist WHERE taller=? AND estat='espera'");
        $stmt->execute([$taller]);
        return ['count' => (int)$stmt->fetchColumn(), 'inserted' => $inserted];
    } catch (Exception $e) {
        return ['count' => 0, 'inserted' => false];
    }
}

function client_ip(): string {
    return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
}

// Comprova el límit d'enviaments per IP SENSE comptar l'intent: només es
// registra quan l'enviament surt bé (rate_limit_record). Així, qui reintenta
// perquè li ha fallat el correu no es queda bloquejat sense adonar-se'n.
function rate_limit_ok(string $ip, int $max = 8, int $window = 3600): bool {
    try {
        $pdo = new PDO('sqlite:' . VALS_DB);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->exec("CREATE TABLE IF NOT EXISTS form_rate (
            ip TEXT NOT NULL,
            ts INTEGER NOT NULL
        )");
        $since = time() - $window;
        $pdo->prepare("DELETE FROM form_rate WHERE ts < ?")->execute([$since]);
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM form_rate WHERE ip=? AND ts>=?");
        $stmt->execute([$ip, $since]);
        return (int)$stmt->fetchColumn() < $max;
    } catch (Exception $e) {
        return true; // fail open
    }
}

function rate_limit_record(string $ip): void {
    try {
        $pdo = new PDO('sqlite:' . VALS_DB);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->exec("CREATE TABLE IF NOT EXISTS form_rate (
            ip TEXT NOT NULL,
            ts INTEGER NOT NULL
        )");
        $pdo->prepare("INSERT INTO form_rate (ip, ts) VALUES (?,?)")->execute([$ip, time()]);
    } catch (Exception $e) {
        // fail open
    }
}
