<?php
// mailer.php — Correu transaccional de Llumàtics amb plantilla corporativa.
// S'envia pel MTA local de Dinahosting amb mail().
// Ús: require_once __DIR__ . '/mailer.php'; llum_send_html(...);

if (!defined('LLUM_MAIL_FROM')) {
    define('LLUM_MAIL_FROM', defined('MAIL_FROM') ? MAIL_FROM : 'hola@llumatics.com');
}
if (!defined('LLUM_MAIL_FROM_NAME')) {
    define('LLUM_MAIL_FROM_NAME', defined('MAIL_FROM_NAME') ? MAIL_FROM_NAME : 'Llumàtics');
}
if (!defined('LLUM_SITE_URL')) {
    define('LLUM_SITE_URL', 'https://llumatics.com');
}

function llum_e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

/** Botó corporatiu per als correus. */
function llum_button(string $href, string $label): string {
    return '<a href="' . llum_e($href) . '" style="display:inline-block;background:#1a1a1a;color:#ffffff;'
         . 'text-decoration:none;padding:13px 26px;border-radius:6px;font-family:Arial,Helvetica,sans-serif;'
         . 'font-size:14px;line-height:1;">' . llum_e($label) . '</a>';
}

/** Taula de dades clau/valor (per als avisos interns). */
function llum_rows(array $rows): string {
    $html = '<table role="presentation" cellpadding="0" cellspacing="0" style="width:100%;'
          . 'font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#1a1a1a;border-collapse:collapse;">';
    foreach ($rows as $k => $v) {
        $html .= '<tr><td style="padding:7px 0;color:#7a7368;width:150px;vertical-align:top;">'
               . llum_e((string)$k) . '</td><td style="padding:7px 0;">' . $v . '</td></tr>';
    }
    return $html . '</table>';
}

/**
 * Text legal del peu (RGPD/LOPDGDD).
 * $commercial = false → mínim transaccional (responsable + drets + privacitat).
 * $commercial = true  → afegeix la identificació LSSI (NIF i domicili) i la baixa.
 */
function llum_legal_footer(string $lang = 'ca', bool $commercial = false): string {
    $from = LLUM_MAIL_FROM;
    $mail = '<a href="mailto:' . $from . '" style="color:#b9b2a6;">' . $from . '</a>';
    $purl = LLUM_SITE_URL . ($lang === 'es' ? '/es' : ($lang === 'en' ? '/en' : '')) . '/privacitat/';
    $priv = '<a href="' . $purl . '" style="color:#b9b2a6;text-decoration:underline;">';
    $id   = 'Llumàtics · Joan Martínez Serres · NIF 38121766W · Nau Bostik, Ferran Turné 1-11 · 08027 Barcelona';

    if ($lang === 'es') {
        $base = 'Derechos de acceso, rectificación, supresión, limitación, portabilidad y oposición en la '
              . $priv . 'política de privacidad</a>.';
        if (!$commercial) { return 'Llumàtics · ' . $mail . '<br>' . $base; }
        return $id . ' · ' . $mail . '<br>Responsable del tratamiento. ' . $base . ' Baja: responde con «Baja».';
    }
    if ($lang === 'en') {
        $base = 'Rights of access, rectification, erasure, restriction, portability and objection in our '
              . $priv . 'privacy policy</a>.';
        if (!$commercial) { return 'Llumàtics · ' . $mail . '<br>' . $base; }
        return $id . ' · ' . $mail . '<br>Data controller. ' . $base . ' To unsubscribe, just reply to this email.';
    }
    $base = 'Drets d\'accés, rectificació, supressió, limitació, portabilitat i oposició a la '
          . $priv . 'política de privacitat</a>.';
    if (!$commercial) { return 'Llumàtics · ' . $mail . '<br>' . $base; }
    return $id . ' · ' . $mail . '<br>Responsable del tractament. ' . $base . ' Baixa: respon amb «Baixa».';
}

