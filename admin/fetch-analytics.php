<?php
/**
 * Genera analytics-cache.json a partir de la API de GoatCounter.
 * Ús: GET /admin/fetch-analytics.php (amb la sessió del panell oberta)
 * Requereix: PHP + cURL + permisos d'escriptura al directori /admin/
 */
require __DIR__ . '/_auth.php';
llum_admin_boot();
llum_admin_headers();
header('Content-Type: application/json; charset=utf-8');
set_time_limit(90);

// El token de GoatCounter viu a ~/.llumatics-secrets.php (fora del repo i del webroot).
if (!llum_admin_ok()) {
    http_response_code(401);
    echo json_encode(['error' => 'Cal iniciar sessió', 'login' => 'login.php']);
    exit;
}
llum_admin_secrets();
if (!defined('GC_TOKEN') || GC_TOKEN === '') {
    http_response_code(500);
    echo json_encode(['error' => 'Falta GC_TOKEN al fitxer de secrets']);
    exit;
}

if (!function_exists('curl_init')) {
    http_response_code(500);
    echo json_encode(['error' => 'cURL no disponible al servidor']);
    exit;
}

define('GC_BASE',   'https://llumatics.goatcounter.com/api/v0');
define('CACHE_FILE', __DIR__ . '/analytics-cache.json');

function gc_fetch(string $path, array $params = [], int $retries = 3): ?array {
    $url = GC_BASE . $path;
    if ($params) $url .= '?' . http_build_query($params);
    for ($attempt = 1; $attempt <= $retries; $attempt++) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 25,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . GC_TOKEN,
                'Accept: application/json',
            ],
        ]);
        $body   = curl_exec($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err    = curl_error($ch);
        curl_close($ch);
        if ($body !== false && !$err && $status < 400) {
            $decoded = json_decode($body, true);
            if (is_array($decoded)) return $decoded;
        }
        // 429 (rate limit) → espera més; altres errors → backoff progressiu.
        if ($attempt < $retries) {
            usleep($status === 429 ? 3000000 : 700000 * $attempt);
        }
    }
    return null;
}

function extract_lang(string $path): string {
    $parts = array_values(array_filter(explode('/', $path)));
    foreach ($parts as $p) {
        if (in_array($p, ['ca', 'en', 'es'], true)) return $p;
    }
    return 'ca';
}

function extract_section(string $path): string {
    $parts    = array_values(array_filter(explode('/', $path)));
    $lang_idx = -1;
    foreach ($parts as $i => $p) {
        if (in_array($p, ['ca', 'en', 'es'], true)) { $lang_idx = $i; break; }
    }
    $after = $lang_idx >= 0 ? array_slice($parts, $lang_idx + 1) : $parts;
    return $after[0] ?? 'inici';
}

function norm_items(array $items, string $name_field): array {
    $out = [];
    foreach ($items as $item) {
        // GoatCounter API v0: {name, id, count}. Per sizes, name pot ser buit, usar id.
        $name = $item['name'] ?? '';
        if ($name === '') $name = $item['id'] ?? $item[$name_field] ?? 'Desconegut';
        if ($name === '') $name = 'Desconegut';
        $count = (int)($item['count'] ?? 0);
        if (!$count) {
            if (isset($item['stats']) && is_array($item['stats'])) {
                foreach ($item['stats'] as $s) $count += (int)($s['daily'] ?? $s['count'] ?? 0);
            }
        }
        if (!$count) $count = (int)($item['total'] ?? 0);
        if ($count > 0) $out[] = ['name' => $name, 'id' => $item['id'] ?? $name, 'count' => $count];
    }
    usort($out, fn($a, $b) => $b['count'] - $a['count']);
    return $out;
}

// ── Fetch ────────────────────────────────────────────────────────────────────
$end         = date('Y-m-d', strtotime('+1 day')); // GoatCounter: end es exclusiu -> +1 per incloure avui
$start       = date('Y-m-d', strtotime('-365 days'));
// /stats/total NO accepta 'limit' (retorna 400): es l'unica font del total i de la
// serie diaria. /stats/hits mai no retorna mes de 100 pagines.
$base_params = ['start' => $start, 'end' => $end];
$hits_params = $base_params + ['limit' => 100];

