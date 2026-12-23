#!/bin/bash
# Desa un GC_TOKEN nou (API de GoatCounter) a ~/.llumatics-secrets.php
# (fora del repo i fora del webroot, permisos 600).
#
# Ús, al VPS com a llumatics:
#   bash ~/admin-set-token.sh
#
# El token NO surt mai a la pantalla, NO entra a l'historial de shell i NO es desa
# enlloc en text pla tret del fitxer de secrets (600).
set -u

SECRETS="${SECRETS_FILE:-$HOME/.llumatics-secrets.php}"

if [ ! -f "$SECRETS" ]; then
  echo "❌ No existeix $SECRETS"
  exit 1
fi

printf 'Token nou de GoatCounter (no es veu el que enganxes): '
read -rs TOK; echo

if [ -z "$TOK" ]; then
  echo "❌ Buit. No s'ha canviat res."
  exit 1
fi
case "$TOK" in
  *[[:space:]]*) echo "❌ Té espais o salts de línia. No s'ha canviat res."; exit 1 ;;
esac
if [ "${#TOK}" -lt 20 ]; then
  echo "❌ Massa curt per ser un token. No s'ha canviat res."
  exit 1
fi

cp "$SECRETS" "$SECRETS.bak-$(date +%Y%m%d%H%M%S)"

printf '%s' "$TOK" | php -r '
$f = $argv[1];
$t = rtrim(stream_get_contents(STDIN), "\r\n");
$s = file_get_contents($f);
if ($s === false) { fwrite(STDERR, "No s ha pogut llegir el fitxer\n"); exit(1); }
$q = chr(39);
$line = "define(" . $q . "GC_TOKEN" . $q . ", " . $q . $t . $q . ");";
$qq = preg_quote($q, "/");
$re = "/define\\(" . $qq . "GC_TOKEN" . $qq . ",[^;]*\\);/";
if (strpos($s, "GC_TOKEN") !== false) {
    $out = preg_replace_callback($re, function () use ($line) { return $line; }, $s, 1);
} else {
    $out = rtrim($s) . "\n" . $line . "\n";
}
$tmp = $f . ".tmp";
if (file_put_contents($tmp, $out, LOCK_EX) === false) { fwrite(STDERR, "No s ha pogut escriure\n"); exit(1); }
chmod($tmp, 0600);
rename($tmp, $f);
chmod($f, 0600);
echo "✅ GC_TOKEN desat a $f\n";
' "$SECRETS"

unset TOK

php -r '
$s = file_get_contents($argv[1]);
$q = chr(39);
$qq = preg_quote($q, "/");
$re = "/define\\(" . $qq . "GC_TOKEN" . $qq . ", " . $qq . "([^" . $qq . "]*)" . $qq . "\\);/";
if (preg_match($re, $s, $m)) {
    $t = $m[1];
    echo "comprovació: " . substr($t, 0, 4) . "..." . substr($t, -4) . " (" . strlen($t) . " caracters)\n";
} else {
    echo "⚠️ no s ha trobat la linia GC_TOKEN al fitxer\n";
}
' "$SECRETS"