/** Plantilla HTML corporativa (logo + cos + CTA + peu). */
function llum_email_html(string $title, string $bodyHtml, string $ctaHtml = '', string $lang = 'ca', bool $commercial = false): string {
    $logo = LLUM_SITE_URL . '/images/email/llumatics-logo.png';
    $site = LLUM_SITE_URL;
    $from = LLUM_MAIL_FROM;
    $cta  = $ctaHtml !== ''
          ? '<tr><td style="padding:6px 32px 30px;">' . $ctaHtml . '</td></tr>'
          : '<tr><td style="height:24px;"></td></tr>';
    $t = llum_e($title);
    $htmlLang = in_array($lang, ['ca', 'es', 'en'], true) ? $lang : 'ca';
    $legal    = llum_legal_footer($htmlLang, $commercial);
    return <<<HTML
<!DOCTYPE html>
<html lang="{$htmlLang}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{$t}</title>
</head>
<body style="margin:0;padding:0;background:#efeae1;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#efeae1;padding:28px 12px;">
<tr><td align="center">
<table role="presentation" width="560" cellpadding="0" cellspacing="0" style="max-width:560px;width:100%;background:#ffffff;border-radius:14px;overflow:hidden;">
<tr><td style="padding:30px 32px 22px;text-align:center;border-bottom:1px solid #eee;">
<a href="{$site}" style="text-decoration:none;"><img src="{$logo}" width="118" alt="Llumàtics" style="display:block;margin:0 auto;width:118px;height:auto;border:0;"></a>
</td></tr>
<tr><td style="padding:28px 32px 6px;font-family:Georgia,'Times New Roman',serif;color:#1a1a1a;">
<h1 style="margin:0 0 18px;font-size:22px;line-height:1.35;font-weight:normal;color:#1a1a1a;">{$t}</h1>
{$bodyHtml}
</td></tr>
{$cta}
<tr><td style="padding:18px 32px;background:#1a1a1a;color:#8f887d;font-family:Arial,Helvetica,sans-serif;font-size:10px;line-height:1.6;">
{$legal}
</td></tr>
</table>
</td></tr>
</table>
</body>
</html>
HTML;
}

/**
 * Envia un correu multipart (text pla + HTML) pel MTA local.
 * Retorna true si el MTA l'ha acceptat.
 */
function llum_send(string $to, string $subject, string $text, string $html, string $replyTo = ''): bool {
    $boundary    = '=_llum_' . bin2hex(random_bytes(12));
    $enc_subject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $text = preg_replace("/\r\n|\r|\n/", "\r\n", $text);
    $html = preg_replace("/\r\n|\r|\n/", "\r\n", $html);

    $body  = "--{$boundary}\r\n";
    $body .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $body .= "Content-Transfer-Encoding: quoted-printable\r\n\r\n";
    $body .= quoted_printable_encode($text) . "\r\n";
    $body .= "--{$boundary}\r\n";
    $body .= "Content-Type: text/html; charset=UTF-8\r\n";
    $body .= "Content-Transfer-Encoding: quoted-printable\r\n\r\n";
    $body .= quoted_printable_encode($html) . "\r\n";
    $body .= "--{$boundary}--\r\n";

    $headers  = 'From: ' . LLUM_MAIL_FROM_NAME . ' <' . LLUM_MAIL_FROM . ">\r\n";
    $headers .= 'Reply-To: ' . ($replyTo !== '' ? $replyTo : LLUM_MAIL_FROM) . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: multipart/alternative; boundary=\"{$boundary}\"\r\n";

    return mail($to, $enc_subject, $body, $headers, '-f ' . LLUM_MAIL_FROM);
}

/** Normalitza un codi d'idioma ('es-ES', 'EN', 'ca'… → 'ca' | 'es' | 'en'). */
function llum_lang_norm(string $l): string {
    $l = strtolower(trim($l));
    if (strncmp($l, 'es', 2) === 0) { return 'es'; }
    if (strncmp($l, 'en', 2) === 0) { return 'en'; }
    return 'ca';
}

/** URL base de l'idioma ('' per a ca, '/es', '/en') amb el domini. */
function llum_lang_base(string $lang): string {
    $lang = llum_lang_norm($lang);
    return LLUM_SITE_URL . ($lang === 'es' ? '/es' : ($lang === 'en' ? '/en' : ''));
}

/**
 * Correu de confirmació del val-regal al comprador, en l'idioma de la pàgina
 * on s'ha comprat (/regala/, /es/regala/, /en/regala/).
 * Retorna ['subject' => ..., 'title' => ..., 'html' => ..., 'text' => ..., 'cta' => ...].
 */