$hits_raw  = gc_fetch('/stats/hits',     $hits_params); usleep(400000);
$total_raw = gc_fetch('/stats/total',    $base_params); usleep(400000);
$refs_raw = gc_fetch('/stats/toprefs',   array_merge($base_params, ['limit' => 20])); usleep(400000);
$brow_raw = gc_fetch('/stats/browsers',  array_merge($base_params, ['limit' => 10])); usleep(400000);
$sys_raw  = gc_fetch('/stats/systems',   array_merge($base_params, ['limit' => 10])); usleep(400000);
$size_raw = gc_fetch('/stats/sizes',     array_merge($base_params, ['limit' => 10])); usleep(400000);
$camp_raw = gc_fetch('/stats/campaigns', array_merge($base_params, ['limit' => 200])); usleep(400000);
$loc_raw  = gc_fetch('/stats/locations', array_merge($base_params, ['limit' => 20]));

// ── Processa hits ─────────────────────────────────────────────────────────────
$hits_by_day  = [];
$pages_daily  = [];
$sections_daily = [];
$by_lang      = [];
$by_section   = [];
$hits_list    = [];
$total        = 0;
$total_unique = 0;

foreach (($hits_raw['hits'] ?? []) as $path_item) {
    $path = (string)($path_item['path'] ?? '');
    if (str_starts_with($path, '/admin') || str_ends_with($path, '.php')) continue;

    $lang        = extract_lang($path);
    $section     = extract_section($path);
    $path_total  = 0;
    $path_unique = (int)($path_item['total_unique'] ?? 0);

    foreach (($path_item['stats'] ?? []) as $stat) {
        $date  = substr((string)($stat['day'] ?? ''), 0, 10);
        $count = (int)($stat['daily'] ?? 0);
        if (!$count || strlen($date) !== 10) continue;
        $total               += $count;
        $path_total          += $count;
        $by_lang[$lang]       = ($by_lang[$lang] ?? 0) + $count;
        $by_section[$section] = ($by_section[$section] ?? 0) + $count;
        $hits_by_day[$date]   = ($hits_by_day[$date] ?? 0) + $count;
        $pages_daily[$path][$date]       = ($pages_daily[$path][$date] ?? 0) + $count;
        $sections_daily[$section][$date] = ($sections_daily[$section][$date] ?? 0) + $count;
    }
    $total_unique += $path_unique;
    if ($path_total > 0) {
        $hits_list[] = ['path' => $path, 'count' => $path_total, 'count_unique' => $path_unique];
    }
}

ksort($hits_by_day);
arsort($by_lang);
arsort($by_section);
usort($hits_list, fn($a, $b) => $b['count'] - $a['count']);

$hbd_arr = [];
foreach ($hits_by_day as $date => $count) {
    $hbd_arr[] = ['date' => $date, 'count' => $count];
}

// Total i serie diaria reals de /stats/total: /stats/hits nomes retorna les 100
// pagines mes visitades i la seva suma queda curta (2662 en lloc de 3146).
if (isset($total_raw['total'])) {
    $total = (int)$total_raw['total'];
    $days_total = [];
    foreach (($total_raw['stats'] ?? []) as $st) {
        $d = substr((string)($st['day'] ?? ''), 0, 10);
        if (strlen($d) === 10) $days_total[$d] = (int)($st['daily'] ?? 0);
    }
    if ($days_total) {
        ksort($days_total);
        $today_str = date('Y-m-d');
        $first = null;
        foreach ($days_total as $d => $c) { if ($c > 0) { $first = $d; break; } }
        $hbd_arr = [];
        foreach ($days_total as $d => $c) {
            if ($d > $today_str) continue;
            if ($first === null || $d < $first) continue;
            $hbd_arr[] = ['date' => $d, 'count' => $c];
        }
    }
}

// ── Processa refs ─────────────────────────────────────────────────────────────
$refs_list = [];
foreach (($refs_raw['stats'] ?? []) as $ref) {
    $count = (int)($ref['count'] ?? 0);
    if ($count > 0) $refs_list[] = ['name' => $ref['name'] ?? $ref['id'] ?? '(directe)', 'count' => $count, 'id' => $ref['id'] ?? ''];
}

