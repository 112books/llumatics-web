#!/bin/bash
# Desa el hash d'una contrasenya nova per a /admin dins ~/.llumatics-secrets.php
# (fora del repo i fora del webroot, permisos 600).
#
# Ús, al VPS com a llumatics:
#   bash admin-set-password.sh
#
# La contrasenya NO surt mai a la pantalla, NO entra a l'historial de shell
# (no forma part de cap ordre) i NO es desa enlloc en text pla: només el hash
# bcrypt (password_hash) al fitxer de secrets.
set -u

SECRETS="${SECRETS_FILE:-$HOME/.llumatics-secrets.php}"

if [ ! -f "$SECRETS" ]; then
  echo "❌ No existeix $SECRETS"
  exit 1
fi

printf 'Nova contrasenya de /admin (no es veu el que escrius): '
read -rs P1; echo
printf 'Repeteix-la: '
read -rs P2; echo

if [ "$P1" != "$P2" ]; then
  echo "❌ No coincideixen. No s'ha canviat res."
  exit 1
fi
if [ "${#P1}" -lt 12 ]; then
  echo "❌ Massa curta (mínim 12 caràcters). No s'ha canviat res."
  exit 1
fi

HASH=$(printf '%s' "$P1" | php -r 'echo password_hash(rtrim(stream_get_contents(STDIN), "\r\n"), PASSWORD_DEFAULT);')
unset P1 P2

if [ -z "$HASH" ]; then
  echo "❌ No s'ha pogut generar el hash."
  exit 1
fi

cp "$SECRETS" "$SECRETS.bak-$(date +%Y%m%d%H%M%S)"

php -r '
$f = $argv[1]; $h = $argv[2];
$s = file_get_contents($f);
$line = "define(\x27ADMIN_PASS_HASH\x27, \x27" . $h . "\x27);";
if (strpos($s, "ADMIN_PASS_HASH") !== false) {
    $s = preg_replace("/define\(\x27ADMIN_PASS_HASH\x27,[^;]*\);/", $line, $s);
} else {
    $s = rtrim($s) . "\n" . $line . "\n";
}
file_put_contents($f, $s);
chmod($f, 0600);
echo "✅ Hash desat a $f\n";
' "$SECRETS" "$HASH"
unset HASH

echo "Comprovació (només es mostra el principi del hash, mai la contrasenya):"
grep -o "ADMIN_PASS_HASH', '[^']\{0,7\}" "$SECRETS" | sed "s/$/.../"