function llum_val_buyer_mail(string $lang, string $codi, string $per_a, string $de_part_de,
                             string $taller_nom, string $import_val, string $caducitat,
                             string $missatge = '', string $p = 'margin:0 0 16px;font-size:16px;line-height:1.7;'): array {
    if (!in_array($lang, ['ca', 'es', 'en'], true)) { $lang = 'ca'; }
    $base = LLUM_SITE_URL . ($lang === 'es' ? '/es' : ($lang === 'en' ? '/en' : ''));
    $mail = '<a href="mailto:' . LLUM_MAIL_FROM . '" style="color:#1a1a1a;">' . LLUM_MAIL_FROM . '</a>';

    $L = [
        'ca' => [
            'subj'   => 'El teu val-regal Llumàtics — ',
            'title'  => 'Gràcies pel teu val-regal',
            'greet'  => 'Hola',
            'thanks' => 'Gràcies per regalar un val de Llumàtics a',
            'code'   => 'Codi',  'sh' => 'Taller',  'amt' => 'Import',  'valid' => 'Vàlid fins',
            'redeem' => 'Per fer servir el val, escriu-nos a ' . $mail . ' dient el codi i acordarem el dia del taller.',
            'cta'    => 'Veure els vals',
            'q0'     => '«', 'q1' => '»',
            't_intro'  => "Gràcies per regalar un val de Llumàtics a %s.\n\n",
            't_redeem' => "Per fer servir el val, escriu-nos a " . LLUM_MAIL_FROM . " dient el codi i acordarem el dia del taller.\n\n",
        ],
        'es' => [
            'subj'   => 'Tu vale-regalo Llumàtics — ',
            'title'  => 'Gracias por tu vale-regalo',
            'greet'  => 'Hola',
            'thanks' => 'Gracias por regalar un vale de Llumàtics a',
            'code'   => 'Código', 'sh' => 'Taller', 'amt' => 'Importe', 'valid' => 'Válido hasta',
            'redeem' => 'Para usar el vale, escríbenos a ' . $mail . ' indicando el código y acordaremos el día del taller.',
            'cta'    => 'Ver los vales',
            'q0'     => '«', 'q1' => '»',
            't_intro'  => "Gracias por regalar un vale de Llumàtics a %s.\n\n",
            't_redeem' => "Para usar el vale, escríbenos a " . LLUM_MAIL_FROM . " indicando el código y acordaremos el día del taller.\n\n",
        ],
        'en' => [
            'subj'   => 'Your Llumàtics gift voucher — ',
            'title'  => 'Thanks for your gift voucher',
            'greet'  => 'Hello',
            'thanks' => 'Thanks for giving a Llumàtics voucher to',
            'code'   => 'Code', 'sh' => 'Workshop', 'amt' => 'Amount', 'valid' => 'Valid until',
            'redeem' => 'To use the voucher, write to ' . $mail . ' quoting the code and we will agree a date for the workshop.',
            'cta'    => 'See the vouchers',
            'q0'     => '“', 'q1' => '”',
            't_intro'  => "Thanks for giving a Llumàtics voucher to %s.\n\n",
            't_redeem' => "To use the voucher, write to " . LLUM_MAIL_FROM . " quoting the code and we will agree a date for the workshop.\n\n",
        ],
    ];
    $t = $L[$lang];

    // Data de caducitat en format llegible (2027-06-22 → «22 de juny de 2027» / «22 June 2027»)
    $mesos = [
        'ca' => ['gener','febrer','març','abril','maig','juny','juliol','agost','setembre','octubre','novembre','desembre'],
        'es' => ['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'],
        'en' => ['January','February','March','April','May','June','July','August','September','October','November','December'],
    ];
    $dt = DateTime::createFromFormat('Y-m-d', $caducitat);
    if ($dt) {
        $mes = $mesos[$lang][(int)$dt->format('n') - 1];
        $caducitat = $lang === 'en'
            ? $dt->format('j') . ' ' . $mes . ' ' . $dt->format('Y')
            : $dt->format('j') . ' de ' . $mes . ' de ' . $dt->format('Y');
    }
    // «120€» → «120 €»
    $import_disp = preg_replace('/\s*€$/u', ' €', $import_val);

    $rows = llum_rows([
        $t['code']  => '<strong>' . llum_e($codi) . '</strong>',
        $t['sh']    => llum_e($taller_nom),
        $t['amt']   => llum_e($import_disp),
        $t['valid'] => llum_e($caducitat),
    ]);
    $html = '<p style="' . $p . '">' . $t['greet'] . ($de_part_de !== '' ? ' ' . llum_e($de_part_de) : '') . ',</p>'
          . '<p style="' . $p . '">' . llum_e($t['thanks']) . ' <strong>' . llum_e($per_a) . '</strong>.</p>'
          . $rows
          . '<p style="' . $p . '">' . $t['redeem'] . '</p>'
          . ($missatge !== '' ? '<p style="' . $p . '"><em>' . $t['q0'] . llum_e($missatge) . $t['q1'] . '</em></p>' : '');

    $text = sprintf($t['t_intro'], $per_a)
          . $t['code']  . ': ' . $codi . "\n"
          . $t['sh']    . ': ' . $taller_nom . "\n"
          . $t['amt']   . ': ' . $import_disp . "\n"
          . $t['valid'] . ': ' . $caducitat . "\n\n"
          . $t['t_redeem']
          . "Llumàtics — llumatics.com\n";

    return [
        'subject' => $t['subj'] . $codi,
        'title'   => $t['title'],
        'html'    => $html,
        'text'    => $text,
        'cta'     => llum_button($base . '/regala/', $t['cta']),
    ];
}