// ── Campanyes (cupó regal, recomanador i cursos nous) ─────────────────────────
$camp = [
    'regal' => ['count' => 0, 'unique' => 0, 'by_lang' => ['ca' => 0, 'es' => 0, 'en' => 0]],
    'quiz'  => ['count' => 0, 'unique' => 0, 'by_lang' => ['ca' => 0, 'es' => 0, 'en' => 0]],
    'nous'  => [],
];
$nous_slugs = ['tarda-holga-2026','fotollibre','del-carrer-al-llibre','wineol','caffenol','solargrafia','collodio-humit','fotogrames-cianotipia','retrat-amb-holga','fotografia-desperits'];
foreach ($hits_list as $h) {
    $path = $h['path']; $c = (int)$h['count']; $u = (int)$h['count_unique']; $lg = extract_lang($path);
    if (preg_match('#^/(es/|en/)?regala(/|$)#', $path)) {
        $camp['regal']['count'] += $c; $camp['regal']['unique'] += $u; $camp['regal']['by_lang'][$lg] += $c;
    }
    if (str_contains($path, 'quin-curs-em-conve') || str_contains($path, 'que-curso-me-conviene') || str_contains($path, 'which-course-suits-me')) {
        $camp['quiz']['count'] += $c; $camp['quiz']['unique'] += $u; $camp['quiz']['by_lang'][$lg] += $c;
    }
    if (preg_match('#/tallers/([^/]+)(/|$)#', $path, $m)) {
        $s = $m[1];
        if (in_array($s, $nous_slugs, true)) {
            if (!isset($camp['nous'][$s])) $camp['nous'][$s] = ['count' => 0, 'unique' => 0];
            $camp['nous'][$s]['count'] += $c; $camp['nous'][$s]['unique'] += $u;
        }
    }
}

// ── Campanyes de GoatCounter (links amb ?campaign= o ?utm_campaign=) ──────────
// Per a cada campanya, enriquim amb l'origen (paràmetre ?ref= / ?utm_source=).
$gc_campaigns = [];
$gc_limit     = 15; // màxim de campanyes amb detall d'origen (evita massa crides)
$gc_i         = 0;
foreach (($camp_raw['stats'] ?? []) as $c) {
    $count = (int)($c['count'] ?? 0);
    if ($count <= 0) continue;
    $entry = ['name' => $c['name'] ?? $c['id'] ?? '(sense nom)', 'count' => $count, 'refs' => []];
    $id    = (string)($c['id'] ?? '');
    if ($id !== '' && $gc_i < $gc_limit) {
        $det = gc_fetch('/stats/campaigns/' . rawurlencode($id), $base_params); usleep(300000);
        foreach (($det['stats'] ?? []) as $r) {
            $rc = (int)($r['count'] ?? 0);
            if ($rc > 0) $entry['refs'][] = ['name' => $r['name'] ?? $r['id'] ?? '(directe)', 'count' => $rc];
        }
    }
    $gc_campaigns[] = $entry;
    $gc_i++;
}
usort($gc_campaigns, fn($a, $b) => $b['count'] - $a['count']);

// ── Sortida ───────────────────────────────────────────────────────────────────
$output = [
    'generated'    => gmdate('Y-m-d\TH:i:s\Z'),
    'period'       => ['start' => $start, 'end' => $end],
    'total'        => $total,
    'total_unique' => $total_unique,
    // /stats/hits retorna com a maxim 100 pagines: si n'arriben 100, els
    // agregats per pagina/seccio/idioma queden curts.
    'paths_capped' => count($hits_list) >= 100,
    'hits_by_day'  => $hbd_arr,
    'hits'         => array_slice($hits_list, 0, 300),
    'campaigns'    => $camp,
    'gc_campaigns' => $gc_campaigns,
    'by_lang'      => $by_lang,
    'by_section'   => $by_section,
    'pages_daily'    => $pages_daily,
    'sections_daily' => $sections_daily,
    'refs'         => $refs_list,
    'locations'    => norm_items($loc_raw['stats']  ?? [], 'location'),
    'browsers'     => norm_items($brow_raw['stats'] ?? [], 'browser'),
    'systems'      => norm_items($sys_raw['stats']  ?? [], 'system'),
    'sizes'        => norm_items($size_raw['stats'] ?? [], 'size'),
];

// ── Guarda anti-zero: si GoatCounter falla, NO sobreescriure una caché bona ───
$prev_total = 0;
if (is_file(CACHE_FILE)) {
    $prev = json_decode((string)@file_get_contents(CACHE_FILE), true);
    if (is_array($prev)) $prev_total = (int)($prev['total'] ?? 0);
}
if ($hits_raw === null || ($total === 0 && $prev_total > 0)) {
    http_response_code(502);
    echo json_encode([
        'error'    => 'GoatCounter no ha retornat dades vàlides; es conserva la caché anterior.',
        'total'    => $total,
        'previous' => $prev_total,
    ]);
    exit;
}

$json = json_encode($output, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

if (file_put_contents(CACHE_FILE, $json) === false) {
    http_response_code(500);
    echo json_encode(['error' => 'No s\'ha pogut escriure analytics-cache.json. Comprova els permisos del directori /admin/.']);
    exit;
}

echo json_encode([
    'status'    => 'ok',
    'total'     => $total,
    'generated' => $output['generated'],
    'period'    => $output['period'],
]);