/**
 * Correu de confirmació de la llista d'espera («Avisa'm»), en l'idioma del visitant.
 * Retorna ['subject' => ..., 'title' => ..., 'html' => ..., 'text' => ..., 'cta' => ...].
 */
function llum_avisa_mail(string $lang, string $taller_nom = '',
                         string $p = 'margin:0 0 16px;font-size:16px;line-height:1.7;'): array {
    $lang = llum_lang_norm($lang);
    $site = llum_lang_base($lang);
    $mail = '<a href="mailto:' . LLUM_MAIL_FROM . '" style="color:#7a7368;">' . LLUM_MAIL_FROM . '</a>';
    $priv = '<a href="' . $site . '/privacitat/" style="color:#7a7368;">';
    $small = 'margin:0;font-size:13px;line-height:1.6;color:#7a7368;';
    $taller_txt = $taller_nom !== '' ? '«' . llum_e($taller_nom) . '»' : '';

    $L = [
        'ca' => [
            'subject' => "T'hem apuntat a la llista d'espera — Llumàtics",
            'title'   => "T'hem apuntat a la llista d'espera",
            'greet'   => 'Hola,',
            'intro'   => 'T\'hem apuntat a la llista d\'espera' . ($taller_nom !== '' ? ' del taller ' . $taller_txt : '') . '.',
            'when'    => "Quan obrim places, t'avisem. Cap compromís.",
            'small'   => "Per donar-te de baixa, respon a aquest correu amb l'assumpte «Baixa». Responsable: Llumàtics · " . $mail . ' · ' . $priv . 'Política de privacitat</a>.',
            'cta'     => 'Veure els tallers',
            'text'    => "Hola,\n\nT'hem apuntat a la llista d'espera" . ($taller_nom !== '' ? " del taller $taller_txt" : '') . ".\n\nQuan obrim places, t'avisem. Cap compromís.\n\nJoan — Llumàtics\nhttps://llumatics.com\n",
        ],
        'es' => [
            'subject' => 'Te hemos apuntado a la lista de espera — Llumàtics',
            'title'   => 'Te hemos apuntado a la lista de espera',
            'greet'   => 'Hola,',
            'intro'   => 'Te hemos apuntado a la lista de espera' . ($taller_nom !== '' ? ' del taller ' . $taller_txt : '') . '.',
            'when'    => 'Cuando abramos plazas, te avisamos. Sin compromiso.',
            'small'   => 'Para darte de baja, responde a este correo con el asunto «Baja». Responsable: Llumàtics · ' . $mail . ' · ' . $priv . 'Política de privacidad</a>.',
            'cta'     => 'Ver los talleres',
            'text'    => "Hola,\n\nTe hemos apuntado a la lista de espera" . ($taller_nom !== '' ? " del taller $taller_txt" : '') . ".\n\nCuando abramos plazas, te avisamos. Sin compromiso.\n\nJoan — Llumàtics\nhttps://llumatics.com\n",
        ],
        'en' => [
            'subject' => "You're on the waiting list — Llumàtics",
            'title'   => "You're on the waiting list",
            'greet'   => 'Hi,',
            'intro'   => "We've added you to the waiting list" . ($taller_nom !== '' ? ' for the ' . $taller_txt . ' workshop' : '') . '.',
            'when'    => "We'll let you know when places open up. No commitment.",
            'small'   => 'To unsubscribe, just reply to this email. Controller: Llumàtics · ' . $mail . ' · ' . $priv . 'Privacy policy</a>.',
            'cta'     => 'See the workshops',
            'text'    => "Hi,\n\nWe've added you to the waiting list" . ($taller_nom !== '' ? " for the $taller_txt workshop" : '') . ".\n\nWe'll let you know when places open up. No commitment.\n\nJoan — Llumàtics\nhttps://llumatics.com\n",
        ],
    ];
    $t = $L[$lang];

    $html = '<p style="' . $p . '">' . $t['greet'] . '</p>'
          . '<p style="' . $p . '">' . $t['intro'] . '</p>'
          . '<p style="' . $p . '">' . $t['when'] . '</p>'
          . '<p style="' . $small . '">' . $t['small'] . '</p>';

    return [
        'subject' => $t['subject'],
        'title'   => $t['title'],
        'html'    => $html,
        'text'    => $t['text'],
        'cta'     => llum_button($site . '/tallers/', $t['cta']),
    ];
}

/**
 * Correu de doble opt-in dels subscriptors (material d'alumnes i butlletí), en l'idioma triat.
 * $material = true → material del taller; false → subscripció al butlletí.
 * Retorna ['subject' => ..., 'title' => ..., 'html' => ..., 'text' => ..., 'cta' => ...].
 */
function llum_subscriber_mail(string $lang, string $nom, string $conf, bool $material = true,
                              string $p = 'margin:0 0 16px;font-size:16px;line-height:1.7;'): array {
    $lang = llum_lang_norm($lang);
    $S = [
        'ca' => [
            'mat' => [
                'subject' => 'Confirma el teu correu — Llumàtics',
                'title'   => 'Confirma el teu correu',
                'line'    => 'Confirma el teu correu i et donarem accés al <strong>material del taller</strong>.',
                'cta'     => 'Confirmar i veure el material',
                'text'    => "Confirma el teu correu per accedir al material del taller:\n",
            ],
            'news' => [
                'subject' => 'Confirma la teva subscripció — Llumàtics',
                'title'   => 'Confirma la teva subscripció',
                'line'    => "Confirma el teu correu per rebre el butlletí de Llumàtics. Un correu al mes, res d'spam.",
                'cta'     => 'Confirmar subscripció',
                'text'    => "Confirma la teva subscripció al butlletí:\n",
            ],
            'hi' => 'Hola',
        ],
        'es' => [
            'mat' => [
                'subject' => 'Confirma tu correo — Llumàtics',
                'title'   => 'Confirma tu correo',
                'line'    => 'Confirma tu correo y te daremos acceso al <strong>material del taller</strong>.',
                'cta'     => 'Confirmar y ver el material',
                'text'    => "Confirma tu correo para acceder al material del taller:\n",
            ],
            'news' => [
                'subject' => 'Confirma tu suscripción — Llumàtics',
                'title'   => 'Confirma tu suscripción',
                'line'    => 'Confirma tu correo para recibir el boletín de Llumàtics. Un correo al mes, nada de spam.',
                'cta'     => 'Confirmar suscripción',
                'text'    => "Confirma tu suscripción al boletín:\n",
            ],
            'hi' => 'Hola',
        ],
        'en' => [
            'mat' => [
                'subject' => 'Confirm your email — Llumàtics',
                'title'   => 'Confirm your email',
                'line'    => 'Confirm your email and we will give you access to the <strong>workshop material</strong>.',
                'cta'     => 'Confirm and see the material',
                'text'    => "Confirm your email to access the workshop material:\n",
            ],
            'news' => [
                'subject' => 'Confirm your subscription — Llumàtics',
                'title'   => 'Confirm your subscription',
                'line'    => 'Confirm your email to get the Llumàtics newsletter. One email a month, no spam.',
                'cta'     => 'Confirm subscription',
                'text'    => "Confirm your subscription to the newsletter:\n",
            ],
            'hi' => 'Hi',
        ],
    ];
    $t = $S[$lang][$material ? 'mat' : 'news'];
    $hi = $S[$lang]['hi'] . ($nom !== '' ? ' ' . $nom : '') . ',';

    $html = '<p style="' . $p . '">' . llum_e($hi) . '</p>'
          . '<p style="' . $p . '">' . $t['line'] . '</p>';
    $text = $hi . "\n\n" . $t['text'] . $conf . "\n";

    return [
        'subject' => $t['subject'],
        'title'   => $t['title'],
        'html'    => $html,
        'text'    => $text,
        'cta'     => llum_button($conf, $t['cta']),
    ];
}

/** Drecera: embolcalla en la plantilla corporativa i envia. */
function llum_send_html(string $to, string $subject, string $title, string $bodyHtml,
                        string $text, string $ctaHtml = '', string $replyTo = '', string $lang = 'ca', bool $commercial = false): bool {
    return llum_send($to, $subject, $text, llum_email_html($title, $bodyHtml, $ctaHtml, $lang, $commercial), $replyTo);
}
